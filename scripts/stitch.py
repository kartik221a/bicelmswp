#!/usr/bin/env python3
"""Generic Stitch MCP client."""
import json, sys, os, urllib.request, urllib.error, base64, time

KEY_PATH = '/home/z/my-project/scripts/.stitch_key'
URL = 'https://stitch.googleapis.com/mcp'

def raw_call(payload, timeout=1200):
    key = open(KEY_PATH).read().strip()
    body = json.dumps(payload).encode()
    req = urllib.request.Request(URL, data=body, headers={
        'Content-Type': 'application/json',
        'Accept': 'application/json, text/event-stream',
        'X-Goog-Api-Key': key,
    })
    with urllib.request.urlopen(req, timeout=timeout) as r:
        raw = r.read().decode()
        ctype = r.headers.get('Content-Type', '')
    # SSE or JSON
    if 'event-stream' in ctype or raw.lstrip().startswith('event:'):
        data_lines = []
        for line in raw.splitlines():
            if line.startswith('data:'):
                data_lines.append(line[5:].strip())
        return json.loads(''.join(data_lines)) if data_lines else None
    return json.loads(raw)

def call_tool(name, args, timeout=1200):
    payload = {'jsonrpc': '2.0', 'id': 1, 'method': 'tools/call',
               'params': {'name': name, 'arguments': args}}
    resp = raw_call(payload, timeout)
    if resp is None:
        return None
    if 'error' in resp:
        return {'__rpc_error__': resp['error']}
    result = resp.get('result', {})
    out = {'isError': result.get('isError', False)}
    content = result.get('content', [])
    texts = [c.get('text', '') for c in content if c.get('type') == 'text']
    txt = '\n'.join(texts)
    try:
        out['data'] = json.loads(txt)
    except Exception:
        out['text'] = txt
    out['_meta'] = {k: v for k, v in result.items() if k not in ('content', 'isError')}
    return out

def b64(path):
    return base64.b64encode(open(path, 'rb').read()).decode()

if __name__ == '__main__':
    name = sys.argv[1]
    args = json.loads(sys.argv[2]) if len(sys.argv) > 2 else {}
    out = call_tool(name, args)
    print(json.dumps(out, indent=1)[:12000])
