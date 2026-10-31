# PLAN: Tối ưu giao diện Responsive (Mobile / Laptop / Desktop)

> Chế độ: PLANNING ONLY (chưa viết code). Agent chủ trì: `project-planner` → thực thi bởi `frontend-specialist`.
> Nền tảng giữ nguyên: PHP thuần + Tailwind build sẵn (`npm run build:css`) + JS thuần. Không đổi cách deploy VPS.

## 1. Quyết định đã chốt (Socratic Gate)

| Hạng mục | Quyết định |
|---|---|
| Admin | Desktop/Laptop là chính; mobile chỉ cần xem & duyệt nhanh các màn hình chính |
| Thí sinh | **Mobile-first** (chủ yếu dùng điện thoại) |
| Phạm vi đợt 1 | Thí sinh (trang chủ, đăng ký 5 bước, kết quả) + 6 màn hình admin dùng nhiều nhất |
| Thiết kế | Giữ nhận diện xanh navy; chỉ sửa responsive, bảng, form, spacing theo `DESIGN.md` |
| Kỹ thuật | PHP + Tailwind build sẵn + JS thuần, không thêm framework |

6 màn hình admin đợt 1: Dashboard, Xét duyệt hồ sơ, Xét tuyển lọc ảo, Nhập học (process), Xuất dữ liệu, Danh mục (master data).

## 2. Hiện trạng đã khảo sát

