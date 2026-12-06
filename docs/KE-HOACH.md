# Kế hoạch: Cổng cộng đồng & thư viện Công giáo

## 1. Tên miền gợi ý (phạm vi rộng: cộng đồng + thư viện + rao vặt...)

Tên "thư viện" giờ hơi hẹp. Ngoài ra `thuvienconggiao.vn` và `thuvienconggiaovietnam.net` đã có người dùng.
Các tên dưới đây **chưa được kiểm tra còn trống hay không**. Hãy tra ở Namecheap, Porkbun, Cloudflare
hoặc lookup.icann.org trước khi chốt.

| Tên | Ý nghĩa | Đuôi nên mua |
|---|---|---|
| **xomdao.com / .org** | "Xóm đạo": gần gũi, rất Việt, đúng tinh thần cộng đồng | .com + .org |
| **congdoanconggiao.org** | "Cộng đoàn": rõ nghĩa, dễ tìm trên Google | .org |
| **connhachua.org / .com** | "Con nhà Chúa": thân mật, dễ nhớ | .org + .com |
| **langconggiao.com** | "Làng Công giáo": hợp khi có cả chợ, việc làm, nhà trọ | .com |
| **nguoiconggiao.org / .net** | "Người Công giáo": trung tính, rõ nghĩa | .org |
| tulieuconggiao.org | Dành riêng cho mảng thư viện (có thể làm tên miền phụ) | .org |

Gợi ý: một tên chính cho cộng đồng (vd. `xomdao.org`), còn thư viện đặt ở `thuvien.xomdao.org`.

## 2. Ánh xạ yêu cầu → tính năng

| Yêu cầu | Cách làm trong MVP | Giai đoạn sau |
|---|---|---|
| Đăng ký, đăng bài, thảo luận | Flarum core, đăng nhập Google/Facebook | App di động (PWA) |
| Tin tức | Chuyên mục *Tin tức*, chỉ Ban điều hành mở bài | Tự lấy tin từ RSS các trang giáo phận |
| Giáo lý, Thắc mắc Công giáo | Chuyên mục + **chọn câu trả lời hay nhất** | Nhóm "Linh mục/Tu sĩ xác minh" có huy hiệu |
| Tâm sự ẩn danh (*confession*) | Xem mục 3 | Extension đăng ẩn danh riêng |
| Hái lộc Lời Chúa | Chuyên mục | Trang bốc thăm câu Lời Chúa ngẫu nhiên (xem mục 5) |
| Thư viện: Kinh Thánh, sách, tranh ảnh, tài nguyên | Chuyên mục + tải file (PDF, ảnh) | Kho số riêng có tìm kiếm toàn văn, lưu file trên cloud (Cloudflare R2/S3) |
| Thánh ca & cử điệu | Tải mp3, PDF bản nhạc; nhúng YouTube | Kho thánh ca có lọc theo mùa phụng vụ |
| Chia sẻ file thiết kế | Tải file (PSD, AI, PNG, CDR...) | Lưu file trên cloud, đếm lượt tải |
| Giáo dục nhân bản | Chuyên mục | |
| Kết nối & Hẹn hò | Chuyên mục **giới hạn quyền**: chỉ thành viên đã xác minh, từ 18 tuổi | Hồ sơ hẹn hò riêng, ghép đôi |
| Siêu thị, tượng ảnh, rao vặt | Chuyên mục *Chợ Công giáo* | Đăng tin có giá, ảnh, khu vực; thanh toán |
| Việc làm, nhà trọ | Chuyên mục + hồ sơ mở rộng (tỉnh/thành, giáo xứ) | Bộ lọc theo khu vực |
| Kiểm duyệt | Duyệt bài, báo cáo vi phạm, khóa tài khoản, ghi chú | Lọc từ ngữ tự động |

## 3. Tâm sự ẩn danh: cách làm trong MVP

Hiện chưa có extension đăng bài ẩn danh nào chạy được trên Flarum 2. Tạm làm như sau:

