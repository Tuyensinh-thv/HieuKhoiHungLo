# Kế hoạch Nâng cấp Giao diện Quản lý Danh mục (`master_data`)

## 1. Tổng quan & Mục tiêu (Overview)

Chuẩn hóa toàn bộ **11 màn hình bảng dữ liệu** trong nhóm **Quản lý danh mục** (`/admin/master-data/*`) sang phong cách bảng lưới hành chính/ERP hiện đại (theo Ảnh 1 & Ảnh 3 mẫu):

- **Kiểu chữ & Màu sắc đồng nhất:** Font `Inter` thống nhất toàn bảng; chữ dữ liệu và tiêu đề cột dùng màu đen thuần/gần đen (`#111827` / `#000000`), **không in đậm (`font-normal`, weight 400)** kể cả tiêu đề cột, mã danh mục hay số thứ tự.
- **Lưới bảng tối giản (Clean Grid):** Khung viền mảnh rõ ràng giữa các ô (`1px solid #e5e7eb`), nền trắng sạch, hover nhẹ nhàng (`#f9fafb`), bỏ hoàn toàn các badge màu mè/đậm nét hoặc gradient nặng nề trong cell.
- **Header bảng 2 hàng tích hợp trực tiếp (`<thead>`):**
  1. **Hàng 1 — Tiêu đề & Sắp xếp (`↑↓`):**
     - Cột 1 (phân loại theo tính năng của trang):
       - **Trang có xóa hàng loạt:** Nút làm mới dữ liệu (`↻`) ở hàng 1 + ô Checkbox chọn tất cả (`☐`) ở hàng 2.
       - **Trang không xóa hàng loạt:** Nút làm mới (`↻`) ở hàng 1 + nút xóa toàn bộ bộ lọc (`⊞` / `#`) ở hàng 2 (như Ảnh 3).
     - Cột 2: `TT` (Số thứ tự).
     - Các cột dữ liệu: Tên cột + icon mũi tên sắp xếp 2 chiều (`↑↓`).
     - Cột cuối: `Chức năng`.
  2. **Hàng 2 — Thanh lọc nội dòng (Inline Column Filters):**
     - Cột văn bản/mã: Ô `<input>` nhỏ gọn viền mảnh với placeholder là tên cột + icon phễu lọc (`∇`) bên phải.
     - Cột phân loại/trạng thái: `<select>` (`Tất cả ...`) viền nhấn tinh tế khi chọn lọc.
     - Ô cột `Chức năng`: Nút icon **Cấu hình cột hiển thị** (icon thanh trượt `sliders` như vùng khoanh xanh Ảnh 3) mở Popover chọn ẩn/hiện từng cột (lưu cấu hình theo bảng vào `localStorage`).
- **Cột `Chức năng` từng dòng:** Dùng bộ icon phẳng tối giản (`✎` Sửa, `+` Thêm nhanh/Chi tiết nếu có, `🗑` Xóa/Ngưng) không viền hộp rườm rà.

**Project Type:** `WEB` (PHP MVC + Tailwind CSS + Vanilla JS / Alpine.js, Admin Portal).

---

## 2. Tiêu chí nghiệm thu (Success Criteria)

1. Toàn bộ 11 màn hình bảng trong `resources/views/admin/master_data/` sử dụng chung một chuẩn CSS/JS bảng dữ liệu (`master-table-grid`), không trùng lặp logic JS lọc/sắp xếp/ẩn cột giữa các file view.
2. Tất cả chữ tiêu đề cột và nội dung ô đều là `font-normal` (400), màu đen (`text-gray-900` / `#111827`), cùng font `Inter`.
3. Nút **Cấu hình cột hiển thị** hoạt động ở mọi bảng, ghi nhớ trạng thái ẩn/hiện vào `localStorage` theo mã bảng (`grid_cols_{tableKey}`), có nút "Khôi phục mặc định" và không làm lệch hàng lọc thứ 2 của `<thead>` khi ẩn cột.
4. Bộ lọc từng cột + Sắp xếp hoạt động mượt mà:
   - **Client-side tức thì** với các bảng danh mục nhỏ (`< 500` dòng: Ngành, Môn học, Tổ hợp, Phương thức TS, Chuyên ngành ThS, Đợt tuyển sinh, Phân vùng, Quy đổi ngoại ngữ, Tỉnh/TP).
   - **Server-side kết hợp tham số GET (debounce/Enter + reset giữ phân trang chuẩn)** với bảng dữ liệu lớn có phân trang (`Trường THPT` ~11.759 dòng, `Xã/Phường` ~6.643 dòng, và giữ tương thích `Tỉnh/TP`).
