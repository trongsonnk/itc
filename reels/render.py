"""Render Facebook Reels (1080x1920, 30fps) from data/scripts.json.

Usage:
  python render.py --date 2026-12-10            # render both slots of a day
  python render.py --id 2026-12-10-sang         # render one reel
  python render.py --from 2026-12-10 --days 7   # render a range

Voice: TTS_PROVIDER=edge (free, default) or elevenlabs (needs ELEVENLABS_API_KEY,
optional ELEVENLABS_VOICE_ID). Output: videos/<id>.mp4
"""
import argparse, asyncio, datetime as dt, json, os, random, subprocess, sys, tempfile
from pathlib import Path
from PIL import Image, ImageDraw, ImageFilter, ImageFont

ROOT = Path(__file__).resolve().parent
W, H, FPS = 1080, 1920, 30
FONT_BOLD = str(ROOT / "fonts/FiraSans-ExtraBold.ttf")
FONT_BODY = str(ROOT / "fonts/FiraSans-SemiBold.ttf")
PAGE_NAME = "Nhà Sách Công Giáo VN"

THEMES = {  # top colour, bottom colour, accent
    "advent": ((58, 22, 92), (20, 8, 40), (236, 196, 120)),
    "christmas": ((120, 16, 28), (30, 6, 10), (245, 214, 140)),
    "newyear": ((14, 40, 90), (6, 14, 36), (240, 210, 140)),
}


# ---------- voice ----------
async def _edge(text, out, voice):
    import edge_tts
    await edge_tts.Communicate(text, voice, rate="-5%").save(out)


def tts(text, out):
    provider = os.environ.get("TTS_PROVIDER", "edge")
    if provider == "silent":  # offline preview: silence sized like speech
        subprocess.run(["ffmpeg", "-y", "-loglevel", "error", "-f", "lavfi", "-i", "anullsrc=r=44100:cl=stereo",
                        "-t", f"{max(1.5, len(text) / 15):.2f}", out], check=True)
    elif provider == "elevenlabs":
        import requests
        vid = os.environ.get("ELEVENLABS_VOICE_ID", "21m00Tcm4TlvDq8ikWAM")
        r = requests.post(
            f"https://api.elevenlabs.io/v1/text-to-speech/{vid}",
            headers={"xi-api-key": os.environ["ELEVENLABS_API_KEY"]},
            json={"text": text, "model_id": "eleven_multilingual_v2",
                  "voice_settings": {"stability": 0.5, "similarity_boost": 0.75}},
            timeout=120)
        r.raise_for_status()
        Path(out).write_bytes(r.content)
    else:
        voice = os.environ.get("EDGE_VOICE", "vi-VN-HoaiMyNeural")
        import time
        for attempt in range(6):  # the free service drops connections now and then
            try:
                asyncio.run(_edge(text, out, voice)); return
            except Exception as e:
                print(f"  tts retry {attempt + 1}: {e.__class__.__name__}")
                time.sleep(5 * (attempt + 1))
        raise RuntimeError("TTS failed after retries")


def duration(path):
    r = subprocess.run(["ffprobe", "-v", "error", "-show_entries", "format=duration",
                        "-of", "csv=p=0", path], capture_output=True, text=True, check=True)
    return float(r.stdout.strip())


# ---------- images ----------
def gradient(theme):
    top, bot, acc = THEMES.get(theme, THEMES["advent"])
    img = Image.new("RGB", (W, H))
    d = ImageDraw.Draw(img)
    for y in range(H):
        t = y / H
        d.line([(0, y), (W, y)], fill=tuple(int(top[i] * (1 - t) + bot[i] * t) for i in range(3)))
    # soft stars
    rnd = random.Random(theme)
    for _ in range(90):
        x, y, r = rnd.randint(0, W), rnd.randint(0, H), rnd.choice([1, 1, 2, 3])
        d.ellipse([x - r, y - r, x + r, y + r], fill=acc)
    return img.filter(ImageFilter.GaussianBlur(0.6))


