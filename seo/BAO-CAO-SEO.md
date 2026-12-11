# Báo cáo audit SEO – nhasachcgvn.com

Ngày kiểm tra: 11/12/2026 · Nền tảng: Webcake (Pancake) · Phương pháp: crawl trực tiếp HTML qua HTTP (không dùng trình duyệt). Đã đọc sitemap và kiểm tra mẫu **141 URL**: 50 sản phẩm, 35 danh mục, 35 bài viết và 21 trang tĩnh. Dữ liệu chi tiết nằm ở `data/crawl-mau-2026-12-11.csv`.

## Tổng quan

| Hạng mục | Hiện trạng | Đánh giá |
|---|---|---|
| Sitemap | `root_sitemaps.xml` gồm 4.919 sản phẩm, 249 danh mục, 128 bài viết, 19 trang | Tốt, nhưng đang chứa trang rác |
| robots.txt | Cho phép tất cả, có khai báo sitemap | Tốt |
| HTTPS / www | non-www chuyển 301 về `https://www.` | Tốt |
| Canonical | Có trên 100% trang mẫu, tự trỏ đúng URL | Tốt |
| Dữ liệu có cấu trúc (Schema) | **0/141 trang có JSON-LD** | **Nghiêm trọng** |
| Meta description sản phẩm | 49/50 dài hơn 160 ký tự (đang lấy toàn bộ mô tả sản phẩm) | **Nghiêm trọng** |
| Title sản phẩm | 38/50 dài hơn 60 ký tự, chủ yếu do hậu tố dài " \| Nhà Sách Công Giáo Việt Nam" | Trung bình |
| H1 | Có trên sản phẩm/danh mục/bài viết; **không có** trên Trang chủ, /blogs, Giới thiệu, Liên hệ | Cao |
| Ảnh thiếu alt | khoảng 45% ảnh (1.390/3.540) | Trung bình |
| Tốc độ | Thời gian phản hồi 1,6–2,5 giây/trang, HTML khoảng 350 KB, 50 thẻ script | Cao |
| Trang rác bị index | cart, checkout, login, register, profile, order, complete, search, **test**; `reset-password` trả 404 nhưng vẫn nằm trong sitemap | Cao |
| Đa ngôn ngữ | `/en` và `/vi` trả về **cùng nội dung tiếng Việt** như trang chủ, có hreflang và canonical riêng nên tạo nội dung trùng lặp | Cao |
| Open Graph trang chủ | `og:url`, `og:type`, `og:site_name` để trống | Thấp |

## Việc cần làm (theo thứ tự ưu tiên)

### P1. Thêm Schema (đã có code sẵn, chỉ cần dán vào)
Chưa trang nào có dữ liệu có cấu trúc, nên Google không hiển thị giá, tình trạng còn hàng, breadcrumb hay thông tin cửa hàng trên kết quả tìm kiếm.

1. `webcake/1-head-schema-cua-hang.html`: dán vào phần **Mã tùy chỉnh → head**. Khai báo Organization, Store/BookStore (gồm địa chỉ 183 Phùng Khoang, số điện thoại, bản đồ, Facebook, TikTok) và WebSite, phục vụ **SEO địa phương**. ⚠️ Cần sửa giờ mở cửa cho đúng (giá trị hiện tại chỉ là mẫu) và nên thêm toạ độ.
2. `webcake/2-footer-schema-tu-dong.html`: dán vào phần **Mã tùy chỉnh → cuối body**. Script tự đọc dữ liệu sản phẩm/bài viết mà Webcake đã nhúng sẵn trong trang và sinh:
   - **Product** cho trang sản phẩm: tên, ảnh, SKU, thương hiệu, giá VND, còn hàng/hết hàng; dùng AggregateOffer khi có nhiều phân loại giá; thêm đánh giá nếu có.
   - **BlogPosting** cho trang bài viết.
   - **BreadcrumbList** cho sản phẩm, danh mục và bài viết.
   - Đã chạy thử trên HTML thật của 3 trang (sản phẩm "Nến Thánh Giá trắng 12cm", một bài viết, một danh mục) và cho ra JSON-LD hợp lệ.