5. Không có lỗi PHP syntax (`php -l`), không sử dụng màu tím/violet, đảm bảo cuộn ngang mượt trên màn hình nhỏ (`overflow-x-auto`) và giữ nguyên toàn bộ luồng CRUD / Import Excel / Export Excel / CSRF hiện hành.

---

## 3. Phân loại 11 màn hình danh mục & Thiết kế cột

### Nhóm A — Có Checkbox chọn nhiều (Hỗ trợ Xóa hàng loạt)
| STT | Màn hình | View File | Controller | Kiểu xử lý | Các cột & Loại lọc hàng 2 |
|---|---|---|---|---|---|
| 1 | Ngành đào tạo | `resources/views/admin/master_data/majors.php` | `MajorController` | Client-side | `Mã ngành` (text), `Tên ngành đào tạo` (text), `Nhóm` (select), `Chỉ tiêu` (text/sort), `KQHT L12` (text), `Điểm THPT` (text), `Điểm Học bạ` (text), `Trạng thái` (select) |
| 2 | Môn học | `resources/views/admin/master_data/subjects.php` | `SubjectController` | Client-side | `Mã môn` (text), `Tên môn học` (text), `Phân loại môn` (select), `Trường dữ liệu DB` (text) |
| 3 | Trường THPT | `resources/views/admin/master_data/schools.php` | `SchoolController` + `MasterData` | Server-side (11.759 dòng) | `Mã trường` (text), `Tên trường THPT` (text), `Khu vực` (select: KV1/KV2/KV2-NT/KV3), `Tỉnh / Thành phố` (select), `Trạng thái` (select) |
| 4 | Tỉnh / Thành phố | `resources/views/admin/master_data/provinces.php` | `ProvinceController` + `MasterData` | Server-side | `Mã tỉnh` (text), `Tên Tỉnh / Thành phố` (text), `Trạng thái` (select) |
| 5 | Xã / Phường | `resources/views/admin/master_data/wards.php` | `WardController` + `MasterData` | Server-side (6.643 dòng) | `Mã tỉnh` (text), `Tỉnh / Thành phố` (select), `Mã xã` (text), `Tên Xã / Phường` (text), `Trạng thái` (select) |

### Nhóm B — Không có Checkbox (Cột 1 là `↻` ở hàng 1, nút xóa lọc ở hàng 2 + Cột `TT`, như Ảnh 3)
| STT | Màn hình | View File | Controller | Kiểu xử lý | Ghi chú nghiệp vụ |
|---|---|---|---|---|---|
| 6 | Tổ hợp xét tuyển | `resources/views/admin/master_data/combinations.php` | `CombinationController` | Client-side | Theo yêu cầu người dùng: dùng cột `↻ + TT` (ẩn UI checkbox xóa hàng loạt ở view, giữ các action Thêm/Sửa/Xóa dòng đơn & Import/Export) |
| 7 | Phương thức TS | `resources/views/admin/master_data/phuong_thuc.php` | `MasterDataController` | Client-side | Lọc theo `Mã PT`, `Tên Phương thức`, `Mã nội bộ` (select), `Cờ ngành`, `Trạng thái` (select) |
| 8 | Chuyên ngành ThS | `resources/views/admin/master_data/chuyen_nganh_thac_si.php` | `Admin\ChuyenNganhThacSiController` | Client-side | Thêm cột `TT`, lọc theo `Mã CN`, `Tên chuyên ngành`, `Khoa quản lý` (select), `Chuẩn NN` (select), `Trạng thái` (select) |
| 9 | Đợt tuyển sinh | `resources/views/admin/master_data/sessions.php` | `SessionController` | Client-side | Lọc theo `Tên đợt`, `Phương thức` (select), `Năm` (select), `Trạng thái` (select) |
| 10 | Vùng tuyển sinh | `resources/views/admin/master_data/zones.php` | `ZoneController` | Client-side | Lọc theo `Mã tiền tố` (text), `Tỉnh / Thành phố` (select) |
| 11 | Quy đổi Ngoại ngữ | `resources/views/admin/master_data/language_rules.php` | `SettingController` | Client-side | Bỏ style bo tròn/in đậm cũ, chuẩn hóa thành lưới đen mảnh `Inter` đồng bộ |

