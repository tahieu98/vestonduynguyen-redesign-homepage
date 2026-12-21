"""Fetch the pinned public model once. Index creation is entirely offline."""
from pathlib import Path
from hashlib import sha256
import requests

model = 'sentence-transformers/paraphrase-multilingual-MiniLM-L12-v2'
revision = 'e8f8c211226b894fcb81acc59f3b34ba3efd5f42'
folder = Path(__file__).resolve().parents[1] / '.dunnio-local' / revision

if __name__ == '__main__':
    folder.mkdir(parents=True, exist_ok=True)
    info = requests.get(f'https://huggingface.co/api/models/{model}/revision/{revision}?blobs=true', timeout=45)
    info.raise_for_status()
    files = {f['rfilename']: f for f in info.json()['siblings']}
    for name in ['config.json','tokenizer_config.json','special_tokens_map.json','tokenizer.json','model.safetensors']:
        path = folder / name
        meta = files[name]
        tmp = path.with_suffix('.part')
        if not path.exists() or path.stat().st_size != meta['size']:
            print('Downloading', name, flush=True)
            with requests.get(f'https://huggingface.co/{model}/resolve/{revision}/{name}', stream=True, timeout=100) as r:
                if r.status_code != 200:
                    raise RuntimeError(f'{name} HTTP {r.status_code}')
                with tmp.open('wb') as handle:
                    for chunk in r.iter_content(1024*1024):
                        handle.write(chunk)
            assert tmp.stat().st_size == meta['size']
            tmp.replace(path)
        if 'lfs' in meta:
            assert sha256(path.read_bytes()).hexdigest() == meta['lfs']['sha256']
    print('Model ready')
