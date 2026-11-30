#!/usr/bin/env python3
"""Test auth modes for Stitch MCP tools/call (401 debugging)."""
import json
import os
import sys
import urllib.error
import urllib.request

URL = "https://stitch.googleapis.com/mcp"
KEY = os.environ.get("STITCH_KEY", "")

PAYLOAD = {"jsonrpc": "2.0", "id": 9, "method": "tools/call",
           "params": {"name": "list_projects", "arguments": {}}}

MODES = {
    "A x-goog-api-key header": {"X-Goog-Api-Key": KEY},
    "B ?key= query": {},
    "C Authorization Bearer": {"Authorization": "Bearer " + KEY},
    "D x-api-key header": {"x-api-key": KEY},
    "E both A+C": {"X-Goog-Api-Key": KEY, "Authorization": "Bearer " + KEY},
}

for label, extra in MODES.items():
    headers = {
        "Content-Type": "application/json",
        "Accept": "application/json, text/event-stream",
    }
    headers.update(extra)
    url = URL + ("?key=" + KEY if label.startswith("B") else "")
    req = urllib.request.Request(url, data=json.dumps(PAYLOAD).encode(), headers=headers, method="POST")
    try:
        with urllib.request.urlopen(req, timeout=120) as r:
            code, body = r.status, r.read().decode()[:300]
    except urllib.error.HTTPError as e:
        code, body = e.code, e.read().decode()[:300]
    except Exception as e:
        code, body = -1, repr(e)[:200]
    print("====", label, "-> HTTP", code)
    print(body.replace("\n", " ")[:280])