*(Lưu ý: `settings.php` là form cấu hình hệ thống với các công tắc switch, không phải bảng danh mục dữ liệu nên giữ nguyên cấu trúc form).*

---

## 4. Kiến trúc kỹ thuật & Cấu trúc tệp (Tech Stack & File Structure)

Để không trùng lặp code across 11 file view, tách toàn bộ phần giao diện và hành vi dùng chung thành 1 module chuẩn:

```text
public/assets/
├── css/
│   └── master-table-grid.css           [NEW] Style chuẩn lưới ô vuông, font Inter regular 400 đen, header 2 tầng, popover cấu hình cột
└── js/
    └── master-table-grid.js            [NEW] Engine JS dùng chung:
                                              - Client-side filter (multi-column AND logic, bỏ dấu tiếng Việt tùy chọn)
                                              - Client-side column sort (↑↓)
                                              - Server-side form/query filter adapter (cho Trường THPT, Xã/Phường, Tỉnh)
                                              - Column Visibility Configurator + lưu localStorage (tự đồng bộ cả 2 hàng thead + tbody)
                                              - Bulk checkbox controller (select-all, đếm số mục đã chọn, toolbar xóa hàng loạt)

resources/views/admin/master_data/
├── partials/
│   └── grid_column_config_popover.php  [NEW] Template/helper render nút & popover cấu hình cột ở ô Chức năng
├── majors.php                          [MODIFY] Nhóm A
├── subjects.php                        [MODIFY] Nhóm A
├── schools.php                         [MODIFY] Nhóm A (server-side)
├── provinces.php                       [MODIFY] Nhóm A (server-side)
├── wards.php                           [MODIFY] Nhóm A (server-side)
├── combinations.php                    [MODIFY] Nhóm B (↻ + TT)
├── phuong_thuc.php                     [MODIFY] Nhóm B (↻ + TT)
├── chuyen_nganh_thac_si.php            [MODIFY] Nhóm B (↻ + TT)
├── sessions.php                        [MODIFY] Nhóm B (↻ + TT)
├── zones.php                           [MODIFY] Nhóm B (↻ + TT)
└── language_rules.php                  [MODIFY] Nhóm B (↻ + TT)

app/Models/MasterData.php & Controllers [MODIFY] Mở rộng bộ lọc cột riêng lẻ (vd: `ma_truong`, `ten_truong`, `ma_xa`, `ten_xa`, `is_active`) cho SchoolController, WardController, ProvinceController
```

---

## 5. Phân rã công việc chi tiết (Task Breakdown)

### Giai đoạn 1 — Thành phần Lõi dùng chung (Foundation)
- **T1.1 — Xây dựng CSS bảng chuẩn hành chính (`master-table-grid.css`)**
  - **Agent:** `frontend-specialist` | **Skill:** `clean-code`, `impeccable`
  - **Priority:** P0 | **Dependencies:** None
  - **INPUT:** Spec thiết kế từ Ảnh 1 & Ảnh 3 (nền trắng, viền `#e5e7eb`, chữ `#111827`, `font-weight: 400`, `font-family: 'Inter', sans-serif`, input lọc trong `<th>` chiều cao `28px`, mũi tên sort `↑↓`, popover cấu hình cột).
  - **OUTPUT:** File `public/assets/css/master-table-grid.css` và nạp có điều kiện (hoặc toàn cục nhẹ) trong `resources/views/layouts/admin.php`.
  - **VERIFY:** Kiểm tra trên DevTools tất cả `th`, `td` trong `.hv-grid-table` có `font-weight: 400`, `color: #111827` (hoặc `#000`), đường kẻ ô rõ nét.

