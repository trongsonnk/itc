# Reels tự động – Nhà Sách Công Giáo VN

Hệ thống tự làm và đăng 2 Reels/ngày lên page Nhà Sách Công Giáo VN.

## Luồng chạy

1. **03:17 hằng ngày (giờ VN)** – GitHub Actions (`.github/workflows/render-reels.yml`):
   tải ảnh sản phẩm → đọc kịch bản `reels/data/scripts.json` → tạo giọng đọc AI →
   dựng video 1080×1920 → lưu vào `videos/<ngày>-sang.mp4` và `videos/<ngày>-toi.mp4`.
2. **06:30 và 20:00** – tác vụ hẹn giờ của Claude đăng video tương ứng lên page qua
   Windsor.ai (`create_reel`), dùng link
   `https://raw.githubusercontent.com/trongsonnk/itc/master/videos/<id>.mp4`.
3. Video cũ hơn 5 ngày tự xoá để repo gọn nhẹ.

## Sửa kịch bản

Mỗi Reels là một mục trong `reels/data/scripts.json`:

| Trường | Ý nghĩa |
| --- | --- |
| `id` | `YYYY-MM-DD-sang` hoặc `YYYY-MM-DD-toi` |
| `slot` | `sang` (ảnh chữ) hoặc `toi` (ảnh sản phẩm) |
| `theme` | `advent`, `christmas`, `newyear` – đổi màu nền |
| `hook` | Câu mở đầu hiện chữ to |
| `lines` | Các câu đọc, mỗi câu một khung phụ đề |
| `products` | Mã sản phẩm (ảnh lấy theo `reels/data/catalog.json`) |
| `caption` | Nội dung bài đăng kèm hashtag |
| `sale` | `true` nếu là bài có lời mời mua |

Sửa xong, vào tab **Actions → Render Reels NSCGVN → Run workflow** và chọn `force = true`
để render lại.

## Đổi giọng đọc

- Mặc định: giọng Microsoft miễn phí `vi-VN-HoaiMyNeural` (nữ). Giọng nam: đặt biến
  `EDGE_VOICE = vi-VN-NamMinhNeural` (Settings → Secrets and variables → Actions → Variables).
- ElevenLabs: thêm secret `ELEVENLABS_API_KEY`, biến `TTS_PROVIDER = elevenlabs`, tuỳ chọn
  `ELEVENLABS_VOICE_ID`.

## Chạy thử trên máy

```bash
pip install edge-tts pillow requests
python reels/fetch_assets.py
python reels/render.py --id 2026-12-10-sang
```
