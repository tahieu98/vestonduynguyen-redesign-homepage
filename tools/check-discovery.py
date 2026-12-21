"""Verify the local public URL inventory, graph and redirects against live Apache."""
from collections import Counter
from concurrent.futures import ThreadPoolExecutor
from xml.etree import ElementTree as XML
import json
import requests
from bs4 import BeautifulSoup
from urllib.parse import urlsplit
import sys

sys.stdout.reconfigure(encoding='utf-8')
root='http://vestonduynguyen-redesign-web-local.test/'

def fetch(url):
    assert url.startswith(root),url
    r=requests.get(url,allow_redirects=False,timeout=45)
    assert r.status_code==200,(r.status_code,url,r.headers.get('Location'))
    assert 'Fatal error' not in r.text and '<b>Warning</b>' not in r.text,url
    return r

def sitemap(url):
    r=fetch(url)
    assert 'noindex' in r.headers.get('X-Robots-Tag',''),url
    locs=[el.text for el in XML.fromstring(r.content).findall('.//{*}loc')]
    assert len(locs)<=50000 and len(r.content)<=52428800 and all(v.startswith(root) and '?' not in v for v in locs)
    return locs

def check_page(url):
    doc=BeautifulSoup(fetch(url).content,'html.parser')
    assert 'noindex' in doc.select_one('meta[name=robots]')['content'],url
    assert [e['href'] for e in doc.select('link[rel=canonical]')]==[url],url
    nodes=[node for script in doc.select('script[type="application/ld+json"]') for node in json.loads(script.string)['@graph']]
    types=Counter(n['@type'] for n in nodes)
    assert types['Organization']==types['WebSite']==1 and types['WebPage']+types['CollectionPage']==1,(url,types)
    if url!=root:
        crumb=next(n for n in nodes if n['@type']=='BreadcrumbList')['itemListElement']
        html=doc.select('.crumb a,.crumb [aria-current]')
        assert [e['name'] for e in crumb]==[e.get_text(strip=True) for e in html],(url,crumb)
        assert [e['item'] for e in crumb]==[e['href'] for e in html[:-1]]+[url],url
    if url in entities:
        record=entities[url]
        assert types[record['@type']]==1,url
        entity=next(n for n in nodes if n['@id']==record['@id'])
        if record['@type']=='Product':
            assert len(crumb)>=3 and entity['sku'],url
        if record['@type']=='BlogPosting':
            assert entity.get('about') and doc.select('.dn-related a'),url
        if record['@type']=='CollectionPage':
            cards=doc.select('#grid .piece > a, .lead-story, .journal-page .story-card>a')
            assert [n['url'] for n in entity['mainEntity']['itemListElement']]==[a['href'] for a in cards],url
    links={urlsplit(e['href']).path for e in doc.select('a[href]') if e['href'].startswith(root)}
    assert not [path for path in links if path.startswith(('/mau/','/san-pham-may-do/vest-','/vai-phu-kien-vai/tuytsi-'))],url

def redirect(pair):
    src,dest=pair
    r=requests.get(src+'?q=navy&sap=az&color=N%C3%A2u&color=Xanh',allow_redirects=False,timeout=45)
    assert r.status_code==301 and r.headers['Location']==dest+'?q=navy&sap=az&color=N%C3%A2u&color=Xanh',(src,r.status_code,r.headers.get('Location'),dest)

if __name__=='__main__':
    dataset=fetch(root+'semantic-sitemap.json').json()
    assert not dataset['dn:needsRefresh']
    nodes=dataset['@graph']
    ids={n['@id'] for n in nodes}
    entities={n['url']:n for n in nodes}
    assert len(ids)==len(nodes)==len(entities)
    redirects=[]
    for n in nodes:
        for key in ('about','category','isPartOf'):
            assert all(x['@id'] in ids for x in n.get(key,[]))
        for edge in n.get('dn:similar',[]):
            assert edge['dn:target']['@id'] in ids and 0.36<=edge['dn:cosine']<=1
        if n['@type']=='Product':
            redirects.append((root+'mau/'+n['url'][len(root):],n['url']))
        if n['identifier'].startswith('product_cat:') and n.get('isPartOf'):
            parent=n['isPartOf'][0]['@id'].split('#')[0]
            redirects.append((parent+n['url'][len(root):],n['url']))
    urls=[url for sub in sitemap(root+'wp-sitemap.xml') for url in sitemap(sub)]
    assert len(urls)==len(set(urls)) and set(entities)<=set(urls)
    assert not any(('chinh-sach-' in url and 'quyen-rieng-tu' not in url) or 'wp-admin' in url or '/da-luu/' in url for url in urls)
    print(len(urls),'XML pages,',len(nodes),'entities,',len(redirects),'legacy URLs',flush=True)
    with ThreadPoolExecutor(4) as pool:
        list(pool.map(check_page,urls))
        print('Canonical, schema and breadcrumb checks passed',flush=True)
        list(pool.map(redirect,redirects))
    print('All legacy redirects passed')