3. Sau khi dán, kiểm tra bằng [Rich Results Test](https://search.google.com/test/rich-results), rồi theo dõi mục *Sản phẩm* và *Breadcrumb* trong Search Console.

### P1. Viết lại meta description cho sản phẩm
Trường SEO (`meta_tags`) của sản phẩm đang để trống, nên Webcake lấy **toàn bộ mô tả**, kể cả emoji và khối giới thiệu cửa hàng, làm meta description, dài tới hơn 2.000 ký tự. Cần nhập mô tả SEO riêng cho từng sản phẩm (Webcake → Sản phẩm → SEO), dài 120–155 ký tự. Mẫu:

> `{Tên sản phẩm} – {điểm nổi bật/kích thước}. Hàng chính hãng, giá {giá}, giao toàn quốc. Showroom 183 Phùng Khoang, Hà Nội · Zalo 0365 234 717.`

Nên ưu tiên sản phẩm bán chạy và nhóm sách trước. 128 bài viết cũng nên làm tương tự, vì 22/35 bài trong mẫu có mô tả dài hơn 160 ký tự.

### P1. Loại trang rác khỏi chỉ mục
Trong Webcake → Trang → Cài đặt SEO, đặt **noindex** và bỏ chọn "hiện trong sitemap" cho: `/cart`, `/checkout`, `/login`, `/register`, `/profile`, `/order`, `/complete`, `/search`, `/kiem-tra-don-hang`. **Xoá trang `/test`**. Gỡ `/reset-password` (đang 404) khỏi sitemap.

### P2. Sửa trang `/en` và `/vi`
`/en` đang khai báo hreflang tiếng Anh nhưng hiển thị nội dung tiếng Việt, nên bị tính là trang trùng lặp. Có hai cách: (a) dịch thật nội dung tiếng Anh, hoặc (b) tắt đa ngôn ngữ hoặc gỡ hreflang và cho `/en`, `/vi` chuyển 301 hoặc đặt canonical về trang chủ. Nếu chưa có kế hoạch nội dung tiếng Anh, nên chọn (b).

### P2. Thẻ H1 và cấu trúc tiêu đề
- Trang chủ: thêm một H1, ví dụ "Nhà Sách Công Giáo Việt Nam – Sách & Đồ Công Giáo tại Hà Nội". Đổi tiêu đề các khối thành H2 (Sách Công Giáo, Tượng, Tràng hạt…).
- `/blogs`, Giới thiệu, Liên hệ: chuyển tiêu đề chính sang H1. Trong Webcake, chọn khối chữ → thẻ HTML → H1/H2.
- Danh mục và bài viết hiện không có H2. Danh mục nên có một đoạn mô tả 150–300 từ phía trên hoặc dưới lưới sản phẩm (có H2, chứa từ khoá: "sách Công Giáo", "tượng Đức Mẹ"…).

### P2. Rút gọn title
Đổi hậu tố title sản phẩm và bài viết từ " | Nhà Sách Công Giáo Việt Nam" (31 ký tự) sang " | NSCGVN" như danh mục đang dùng. Cách này giúp khoảng 75% title sản phẩm không bị Google cắt ngắn.

### P2. Tốc độ
- Thời gian phản hồi máy chủ 1,6–2,5 giây (header `X-SSR-Cache: MISS/EXPIRED`), HTML khoảng 350 KB và có 50 script.
- Gỡ các pixel/tracking không dùng tới (TikTok, Subiz, các mạng quảng cáo khai báo trong CSP…), giảm số khối và section ẩn trên mobile, nén ảnh banner trang chủ.
- Bỏ `user-scalable=no` trong viewport vì ảnh hưởng tới khả năng truy cập (accessibility) mà Lighthouse có chấm điểm.
- Nên đo lại bằng PageSpeed Insights API (cần API key miễn phí, vì quota chung đã hết khi kiểm tra).

### P3. Ảnh và Open Graph
- Khoảng 45% ảnh thiếu alt. Ảnh sản phẩm đang có alt kiểu "Tên SP_thumbnail_0": nên đặt alt mô tả, còn banner thì đặt alt theo nội dung khuyến mãi.
- Trang chủ: điền `og:url`, `og:type=website` và `og:site_name` (Webcake → Cài đặt SEO trang chủ).

### P3. SEO địa phương
- Xác minh và tối ưu **Google Business Profile**: danh mục chính "Hiệu sách", danh mục phụ "Cửa hàng đồ tôn giáo". Tên, địa chỉ, số điện thoại phải khớp tuyệt đối với website và schema.
- Đăng ảnh showroom và cập nhật hằng tuần, khuyến khích khách đánh giá.
- Tạo trang "Liên hệ/Showroom" có nhúng Google Maps, giờ mở cửa, hướng dẫn đường đi. Các bài "Giờ lễ nhà thờ tại Hà Nội" đang có traffic tốt, nên gắn liên kết nội bộ về trang này.

### P3. Nội dung và liên kết nội bộ
- Blog đang có các chủ đề tìm kiếm tốt (giờ lễ, Lời Chúa mỗi ngày, lịch Công Giáo 2027, quà rước lễ lần đầu). Mỗi bài nên dẫn 2–3 link tới **danh mục** liên quan, ví dụ bài lịch Công Giáo 2027 dẫn tới `/categories/...lich...`.
- Lập lịch nội dung theo mùa phụng vụ (Mùa Vọng, Giáng Sinh, Tết, Mùa Chay, Phục Sinh, tháng Hoa, tháng Mân Côi), đăng trước mùa 4–6 tuần.

## Công cụ
`tools/audit.py` dùng để crawl lại mẫu và so sánh sau khi sửa. Cách chạy: tải `root_sitemaps.xml` và các sitemap con về một thư mục, đặt tên `sm_*.xml`, rồi chạy `python3 tools/audit.py <thư mục>`.