- **T1.2 — Xây dựng JS Engine bảng đa năng (`master-table-grid.js`)**
  - **Agent:** `frontend-specialist` | **Skill:** `clean-code`
  - **Priority:** P0 | **Dependencies:** T1.1
  - **INPUT:** Yêu cầu lọc đa cột ở hàng 2 `<thead>`, sort 2 chiều ở hàng 1 `<thead>`, nút `↻` làm mới, nút xóa bộ lọc, bulk-checkbox sync, và popover ẩn/hiện cột lưu `localStorage`.
  - **OUTPUT:** File `public/assets/js/master-table-grid.js` hỗ trợ cả mode `data-grid-mode="client"` và `data-grid-mode="server"`.
  - **VERIFY:** Khi tick bỏ 1 cột bất kỳ trong popover cấu hình cột, cả ô tiêu đề (hàng 1), ô lọc (hàng 2) và ô dữ liệu (`tbody`) của cột đó đồng loạt ẩn, reload trang vẫn giữ nguyên trạng thái.

### Giai đoạn 2 — Mở rộng truy vấn Backend cho bảng phân trang lớn (Backend)
- **T2.1 — Hỗ trợ lọc theo từng cột cho `Trường THPT`, `Xã/Phường`, `Tỉnh/TP`**
  - **Agent:** `backend-specialist` | **Skill:** `database-design`, `clean-code`
  - **Priority:** P1 | **Dependencies:** None
  - **INPUT:** `app/Models/MasterData.php`, `SchoolController.php`, `WardController.php`, `ProvinceController.php` hiện tại chỉ có 1 ô `search` chung.
  - **OUTPUT:** Tách thêm các tham số lọc chi tiết từ URL (`ma_truong`, `ten_truong`, `khu_vuc`, `ma_tinh`, `ma_xa`, `ten_xa`, `is_active`) kèm parameterized SQL an toàn, giữ tương thích tham số `search` cũ và chức năng Export Excel theo bộ lọc.
  - **VERIFY:** Chạy `php -l` và test truy vấn SQL trên DB `tuyensinh_thv` trả về đúng số dòng, đúng trang, phân trang giữ nguyên filter.

### Giai đoạn 3 — Nâng cấp 5 trang Nhóm A (Có Checkbox xóa hàng loạt)
- **T3.1 — Chuẩn hóa `majors.php` & `subjects.php` (Client-side + Bulk Checkbox)**
  - **Agent:** `frontend-specialist` | **Skill:** `clean-code`, `impeccable`
  - **Priority:** P1 | **Dependencies:** T1.1, T1.2
  - **INPUT:** `resources/views/admin/master_data/majors.php`, `subjects.php`.
  - **OUTPUT:** Giao diện bảng lưới 2 hàng header, lọc tức thì theo từng cột, sort `↑↓`, cấu hình cột, cột 1 `↻` + checkbox chọn nhiều, nút hành động phẳng dạng icon.
  - **VERIFY:** `php -l`, test lọc + xóa hàng loạt + thêm/sửa/xóa đơn + ẩn hiện cột.

- **T3.2 — Chuẩn hóa `schools.php`, `provinces.php`, `wards.php` (Server-side + Bulk Checkbox)**
  - **Agent:** `frontend-specialist` | **Skill:** `clean-code`, `impeccable`
  - **Priority:** P1 | **Dependencies:** T1.1, T1.2, T2.1
  - **INPUT:** `resources/views/admin/master_data/schools.php`, `provinces.php`, `wards.php` (bỏ hộp lọc rườm rà tách rời phía trên, đưa toàn bộ ô lọc vào thẳng hàng 2 của bảng `<thead>`).
  - **OUTPUT:** Giao diện 2 hàng header thống nhất với Nhóm A, lọc server-side khi nhập/chọn dropdown, giữ nút Export/Import/Thêm mới gọn ở thanh header trên cùng.
  - **VERIFY:** `php -l`, test lọc `Trường THPT` (11.759 dòng) theo `Mã trường` / `Tỉnh` / `Khu vực` và phân trang giữ nguyên điều kiện lọc.