1. Tạo tài khoản **"Người giấu tên"** (do Ban điều hành giữ) và tài khoản **"Hộp thư Tâm sự"**.
2. Thành viên gửi tâm sự bằng **tin nhắn riêng** tới "Hộp thư Tâm sự".
3. Người điều hành bỏ chi tiết nhận dạng rồi đăng lại dưới tên "Người giấu tên" vào chuyên mục *Tâm sự ẩn danh*.
4. Ghi rõ trong mô tả chuyên mục: đây **không phải Bí tích Hòa Giải**. Kèm trang hướng dẫn xét mình và đi xưng tội.

Giai đoạn 2: viết extension nhỏ cho phép thành viên tự tick "đăng ẩn danh". Khi đó chỉ quản trị viên
thấy được tác giả thật.

## 4. Hạ tầng & chi phí (quy mô nhỏ, gần miễn phí)

| Hạng mục | Lựa chọn | Chi phí ước tính |
|---|---|---|
| Hosting | Shared hosting PHP 8.3 + MySQL tại VN, **hoặc** VPS 1–2 GB RAM, **hoặc** Oracle Cloud *Always Free* | 0 – 150.000 đ/tháng |
| Tên miền | .org / .com | ~250.000 – 400.000 đ/năm |
| Email gửi đi (SMTP) | Brevo (gói free ~300 email/ngày) hoặc Amazon SES | 0 đ lúc đầu |
| CDN, HTTPS, chống DDoS | Cloudflare gói Free | 0 đ |
| Lưu file lớn (sách, nhạc) | Cloudflare R2 (free 10 GB) | 0 đ lúc đầu |
| Sao lưu | Cron dump DB lên R2/Google Drive hằng ngày | 0 đ |

## 5. Lộ trình

**Giai đoạn 1 – MVP (đã có trong repo):** diễn đàn tiếng Việt, 13 chuyên mục chính + 18 chuyên mục con,
đăng ký/đăng nhập, đăng bài, hỏi đáp, bình chọn, tải file, nhắn tin, kiểm duyệt.

**Việc cần làm để ra mắt:** mua tên miền và hosting; cấu hình SMTP; viết nội quy; phân quyền chuyên mục;
lập Ban điều hành; đăng sẵn 10–20 bài mẫu để diễn đàn không trống.

**Giai đoạn 2:**
- Extension đăng ẩn danh.
- Trang **Hái lộc Lời Chúa**: bốc ngẫu nhiên một câu Lời Chúa.
- Đồng bộ tin RSS từ các trang Công giáo, có xin phép nguồn.
- Lưu file trên R2.

**Giai đoạn 3:**
- Kho thư viện số riêng, tìm kiếm toàn văn (Meilisearch).
- Rao vặt có giá và khu vực.
- Hồ sơ hẹn hò.
- Ứng dụng di động (PWA).

## 6. Lưu ý quan trọng

- **Bản quyền:** bản dịch Kinh Thánh Công giáo tiếng Việt (vd. bản của Nhóm Phiên Dịch CGKPV), sách, thánh ca
  và tranh ảnh phần lớn có bản quyền. Cần xin phép trước khi đăng toàn văn. Nội quy cần cấm đăng file vi phạm
  bản quyền và có quy trình gỡ bài khi bị khiếu nại.
- **Hẹn hò & trẻ vị thành niên:** chỉ người từ 18 tuổi, có xác minh. Chặn nhắn tin riêng với tài khoản mới.
  Có nút báo cáo và hướng dẫn an toàn.
- **Chợ & rao vặt:** cảnh báo lừa đảo, không cho đăng số tài khoản ngân hàng trong bài công khai,
  khuyến khích giao dịch trực tiếp tại giáo xứ.
- **Danh nghĩa Giáo hội:** không dùng tên, logo của HĐGMVN hay giáo phận khi chưa được phép.
  Nên xin một linh mục đồng hành để tư vấn nội dung giáo lý.
- **Dữ liệu cá nhân:** tuân thủ Nghị định 13/2023/NĐ-CP về bảo vệ dữ liệu cá nhân. Đã bật `flarum/gdpr` để
  thành viên tải về hoặc xóa dữ liệu của mình.
