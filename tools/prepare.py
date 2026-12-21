"""Recreate the untracked core, WooCommerce and theme assets for a fresh checkout."""
import hashlib
import json
from pathlib import Path
import shutil
from urllib.request import urlopen

root = Path(__file__).resolve().parents[1]
source = Path('G:/laragon/www/sobi-packaging')
target = root/'wordpress'
manifest = [
    ('', 'https://api.wordpress.org/core/checksums/1.0/?version=7.1.4&locale=en_US', 'checksums'),
    ('wp-content/plugins/woocommerce', 'https://downloads.wordpress.org/plugin-checksums/woocommerce/11.3.2.json', 'files')
]
for prefix, endpoint, key in manifest:
    with urlopen(endpoint, timeout=40) as response:
        entries = json.load(response)[key]
    checked = 0
    for name, hashes in entries.items():
        if not prefix and name.startswith('wp-content/'):
            continue
        path = (target / prefix / name).resolve()
        if not path.is_relative_to((target/prefix).resolve()) or path.name=='wp-config.php':
            raise ValueError(name)
        origin = path if path.exists() else source / prefix / name
        payload = origin.read_bytes()
        matched = (hashlib.sha256(payload).hexdigest() == hashes['sha256'] if prefix
                   else hashlib.md5(payload).hexdigest() == hashes)
        if not matched:
            raise RuntimeError('Version mismatch, left file untouched: '+str(origin))
        if not path.exists():
            path.parent.mkdir(parents=True,exist_ok=True)
            path.write_bytes(payload)
        checked += 1
    print('Verified', checked, prefix or 'WordPress 7.1.4 core files')
assets = target/'wp-content/themes/dunnio/assets'
for file in (root/'assets').rglob('*'):
    if file.is_file():
        dest = assets / file.relative_to(root/'assets')
        if not dest.exists():
            dest.parent.mkdir(parents=True,exist_ok=True)
            shutil.copyfile(file,dest)
print('Ready for Start-WordPress.cmd')
