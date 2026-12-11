import re,sys,json,random,subprocess,time,html,collections
D=sys.argv[1]
def locs(f): return re.findall(r'<loc>([^<]+)</loc>',open(f"{D}/{f}").read())
random.seed(1)
sets={'product':random.sample(locs('sm_product_sitemaps.xml'),50),'category':random.sample(locs('sm_category_sitemaps.xml'),35),
 'article':random.sample(locs('sm_article_sitemaps.xml'),35),'page':locs('sm_page_sitemaps.xml')}
sets['page']+=['https://www.nhasachcgvn.com/en','https://www.nhasachcgvn.com/vi']
out=[]
def g(p,h):
    m=re.search(p,h,re.S|re.I); return html.unescape(m.group(1).strip()) if m else None
for typ,urls in sets.items():
  for u in urls:
    r=subprocess.run(['curl','-sS','-m','40','-A','Mozilla/5.0 (compatible; SEOAudit/1.0)','-o','-','-w','\n__%{http_code}|%{time_total}|%{num_redirects}|%{url_effective}',u],capture_output=True)
    raw=r.stdout.decode('utf-8','replace'); h,_,meta=raw.rpartition('\n__'); code,t,nr,eff=(meta.split('|')+['']*4)[:4]
    body=re.sub(r'<script.*?</script>|<style.*?</style>','',h,flags=re.S)
    lds=re.findall(r'<script[^>]*ld\+json[^>]*>(.*?)</script>',h,re.S)
    types=[]
    for j in lds:
      types+=re.findall(r'"@type"\s*:\s*"([^"]+)"',j)
    imgs=re.findall(r'<img[^>]*>',body)
    d=dict(type=typ,url=u,code=code,time=float(t or 0),redir=nr,final=eff,bytes=len(h),
      title=g(r'<title[^>]*>(.*?)</title>',h),desc=g(r'<meta name="description" content="([^"]*)"',h),
      canonical=g(r'<link rel="canonical" href="([^"]*)"',h),ogurl=g(r'property="og:url" content="([^"]*)"',h),
      ogimg=g(r'property="og:image" content="([^"]*)"',h),robots=g(r'<meta name="robots" content="([^"]*)"',h),
      h1=[re.sub(r'<[^>]+>','',x).strip()[:80] for x in re.findall(r'<h1[^>]*>(.*?)</h1>',body,re.S)],
      h2=len(re.findall(r'<h2',body)),ld=types,img=len(imgs),noalt=sum(1 for i in imgs if not re.search(r'alt="[^"]+"',i)),
      words=len(re.sub(r'<[^>]+>',' ',body).split()))
    out.append(d); print(typ,code,d['time'],(d['title'] or '')[:60],'|h1',len(d['h1']),'|ld',types[:4],flush=True)
    time.sleep(0.5)
json.dump(out,open(f"{D}/audit.json",'w'),ensure_ascii=False,indent=1)
