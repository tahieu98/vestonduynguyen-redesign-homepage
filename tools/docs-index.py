"""Generate a searchable feature inventory from the code map and verify references."""
from pathlib import Path
import argparse
import hashlib
import json
import re
import sys
import unicodedata

root=Path(__file__).resolve().parents[1]
docs=root/'docs'
prefixes={'T':'wordpress/wp-content/themes/dunnio','P':'wordpress/wp-content/plugins/dunnio-studio','R':'.'}
keys=['id','ui','cms','data','files','check']
entries=[]
for line in (docs/'page-code-map.md').read_text(encoding='utf-8').splitlines():
    if not re.match(r'^\| [a-z]+ \|',line):
        continue
    cells=[v.strip() for v in line.strip('|').split('|')]
    item=dict(zip(keys,cells,strict=True))
    files=[]
    for file in item['files'].split(', '):
        prefix,rel=file.split('/',1)
        files.append((Path(prefixes[prefix])/rel).as_posix())
    for path in files+[item['check']]:
        if not (root/path).is_file():
            raise FileNotFoundError(path)
    item['files']=files
    entries.append(item)
if not entries or len(entries)!=len({e['id'] for e in entries}):
    raise ValueError('Check feature identifiers')
for file in docs.glob('*.md'):
    for link in re.findall(r'\]\(([^)]+)\)',file.read_text(encoding='utf-8')):
        if link!='feature-index.json' and '://' not in link and not (docs/link.split('#')[0]).exists():
            raise FileNotFoundError(f'{file.name}: {link}')
out=docs/'feature-index.json'
# Normalize line endings so autocrlf alone never invalidates the snapshot.
bound={path for entry in entries for path in [*entry['files'],entry['check']]}
bound.update(file.relative_to(root).as_posix() for file in docs.glob('*.md'))
for directory in [prefixes['T'], prefixes['P']]:
    bound.update(f.relative_to(root).as_posix() for f in (root/directory).iterdir() if f.is_file() and f.suffix in {'.php','.js','.css'})
fingerprints={path:hashlib.sha256((root/path).read_bytes().replace(b'\r\n',b'\n')).hexdigest() for path in sorted(bound)}
data=json.dumps({'features':entries,'sha256_lf':fingerprints},ensure_ascii=False,indent=2)+'\n'
sys.stdout.reconfigure(encoding='utf-8')
parser=argparse.ArgumentParser(description=__doc__)
parser.add_argument('--find')
parser.add_argument('--check',action='store_true')
args=parser.parse_args()
def fold(s):
    return ''.join(c for c in unicodedata.normalize('NFD',s.lower().replace('đ','d')) if not unicodedata.combining(c))
if args.find:
    print(json.dumps([i for i in entries if fold(args.find) in fold(str(i))],ensure_ascii=False,indent=2))
elif args.check:
    if out.read_text(encoding='utf-8')!=data:
        previous=json.loads(out.read_text(encoding='utf-8'))
        old=previous.get('sha256_lf',{}) if isinstance(previous,dict) else {}
        for item in sorted(old.keys()|fingerprints.keys()):
            if old.get(item)!=fingerprints.get(item):
                print('Changed:',item)
        raise ValueError('Review affected features, update the docs, then run python -I tools/docs-index.py')
    print(f'{len(entries)} features, paths and local documentation links checked')
else:
    out.write_text(data,encoding='utf-8',newline='\n')
    print('Updated',out.name)


