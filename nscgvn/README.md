# nscgvn.com – Nhà Sách Công Giáo Việt Nam

Website bán sách Công Giáo dựng trên **WordPress + WooCommerce**, kèm theme riêng `nscgvn`.

## Có gì trong thư mục này

```
nscgvn/
├── docker-compose.yml          # WordPress + MariaDB + WP-CLI (chạy thử / chạy trên VPS)
├── .env.example                # mật khẩu DB, tài khoản admin
├── scripts/
│   ├── setup.sh                # cài đặt tự động toàn bộ site bằng WP-CLI
│   └── import-products.php     # nhập/cập nhật sách từ CSV (khớp theo SKU)
├── data/
│   └── products-template.csv   # mẫu danh sách sách (mở bằng Excel/Google Sheets)
└── wp-content/themes/nscgvn/   # theme
```

### Chức năng

| Chức năng | Chi tiết |
|---|---|
| **Danh mục sách** | Kinh Thánh (Cựu Ước, Tân Ước), Giáo lý, Phụng vụ, Linh đạo, Hạnh các Thánh, Thần học, Hôn nhân – Gia đình, Thiếu nhi, Ảnh – Tượng, Vật phẩm đạo đức (Chuỗi Mân Côi, Thánh giá), Quà tặng Bí tích |
| **Chi tiết sách** | Tab "Thông tin sách": tác giả, NXB, năm, số trang, khổ; tên tác giả hiện dưới tiêu đề; ô tư vấn Gọi/Zalo |
| **Giỏ hàng + đặt hàng** | WooCommerce, tiền VND, form thanh toán rút gọn cho Việt Nam (Họ trước Tên, SĐT bắt buộc, bỏ mã bưu điện), **COD** + **chuyển khoản** (in thông tin TK trên trang cảm ơn & email), phí ship 30.000₫, miễn phí từ 500.000₫ |
| **Tin tức** | Chuyên mục: Lời Chúa mỗi ngày, Sách mới, Sự kiện, Góc suy niệm |
| **Liên hệ** | Trang Liên hệ có bản đồ Google Maps, nút Gọi / Zalo / Messenger; nút liên hệ nổi ở mọi trang |
| **Trang chủ** | Banner trích Lời Chúa, danh mục, sách nổi bật / mới / khuyến mãi, tin mới, bản đồ |
| **Khác** | Responsive (mobile), thẻ SEO + Open Graph cơ bản (tự tắt khi cài Yoast/Rank Math), font tiếng Việt Be Vietnam Pro |

---

## 1. Chạy bằng Docker (máy cá nhân hoặc VPS cloud)

```bash
cd nscgvn
cp .env.example .env          # sửa mật khẩu
docker compose up -d
docker compose run --rm wpcli sh /scripts/setup.sh
```

Mở http://localhost:8080 — quản trị: http://localhost:8080/wp-admin

> Trên VPS: đặt `SITE_URL=https://nscgvn.com`, `WP_PORT=8080` rồi dùng Nginx/Caddy làm reverse proxy + SSL
> (Caddy: `nscgvn.com { reverse_proxy localhost:8080 }` là có HTTPS tự động).

## 2. Cài lên hosting WordPress có sẵn (cPanel, Hostinger, Azdigi, …)

1. Cài WordPress cho tên miền `nscgvn.com` (thường có nút 1-click trong cPanel).
2. Nén theme: `cd wp-content/themes && zip -r nscgvn.zip nscgvn`
   → WP Admin › Giao diện › Giao diện › Thêm mới › Tải lên `nscgvn.zip` › Kích hoạt.
3. Cài plugin **WooCommerce**.
4. Nếu hosting có SSH + WP-CLI: tải `scripts/` lên, chạy trong thư mục WordPress:
   ```bash
   SITE_URL=https://nscgvn.com ADMIN_EMAIL=... DATA_DIR=/đường-dẫn/data sh /đường-dẫn/scripts/setup.sh
   ```
   Nếu không có SSH: tạo danh mục/trang/menu thủ công theo danh sách trong `scripts/setup.sh`,
   đặt trang "Liên hệ" dùng mẫu **Liên hệ**.

## 3. Cập nhật nội dung thật

**Giao diện › Tùy biến › Thông tin nhà sách**: SĐT, hotline, Zalo, Messenger, Facebook, YouTube, email, địa chỉ, giờ mở cửa, mã nhúng Google Maps (dán nguyên thẻ `<iframe>` từ Google Maps › Chia sẻ › Nhúng bản đồ), thông tin chuyển khoản.

**Giao diện › Tùy biến › Trang chủ**: câu Lời Chúa trên banner, mô tả, ảnh nền.

**Giao diện › Tùy biến › Nhận dạng trang**: logo, favicon.

**Sản phẩm › Danh mục**: thêm ảnh đại diện cho từng danh mục (hiện ở trang chủ).

### Nhập danh sách sách

Điền `data/products-template.csv` (giữ dòng tiêu đề, xoá 3 dòng ví dụ), lưu thành `data/products.csv`:

| Cột | Ý nghĩa |
|---|---|
| `sku` | Mã sách (duy nhất; chạy lại sẽ **cập nhật** theo mã này) |
| `ten` | Tên sách |
| `danh_muc` | slug danh mục, nhiều danh mục ngăn bằng `\|` (vd `kinh-thanh\|qua-tang`) |
| `gia`, `gia_khuyen_mai` | Giá (số, đơn vị đồng) |
| `ton_kho` | Số lượng tồn (để trống = không quản lý kho) |
| `tac_gia`, `nha_xuat_ban`, `nam_xuat_ban`, `so_trang`, `kich_thuoc` | Thông tin sách |
| `mo_ta_ngan`, `mo_ta` | Mô tả |
| `anh` | Link ảnh bìa (nhiều ảnh ngăn bằng `\|`) |
| `noi_bat` | `1` = hiện ở "Sách nổi bật" trang chủ |

Nhập:
```bash
docker compose run --rm wpcli wp eval-file /scripts/import-products.php /data/products.csv
```
Hoặc dùng trình nhập có sẵn của WooCommerce: **Sản phẩm › Nhập**.

Slug danh mục: `kinh-thanh`, `cuu-uoc`, `tan-uoc`, `giao-ly`, `phung-vu`, `linh-dao`, `hanh-cac-thanh`, `than-hoc`, `gia-dinh`, `thieu-nhi`, `anh-tuong`, `vat-pham`, `chuoi-man-coi`, `thanh-gia`, `qua-tang`.

## 4. Trỏ tên miền nscgvn.com

Tại nơi quản lý DNS: bản ghi `A` cho `@` và `www` → IP của hosting/VPS. Sau đó bật SSL (Let's Encrypt).

## Gợi ý plugin bổ sung

- **Contact Form 7** – chèn form liên hệ vào trang Liên hệ
- **Rank Math SEO** – SEO nâng cao, sitemap
- **UpdraftPlus** – sao lưu tự động lên Google Drive
- Cổng thanh toán VN (VNPay/MoMo) & tính phí ship GHN/GHTK – cài khi cần
