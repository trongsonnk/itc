"""Download product photos listed in data/catalog.json to assets/<code>.jpg.
Facebook image links expire after a few days, so run this soon after the catalog is refreshed."""
import json, sys, urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent
cat = json.loads((ROOT / "data/catalog.json").read_text())
out = ROOT / "assets"; out.mkdir(exist_ok=True)
ok = fail = 0
for p in cat["products"]:
    dst = out / f"{p['code']}.jpg"
    if dst.exists():
        continue
    try:
        req = urllib.request.Request(p["image"], headers={"User-Agent": "Mozilla/5.0"})
        dst.write_bytes(urllib.request.urlopen(req, timeout=60).read()); ok += 1
    except Exception as e:  # expired link etc.
        print("fail", p["code"], e); fail += 1
print(f"downloaded {ok}, failed {fail}")
sys.exit(0)
