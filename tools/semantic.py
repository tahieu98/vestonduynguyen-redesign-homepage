"""Offline Vietnamese semantic indexing and search. Invoke with python -I."""
import argparse
import datetime as dt
import json
from pathlib import Path
import sqlite3
import subprocess
import sys

ROOT = Path(__file__).resolve().parents[1]
STATE = ROOT / '.dunnio-local'
PHP = Path('G:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/php.exe')
sys.path[:0] = [str(STATE / 'vector-packages'), str(ROOT / 'tools')]
import sqlite_vec
from download_model import revision, model

MODEL = f'{model}@{revision}:mean128-v1'
INTENTS = {'learn':'Tìm hiểu', 'compare':'So sánh lựa chọn', 'shop':'Tìm mua', 'care':'Chăm sóc bảo quản', 'visit':'Tư vấn tại showroom'}


def wordpress(action, payload=None):
    out = subprocess.run([PHP, ROOT/'tools/wordpress-cli.php', action], cwd=ROOT,
                         input=payload, capture_output=True, check=False)
    if out.returncode:
        raise RuntimeError(out.stderr.decode(errors='replace')[:500] or 'WordPress command failed')
    return out.stdout


def encode(texts):
    import torch
    from transformers import AutoModel, AutoTokenizer
    torch.set_num_threads(min(4, torch.get_num_threads()))
    folder = STATE / revision
    tokenizer = AutoTokenizer.from_pretrained(folder, local_files_only=True)
    net = AutoModel.from_pretrained(folder, local_files_only=True, use_safetensors=True).eval()
    result = []
    with torch.inference_mode():
        for start in range(0,len(texts),12):
            batch = tokenizer(texts[start:start+12], padding=True, truncation=True, max_length=128, return_tensors='pt')
            hidden = net(**batch).last_hidden_state
            mask = batch.attention_mask.unsqueeze(-1)
            pooled = (hidden * mask).sum(1) / mask.sum(1)
            for vec in torch.nn.functional.normalize(pooled):
                result.append(vec.numpy().astype('<f4').tobytes())
    return result


def connect():
    db = sqlite3.connect(STATE/'topics.sqlite3')
    db.enable_load_extension(True)
    try:
        sqlite_vec.load(db)
    finally:
        db.enable_load_extension(False)
    db.execute('CREATE TABLE IF NOT EXISTS docs(id INTEGER PRIMARY KEY, key TEXT UNIQUE, digest TEXT, model TEXT)')
    db.execute('CREATE VIRTUAL TABLE IF NOT EXISTS vectors USING vec0(embedding float[384] distance_metric=cosine)')
    return db


def nearest(db, vector, count):
    sql = """SELECT docs.key,1-distance FROM vectors JOIN docs ON docs.id=vectors.rowid
             WHERE embedding MATCH ? AND k=? ORDER BY distance"""
    return db.execute(sql,(vector,count)).fetchall()


def build(db, records, full):
    hashes = {k:r['hash'] for k,r in records.items()}
    old = {k:(i,h,m) for i,k,h,m in db.execute('SELECT * FROM docs')}
    changed = [k for k,h in hashes.items() if full or k not in old or old[k][1:]!=(h,MODEL)]
    texts=[]
    for key in changed:
        row=records[key]
        texts.append('. '.join([row['name'], *row['labels'], INTENTS[row['intent']], row['text']]))
    vectors=encode(texts) if changed else []
    with db:
        for key in (old.keys()-records.keys()) | (old.keys() & set(changed)):
            db.execute('DELETE FROM vectors WHERE rowid=?',(old[key][0],))
            db.execute('DELETE FROM docs WHERE key=?',(key,))
        for key, vector in zip(changed,vectors):
            pk=db.execute('INSERT INTO docs(key,digest,model) VALUES(?,?,?)',(key,hashes[key],MODEL)).lastrowid
            db.execute('INSERT INTO vectors(rowid,embedding) VALUES(?,?)',(pk,vector))
        edges={}
        # Only suggest products under editorial anchors. No inferred link can change the taxonomy.
        for key, vector in db.execute('SELECT key,embedding FROM docs JOIN vectors ON docs.id=vectors.rowid').fetchall():
            row=records[key]
            if row['type'] not in ('category','post'):
                continue
            anchors=set(row['links'])
            for target,score in nearest(db,vector,len(records)):
                candidate=records[target]
                if score<0.36 or target in anchors or candidate['type']!='product' or not anchors.intersection(candidate['parents']):
                    continue
                edges.setdefault(key,{})[target]=round(score,5)
                edges.setdefault(target,{})[key]=round(score,5)
                if len(edges[key])>=2:
                    break
        for key,row in records.items():
            for target in row['links']:
                if target in records and records[target]['type']=='product':
                    edges.setdefault(target,{}).pop(key,None)
    snapshot={'created':dt.datetime.now(dt.timezone.utc).isoformat(),'model':MODEL,'hashes':hashes,'edges':edges}
    wordpress('publish-index',json.dumps(snapshot).encode())
    print(f'{len(hashes)} entities, {len(changed)} embedded, {len(old.keys()-records.keys())} removed, {sum(map(len,edges.values()))} directed semantic links')


def main():
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--full',action='store_true')
    parser.add_argument('--query')
    args=parser.parse_args()
    records=json.loads(wordpress('export'))
    db=connect()
    try:
        if args.query:
            valid={k for k,h,m in db.execute('SELECT key,digest,model FROM docs') if k in records and h==records[k]['hash'] and m==MODEL}
            results=nearest(db,encode([args.query])[0],max(1,len(records)))
            for key,score in [(k,s) for k,s in results if k in valid][:8]:
                print(round(score,3), records[key]['name'], records[key]['url'])
        else:
            build(db,records,args.full)
    finally:
        db.close()


if __name__=='__main__':
    sys.stdout.reconfigure(encoding='utf-8')
    main()