def photo_bg(path):
    src = Image.open(path).convert("RGB")
    fill = src.resize((W, H)).filter(ImageFilter.GaussianBlur(40))
    fill = Image.eval(fill, lambda v: int(v * 0.45))
    s = min(W / src.width, (H * 0.55) / src.height)
    fg = src.resize((int(src.width * s), int(src.height * s)))
    fill.paste(fg, ((W - fg.width) // 2, int(H * 0.07)))
    return fill


def wrap(draw, text, font, maxw):
    words, lines, cur = text.split(), [], ""
    for w in words:
        t = (cur + " " + w).strip()
        if draw.textlength(t, font=font) <= maxw:
            cur = t
        else:
            lines.append(cur); cur = w
    if cur:
        lines.append(cur)
    return lines


def text_layer(text, kind, theme, slot, label=""):
    """Transparent overlay: hook = big centred title; line = subtitle card."""
    acc = THEMES.get(theme, THEMES["advent"])[2]
    img = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    d = ImageDraw.Draw(img)
    if kind == "hook":
        f = ImageFont.truetype(FONT_BOLD, 84)
        lines = wrap(d, text, f, W - 160)
        lh = 104
        y0 = (H - lh * len(lines)) // 2 if slot == "sang" else int(H * 0.70)
        pad = 40
        d.rounded_rectangle([50, y0 - pad, W - 50, y0 + lh * len(lines) + pad - 10],
                            radius=36, fill=(0, 0, 0, 150))
        for i, ln in enumerate(lines):
            d.text((W // 2, y0 + i * lh), ln, font=f, fill=acc, anchor="ma")
    else:
        f = ImageFont.truetype(FONT_BODY, 62)
        lines = wrap(d, text, f, W - 180)
        lh = 80
        y0 = int(H * 0.40) if slot == "sang" else int(H * 0.74)
        if slot == "sang":
            y0 = (H - lh * len(lines)) // 2
        pad = 34
        d.rounded_rectangle([60, y0 - pad, W - 60, y0 + lh * len(lines) + pad - 12],
                            radius=30, fill=(0, 0, 0, 165))
        for i, ln in enumerate(lines):
            d.text((W // 2, y0 + i * lh), ln, font=f, fill=(255, 255, 255), anchor="ma")
    if label and slot == "sang":
        fl = ImageFont.truetype(FONT_BOLD, 44)
        d.text((W // 2, 230), label, font=fl, fill=acc, anchor="ma")
        d.line([(W // 2 - 90, 300), (W // 2 + 90, 300)], fill=acc, width=3)
    # page tag
    ft = ImageFont.truetype(FONT_BODY, 38)
    d.text((W // 2, H - 150), PAGE_NAME, font=ft, fill=(255, 255, 255, 200), anchor="ma")
    return img


# ---------- video ----------
def render(item, catalog, outdir, assets):
    rid, slot, theme = item["id"], item["slot"], item.get("theme", "advent")
    segs = [("hook", item["hook"])] + [("line", t) for t in item["lines"]]
    tmp = Path(tempfile.mkdtemp(prefix=rid))
    day = dt.date.fromisoformat(item["date"])
    label = {"advent": "MÙA VỌNG", "christmas": "MÙA GIÁNG SINH", "newyear": "NĂM MỚI"}.get(theme, "") + f" • {day:%d/%m}"
    # backgrounds
    bgs = []
    if slot == "toi" and item.get("products"):
        for code in item["products"]:
            p = assets / f"{code}.jpg"
            if p.exists():
                bgs.append(photo_bg(p))
    if not bgs:
        bgs = [gradient(theme)]
    seg_files, audio_files = [], []
    for i, (kind, text) in enumerate(segs):
        a = tmp / f"a{i}.mp3"
        tts(text, str(a))
        dur = duration(str(a)) + 0.35
        audio_files.append((a, dur))
        bg = tmp / f"bg{i}.png"; bgs[max(0, i - 1) % len(bgs)].save(bg)
        tx = tmp / f"tx{i}.png"; text_layer(text, kind, theme, slot, label).save(tx)
        frames = int(dur * FPS) + 1
        z = "min(zoom+0.0007,1.12)" if i % 2 == 0 else "if(eq(on,0),1.12,max(zoom-0.0007,1.0))"
        seg = tmp / f"s{i}.mp4"
        subprocess.run([
            "ffmpeg", "-y", "-loglevel", "error", "-loop", "1", "-i", str(bg), "-loop", "1", "-i", str(tx),
            "-filter_complex",
            f"[0]scale={int(W*1.2)}:{int(H*1.2)},zoompan=z='{z}':d={frames}:x='iw/2-(iw/zoom/2)':y='ih/2-(ih/zoom/2)':s={W}x{H}:fps={FPS}[b];"
            f"[b][1]overlay=0:0,format=yuv420p[v]",
            "-map", "[v]", "-frames:v", str(frames), "-r", str(FPS), "-c:v", "libx264", "-preset", "veryfast",
            "-crf", "21", str(seg)], check=True)
        seg_files.append(seg)
    # audio: each clip padded to its segment length
    alist = tmp / "a.txt"; vlist = tmp / "v.txt"
    padded = []
    for i, (a, dur) in enumerate(audio_files):
        pa = tmp / f"pa{i}.wav"
        subprocess.run(["ffmpeg", "-y", "-loglevel", "error", "-i", str(a), "-af", f"apad=whole_dur={dur}",
                        "-ar", "44100", "-ac", "2", str(pa)], check=True)
        padded.append(pa)
    alist.write_text("".join(f"file '{p}'\n" for p in padded))
    vlist.write_text("".join(f"file '{p}'\n" for p in seg_files))
    outdir.mkdir(parents=True, exist_ok=True)
    out = outdir / f"{rid}.mp4"
    subprocess.run(["ffmpeg", "-y", "-loglevel", "error", "-f", "concat", "-safe", "0", "-i", str(vlist),
                    "-f", "concat", "-safe", "0", "-i", str(alist), "-c:v", "copy", "-c:a", "aac", "-b:a", "160k",
                    "-shortest", "-movflags", "+faststart", str(out)], check=True)
    print(f"OK {out} {duration(str(out)):.1f}s")
    return out


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--id"); ap.add_argument("--date"); ap.add_argument("--from", dest="start")
    ap.add_argument("--days", type=int, default=1); ap.add_argument("--force", action="store_true")
    a = ap.parse_args()
    items = json.loads((ROOT / "data/scripts.json").read_text())
    catalog = json.loads((ROOT / "data/catalog.json").read_text())
    if a.id:
        sel = [i for i in items if i["id"] == a.id]
    else:
        start = dt.date.fromisoformat(a.start or a.date or dt.date.today().isoformat())
        days = {(start + dt.timedelta(d)).isoformat() for d in range(a.days)}
        sel = [i for i in items if i["date"] in days]
    outdir = ROOT.parent / "videos"
    failed = []
    for it in sel:
        if (outdir / f"{it['id']}.mp4").exists() and not a.force:
            print("skip", it["id"]); continue
        try:
            render(it, catalog, outdir, ROOT / "assets")
        except Exception as e:  # keep going: one failed reel must not block the rest
            print(f"FAILED {it['id']}: {e}")
            failed.append(it["id"])
    if failed:
        print("Failed:", ", ".join(failed))


if __name__ == "__main__":
    sys.exit(main())