### Giai đoạn 4 — Nâng cấp 6 trang Nhóm B (Cột đầu `↻ + TT`, không Checkbox)
- **T4.1 — Chuẩn hóa `phuong_thuc.php`, `chuyen_nganh_thac_si.php`, `combinations.php`**
  - **Agent:** `frontend-specialist` | **Skill:** `clean-code`, `impeccable`
  - **Priority:** P1 | **Dependencies:** T1.1, T1.2
  - **INPUT:** `phuong_thuc.php`, `chuyen_nganh_thac_si.php`, `combinations.php`.
  - **OUTPUT:** Áp dụng đúng layout Ảnh 3 (cột 1 `↻` ở hàng 1 + nút reset filter ở hàng 2, cột 2 `TT`, hàng 2 lọc nội dòng, nút cấu hình cột ở `Chức năng`, icon thao tác phẳng, chữ đen không đậm).
  - **VERIFY:** `php -l`, kiểm tra CRUD modal (Tạo/Sửa/Xóa) vẫn chạy đầy đủ, không gãy form POST.

- **T4.2 — Chuẩn hóa `sessions.php`, `zones.php`, `language_rules.php`**
  - **Agent:** `frontend-specialist` | **Skill:** `clean-code`, `impeccable`
  - **Priority:** P2 | **Dependencies:** T1.1, T1.2
  - **INPUT:** `sessions.php`, `zones.php`, `language_rules.php` (đặc biệt `language_rules.php` hiện đang lệch style cũ `bg-slate-100`, `rounded-full`).
  - **OUTPUT:** Đưa toàn bộ về chuẩn bảng hành chính 2 hàng header, font `Inter` regular 400 màu đen, đầy đủ lọc cột & cấu hình cột.
  - **VERIFY:** `php -l`, test tìm kiếm/lọc và mở modal thêm/sửa/xóa trên từng trang.

---

## 6. Rủi ro & Phương án dự phòng (Risks & Rollback)

| Rủi ro | Biện pháp phòng ngừa |
|---|---|
| Bảng nhiều cột bị vỡ khi ẩn cột (`colspan` lệch hàng) | JS engine gắn `data-col-key` đồng bộ lên cả `th` hàng 1, `th` hàng 2, và `td` tương ứng trong `tbody` nên ẩn/hiện luôn đồng khớp 100%. |
| Bảng phân trang server (`schools`, `wards`) mất điều kiện lọc khi bấm sang trang 2 hoặc bấm sort | Hàm helper PHP `sortUrl()` và `pageUrl()` dùng `$_GET` hiện tại để bảo toàn toàn bộ tham số lọc cột khi chuyển trang hoặc đổi chiều sắp xếp. |
| CSS `font-bold` thừa kế từ class cũ hoặc Tailwind | CSS `.hv-grid-table th, .hv-grid-table td` ép `font-weight: 400 !important; color: #111827;` và dọn sạch các class `font-bold`/`font-semibold`/`font-black` bên trong view. |
| Rollback nhanh | Thực hiện theo từng Giai đoạn và commit Git rõ ràng cho Tầng lõi + từng nhóm trang để dễ dàng revert từng phần nếu cần. |

---

## Phase X: Final Verification Checklist

- [x] Chạy `php -l` trên tất cả file PHP mới & sửa đổi (`0` syntax error).
- [x] Kiểm tra bằng trình duyệt Headless Chrome (Desktop 1366px & Mobile 390px) trên toàn bộ 11 màn hình `/admin/master-data/*`.
- [x] Xác nhận chữ đen (`#111827` / `rgb(17, 24, 39)`), không đậm (`font-weight: 400`), đúng font `Inter`, viền lưới đều, không có màu tím/violet bên trong bảng.
- [x] Xác nhận nút Cấu hình cột hiển thị lưu đúng `localStorage` trên từng trang độc lập (`hv_grid_cols_<gridKey>`).
- [x] Xác nhận truy vấn lọc từng cột & phân trang (`schools`, `provinces`, `wards`) hoạt động chính xác với CSDL `tuyensinh_thv`, và bổ sung route `POST /admin/master-data/language-rules/delete` cùng fallback an toàn ở `ScoreConversion::getAllRules()`.
