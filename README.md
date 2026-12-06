# Cộng đồng Công giáo – diễn đàn & thư viện (bản MVP)

Diễn đàn cộng đồng cho người Công giáo Việt Nam, xây trên [Flarum 2](https://flarum.org) (mã nguồn mở, PHP).
Thành viên đăng ký, đăng bài, thảo luận, bình chọn, tải file, nhắn tin riêng; nội dung chia theo
chuyên mục: tin tức, Lời Chúa, giáo lý, thắc mắc, tâm sự ẩn danh, thư viện, thánh ca & cử điệu,
thiết kế, giáo dục nhân bản, kết nối & hẹn hò, chợ Công giáo, việc làm, nhà trọ...

Kế hoạch, gợi ý tên miền và lộ trình: xem [docs/KE-HOACH.md](docs/KE-HOACH.md).

## Yêu cầu máy chủ

- PHP 8.3+ (có `pdo_mysql`, `gd`, `intl`, `mbstring`, `curl`, `dom`, `fileinfo`, `zip`, `tokenizer`)
- MySQL 8 / MariaDB 10.5+ (hoặc PostgreSQL / SQLite cho thử nghiệm)
- Composer 2
- SMTP để gửi email xác nhận đăng ký (vd. Brevo, Amazon SES, Gmail SMTP)
- Web server trỏ document root vào thư mục `public/` (đã có sẵn `.htaccess` cho Apache, `.nginx.conf` cho Nginx)

## Cài đặt

```bash
composer install --no-dev
cp deploy/install.yml.example deploy/install.yml   # điền DB, tên miền, tài khoản quản trị
php flarum install --file=deploy/install.yml
./scripts/bat-extension.sh                          # bật các extension của dự án
php scripts/tao-chuyen-muc.php https://ten-mien-cua-ban quantri 'mat-khau-quan-tri'
```

`tao-chuyen-muc.php` tạo chuyên mục qua REST API của Flarum từ `scripts/chuyen-muc.json`.
Sửa file JSON rồi chạy lại để thêm chuyên mục mới; chuyên mục đã có được giữ nguyên.

Sau đó vào trang quản trị `/admin` để:

1. **Email**: cấu hình SMTP (bắt buộc, nếu không thành viên mới không xác nhận được email).
2. **Quyền** (Permissions): chỉ Ban điều hành được mở bài ở *Tin tức*; *Kết nối & Hẹn hò* chỉ cho nhóm "Thành viên đã xác minh".
3. **FoF Terms**: thêm Nội quy & Chính sách riêng tư, bắt buộc đồng ý khi đăng ký.
4. **FoF OAuth**: bật đăng nhập bằng Google/Facebook (cần tạo app ở Google/Meta).
5. **FoF Upload**: giới hạn dung lượng, loại file (ảnh, PDF, mp3, file thiết kế).

## Extension đang dùng

| Tính năng | Extension |
|---|---|
| Tiếng Việt | `flarum-lang/vietnamese` |
| Chuyên mục | `flarum/tags`, `fof/follow-tags` |
| Hỏi đáp, chọn câu trả lời hay nhất | `fof/best-answer` |
| Bình chọn | `fof/polls` |
| Tải ảnh, PDF, nhạc, file thiết kế | `fof/upload` |
| Nhắn tin riêng / thảo luận riêng | `flarum/messages`, `fof/byobu` |
| Hồ sơ mở rộng (giáo xứ, giáo phận...) | `fof/masquerade` |
| Danh bạ thành viên, theo dõi người dùng | `fof/user-directory`, `ianm/follow-users` |
| Cảm xúc, thích, nhắc tên | `fof/reactions`, `flarum/likes`, `flarum/mentions` |
| Trang tĩnh, liên kết menu | `fof/pages`, `fof/links` |
| Nội quy khi đăng ký | `fof/terms` |
| Đăng nhập Google/Facebook | `fof/oauth` |
| Duyệt bài, báo cáo vi phạm, khóa tài khoản, ghi chú kiểm duyệt | `flarum/approval`, `flarum/flags`, `flarum/suspend`, `fof/moderator-notes` |
| Bản nháp, sitemap SEO, GDPR | `fof/drafts`, `fof/sitemap`, `flarum/gdpr` |
