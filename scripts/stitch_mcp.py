#!/usr/bin/env python3
"""Minimal MCP client for Google Stitch (streamable HTTP transport).

Usage:
  python3 stitch_mcp.py init
  python3 stitch_mcp.py tools
  python3 stitch_mcp.py call <tool_name> '<json_args>'

Reads STITCH_KEY from environment. Keeps mcp-session-id in a local state file.
"""
import json
import os
import sys
import urllib.error
import urllib.request

URL = "https://stitch.googleapis.com/mcp"
HERE = os.path.dirname(os.path.abspath(__file__))
STATE = os.path.join(HERE, ".stitch_session")


def http_post(payload, session=None, timeout=300):
    headers = {
        "Content-Type": "application/json",
        "Accept": "application/json, text/event-stream",
        "X-Goog-Api-Key": os.environ.get("STITCH_KEY", ""),
    }
    if session:
        headers["mcp-session-id"] = session
    req = urllib.request.Request(
        URL, data=json.dumps(payload).encode("utf-8"), headers=headers, method="POST"
    )
    try:
        with urllib.request.urlopen(req, timeout=timeout) as r:
            return r.status, dict(r.headers), r.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as e:
        return e.code, dict(e.headers), e.read().decode("utf-8", "replace")
    except Exception as e:
        return -1, {}, "CLIENT-ERROR: %r" % (e,)


def parse(ctype, body):
    if "text/event-stream" in (ctype or ""):
        out = []
        for line in body.splitlines():
            if line.startswith("data:"):
                d = line[5:].strip()
                if d:
                    try:
                        out.append(json.loads(d))
                    except json.JSONDecodeError:
                        pass
        return out
    try:
        return [json.loads(body)]
    except json.JSONDecodeError:
        return [{"raw": body[:2000]}]


def save_session(sid):
    try:
        with open(STATE, "w") as f:
            f.write(sid or "")
    except OSError:
        pass


def load_session():
    try:
        with open(STATE) as f:
            return f.read().strip()
    except OSError:
        return ""


def main():
    cmd = sys.argv[1] if len(sys.argv) > 1 else "init"

    if cmd == "init":
        payload = {
            "jsonrpc": "2.0",
            "id": 0,
            "method": "initialize",
            "params": {
                "protocolVersion": "2025-06-18",
                "capabilities": {},
                "clientInfo": {"name": "bice-web-agent", "version": "1.0.0"},
            },
        }
        status, hdrs, body = http_post(payload)
        sid = hdrs.get("mcp-session-id") or hdrs.get("Mcp-Session-Id") or ""
        save_session(sid)
        print("HTTP %s | session-id: %s" % (status, "received" if sid else "none"))
        for m in parse(hdrs.get("Content-Type", ""), body):
            print(json.dumps(m, indent=2)[:3000])
        if status in (200, 202) and sid:
            s2, h2, b2 = http_post({"jsonrpc": "2.0", "method": "notifications/initialized"}, sid)
            print(">> initialized notification sent (HTTP %s)" % s2)

    elif cmd == "tools":
        sid = load_session()
        status, hdrs, body = http_post({"jsonrpc": "2.0", "id": 1, "method": "tools/list"}, sid)
        print("HTTP %s" % status)
        for m in parse(hdrs.get("Content-Type", ""), body):
            tools = m.get("result", {}).get("tools")
            if tools:
                for t in tools:
                    print("=" * 60)
                    print("TOOL:", t.get("name"))
                    print("desc:", (t.get("description", "") or "")[:800])
                    print(json.dumps(t.get("inputSchema", {}), indent=1)[:3000])
            else:
                print(json.dumps(m, indent=2)[:3000])

    elif cmd == "call":
        tool = sys.argv[2]
        args = json.loads(sys.argv[3]) if len(sys.argv) > 3 else {}
        sid = load_session()
        payload = {
            "jsonrpc": "2.0",
            "id": 2,
            "method": "tools/call",
            "params": {"name": tool, "arguments": args},
        }
        status, hdrs, body = http_post(payload, sid, timeout=600)
        print("HTTP %s" % status)
        for m in parse(hdrs.get("Content-Type", ""), body):
            print(json.dumps(m, indent=2)[:25000])

    else:
        print("unknown cmd: %s" % cmd)


if __name__ == "__main__":
    main()
