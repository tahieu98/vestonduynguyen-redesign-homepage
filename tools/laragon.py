"""Open Laragon when needed and check the actual WordPress virtual host."""
import os
from pathlib import Path
import subprocess
import time
import urllib.error
import urllib.request

SITE = 'http://vestonduynguyen-redesign-web-local.test/'
LARAGON = Path('G:/laragon/laragon.exe')


def ready():
    client = urllib.request.build_opener(urllib.request.ProxyHandler({}))
    try:
        with client.open(SITE, timeout=7) as page:
            return page.url == SITE and b'dunnio-site' in page.read()
    except (OSError, urllib.error.URLError):
        return False


if __name__ == '__main__':
    if not ready():
        running = subprocess.check_output(
            ['tasklist.exe', '/FI', 'IMAGENAME eq laragon.exe', '/NH'],
            creationflags=subprocess.CREATE_NO_WINDOW,
        )
        if b'laragon.exe' not in running.lower():
            os.startfile(LARAGON)
        print('Click Start All in Laragon to run Apache and MySQL.', flush=True)
        deadline = time.monotonic() + 60
        while not ready():
            if time.monotonic() >= deadline:
                raise SystemExit('Check Laragon, Apache and MySQL, then open ' + SITE)
            time.sleep(1)
    print('Dunnio WordPress is ready at ' + SITE)
