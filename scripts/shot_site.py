#!/usr/bin/env python3
"""Screenshot the BICE LMS local site for visual QA."""
import asyncio
from playwright.async_api import async_playwright

BASE = "http://127.0.0.1:8080"
OUT = "/tmp/shots"

PAGES = [
    ("home", f"{BASE}/"),
    ("catalog", f"{BASE}/courses/"),
    ("course", f"{BASE}/course/advanced-microsoft-excel/"),
    ("checkout", f"{BASE}/checkout/"),
    ("signin", f"{BASE}/sign-in/"),
    ("about", f"{BASE}/about/"),
    ("faq", f"{BASE}/faq/"),
]


async def main():
    import os
    os.makedirs(OUT, exist_ok=True)
    async with async_playwright() as pw:
        browser = await pw.chromium.launch()
        ctx = await browser.new_context(viewport={"width": 1440, "height": 1000})

        # login as demo student 3 to capture dashboard + learning UI
        wp = await ctx.new_page()
        await wp.goto(f"{BASE}/sign-in/", wait_until="domcontentloaded")

        # Programmatic login: set auth cookie directly (salt-stable local site).
        import subprocess
        eval_cookie = subprocess.run(
            ["/home/z/my-project/runtime/php-bulk/bin/php",
             "/home/z/my-project/runtime/wp-cli.phar", "--path=/home/z/my-project/wp-local",
             "eval", 'echo wp_generate_auth_cookie(3, time() + 7200, "logged_in");'],
            capture_output=True, text=True)
        cookie = eval_cookie.stdout.strip()
        cn = subprocess.run(
            ["/home/z/my-project/runtime/php-bulk/bin/php",
             "/home/z/my-project/runtime/wp-cli.phar", "--path=/home/z/my-project/wp-local",
             "eval", 'echo "wordpress_logged_in_" . md5("http://127.0.0.1:8080");'],
            capture_output=True, text=True).stdout.strip()
        await ctx.add_cookies([{
            "name": cn, "value": cookie, "domain": "127.0.0.1",
            "path": "/", "httpOnly": True, "sameSite": "Lax",
        }])

        # dashboard + learning page (needs enrolment for lesson view)
        pages = PAGES + [
            ("dashboard", f"{BASE}/dashboard/"),
            ("learning", f"{BASE}/course/advanced-microsoft-excel/lessons/meet-the-excel-interface-demo/"),
        ]
        for name, url in pages:
            pg = await ctx.new_page()
            try:
                await pg.goto(url, wait_until="networkidle", timeout=30000)
            except Exception:
                await pg.goto(url, wait_until="domcontentloaded", timeout=30000)
            await pg.wait_for_timeout(700)
            await pg.screenshot(path=f"{OUT}/{name}.png", full_page=False)
            print(f"shot {name} final={pg.url}")
            await pg.close()

        # mobile home
        mctx = await browser.new_context(viewport={"width": 390, "height": 844})
        mp = await mctx.new_page()
        await mp.goto(f"{BASE}/", wait_until="networkidle", timeout=30000)
        await mp.wait_for_timeout(500)
        await mp.screenshot(path=f"{OUT}/mobile_home.png")
        print("shot mobile_home")

        await browser.close()


asyncio.run(main())