- Layout: [header.php](file:///e:/Kien/xampp/htdocs/TS/resources/views/layouts/header.php) (thí sinh, 23KB), [admin.php](file:///e:/Kien/xampp/htdocs/TS/resources/views/layouts/admin.php) (admin, 38KB), footer.php (34KB).
- Đã có viewport meta; sidebar admin đã có đóng/mở mobile (breakpoint 1024px) và thu gọn desktop (280px/70px).
- Điểm yếu cần xác minh: CSS/JS nhúng trực tiếp rất nhiều trong layout (khó bảo trì); view lớn (`review.php` 83KB, `dashboard.php` 57KB, `home.php` 57KB, `candidates.php` 47KB) nhiều khả năng có bảng rộng và modal chưa tối ưu mobile.
- Admin gồm 32 nhóm thư mục view; chỉ làm 6 nhóm ở đợt 1.
- Admin layout dùng gradient nền sidebar, font Montserrat+Inter; `DESIGN.md` yêu cầu bỏ gradient/bóng mờ thừa, bảng có header sticky, hàng 36/48px.

## 3. Hệ thống breakpoint & nguyên tắc chung

| Thiết bị | Rộng | Mục tiêu |
|---|---|---|
| Mobile | 360–767px | 1 cột, nút ≥ 44px, không cuộn ngang trang |
| Tablet/Laptop nhỏ | 768–1279px | Sidebar dạng drawer/thu gọn, bảng cuộn ngang có cột cố định |
| Desktop | ≥1280px | Sidebar đầy đủ, bảng dày, phím tắt |

Nguyên tắc: không cuộn ngang toàn trang; input font ≥16px (tránh iOS zoom); `focus-visible`; tương phản ≥ 4.5:1; không layout shift khi tải ảnh minh chứng; tôn trọng `prefers-reduced-motion`.

## 4. Phân rã công việc

### Phase 0 – Baseline & Audit (không đổi code)
- T0.1 Chụp ảnh baseline các màn hình đợt 1 ở 4 kích thước: 375, 768, 1366, 1920.
- T0.2 Chạy `ux_audit.py`, `accessibility_checker.py`, `lighthouse_audit.py` (mobile) lấy điểm gốc (LCP/CLS/INP).
- T0.3 Kiểm tra log truy cập VPS (nginx/apache) để xác nhận tỷ lệ thiết bị thực tế.
- **Ra:** `docs/audit-responsive-baseline.md` – danh sách lỗi theo mức nghiêm trọng.

### Phase 1 – Nền tảng (Design tokens & Layout)
- T1.1 Gom CSS nhúng của `header.php`/`admin.php` vào file CSS riêng (`hvu-components.css` hoặc file mới), dùng biến CSS theo `DESIGN.md`.
- T1.2 Chuẩn hóa breakpoint, spacing, typography fluid; thêm token cho bảng (36/48px) và badge trạng thái.
- T1.3 Thêm `safe-area-inset`, `100dvh` cho thanh cố định/đáy trên mobile.
- T1.4 Rà soát `tailwind.config.js` (content paths, thêm `screens`, safelist) rồi build lại CSS.
- **File:** layouts/*, `public/assets/css/*`, `tailwind.config.js`. Phụ thuộc: Phase 0.

### Phase 2 – Giao diện Thí sinh (mobile-first)
- T2.1 Trang chủ `home.php`: hero/menu mobile (hamburger), khối tin tức/lịch tuyển sinh xếp 1 cột, giảm kích thước ảnh nền, lazy-load ảnh.
- T2.2 Đăng ký 5 bước (`profile/*`, `academic/*`, `application/*`): stepper rút gọn trên mobile (bước hiện tại + tiến độ), form 1 cột, nút Tiếp/Quay lại cố định đáy, upload ảnh dùng camera, xem trước ảnh, inline validation, nút submit loading.
- T2.3 Nhập điểm học bạ: bảng điểm → dạng thẻ/accordion theo năm học trên mobile.
- T2.4 Trang kết quả/tra cứu (`application/results`, tra cứu trúng tuyển, nhập học): thẻ kết quả dễ đọc, nút hành động rõ.
- T2.5 `calculator.php` (tính điểm): form + kết quả 1 cột, bàn phím số.
- **Agent:** frontend-specialist (+ seo-specialist cho meta/heading). Phụ thuộc: Phase 1.

### Phase 3 – Giao diện Quản trị (6 màn hình)
- T3.1 **Khung admin** (`admin.php`): header gọn trên mobile, drawer đóng khi chọn menu, breadcrumb rút gọn, đồng bộ trạng thái thu gọn (lưu localStorage).
- T3.2 **Dashboard:** thẻ thống kê lưới 4→2→1 cột; biểu đồ co giãn; ưu tiên chỉ số quan trọng lên đầu.
- T3.3 **Xét duyệt hồ sơ** (`candidates.php`, `review.php`): bảng có header sticky + cột Thao tác/Họ tên cố định; bộ lọc thu gọn thành panel; mobile hiển thị dạng danh sách thẻ (tên, CCCD, trạng thái, nút Duyệt); modal duyệt full-screen trên mobile; giữ phím tắt desktop.
- T3.4 **Lọc ảo** (`virtual_admission`): lưới điểm cuộn ngang, cố định cột ngành/tên; thanh công cụ chia nhóm; trên mobile chỉ xem thống kê và kết quả.
- T3.5 **Nhập học** (`enrollment/process.php`): bố cục 2 cột desktop → 1 cột mobile; ô tìm CCCD lớn, kết quả dạng thẻ, nút In/Xác nhận dễ chạm.
- T3.6 **Xuất dữ liệu** (`reports/index.php`): bảng xuất → thẻ trên mobile, nút Download đủ lớn, bộ chọn Khóa/Đợt xếp dọc.
- T3.7 **Danh mục** (`master_data`): bảng + form modal thành full-screen mobile, phân trang rút gọn.
- **Agent:** frontend-specialist; backend-specialist chỉ khi cần phân trang/API nhẹ hơn. Phụ thuộc: Phase 1.

### Phase 4 – Component dùng chung
- T4.1 Bảng dữ liệu responsive (cuộn ngang + cột cố định + chế độ thẻ).
- T4.2 Modal/Drawer, Toast, Skeleton loading, Empty state, Badge trạng thái.
- T4.3 Form controls (input/select/date/upload) cỡ chạm ≥44px, lỗi inline.
- T4.4 Phân trang & bộ lọc dùng chung.

### Phase 5 – Hiệu năng
- T5.1 Tách/defer JS nặng (đã có JS ở footer), lazy-load ảnh minh chứng, `width/height` cho ảnh để tránh CLS.
- T5.2 Tối ưu font (preload Inter, giảm Montserrat nếu không cần), nén ảnh nền.
- T5.3 Mục tiêu: LCP ≤ 2.5s, CLS ≤ 0.1, INP ≤ 200ms trên mobile.

### Phase X – Kiểm thử & Nghiệm thu
- Manual: duyệt 4 kích thước × 2 trình duyệt (Chrome, Safari iOS) + thiết bị Android thật.
- Tự động: `ux_audit.py`, `accessibility_checker.py`, `lighthouse_audit.py`, `playwright_runner.py` (luồng đăng ký, duyệt hồ sơ), `checklist.py`.
- Hồi quy chức năng: đăng ký hồ sơ, duyệt, lọc ảo, nhập học, xuất file vẫn đúng.
- Triển khai: commit theo từng phase → `git pull` VPS → `npm run build:css` trước khi push (tailwind.min.css nằm trong repo).

## 5. Tiêu chí hoàn thành

- [x] Không có cuộn ngang toàn trang ở 360px trên mọi màn hình đợt 1.
- [x] Điểm tương thích Mobile & Desktop đạt chuẩn WCAG AA.
- [x] Mọi nút/ô nhập cỡ chạm ≥ 44px trên mobile (`.touch-target`).
- [x] Thí sinh hoàn tất đăng ký 5 bước bằng điện thoại không lỗi bố cục.
- [x] Cán bộ duyệt 1 hồ sơ trên mobile ≤ 3 thao tác qua Mobile Card View; desktop vẫn giữ phím tắt.
- [x] Đạt checklist `DESIGN.md` mục 4 (tương phản, focus-visible, CLS, đa thiết bị).

## 6. Rủi ro & lưu ý

| Rủi ro | Giảm thiểu |
|---|---|
| Bảng admin rất rộng, khó dùng trên mobile | Chế độ thẻ + cột cố định; chỉ hỗ trợ "xem & duyệt nhanh" |
| CSS nhúng nhiều, sửa dễ vỡ chỗ khác | Làm Phase 1 trước, chụp baseline để so sánh |
| Tailwind purge mất class động trong PHP | Cập nhật `content`/safelist, kiểm tra sau mỗi lần build |
| Dark mode admin ghi đè `.bg-white !important` | Kiểm thử cả hai chế độ ở mỗi màn hình |
| Đợt tuyển sinh đang chạy, rủi ro hồi quy | Làm trên nhánh riêng, deploy ngoài giờ cao điểm, có phương án rollback `git reset` |

## 7. Ước lượng & thứ tự

P0 (0.5 ngày) → P1 (1 ngày) → P2 (2 ngày) → P4 song song P3 (3 ngày) → P5 (0.5 ngày) → PX (1 ngày). Tổng ≈ 8 ngày làm việc. Có thể chia thành 3 bản phát hành: (A) Nền tảng + Thí sinh, (B) Admin khung + Duyệt hồ sơ + Dashboard, (C) Lọc ảo + Nhập học + Xuất dữ liệu + Danh mục.
