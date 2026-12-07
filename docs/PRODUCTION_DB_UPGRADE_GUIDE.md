# HƯỚNG DẪN & NHẬT KÝ NÂNG CẤP CSDL LÊN HỆ THỐNG CHÍNH THỨC (`tuyensinh.hvu.edu.vn`)

> **Mục đích:** Tổng hợp toàn bộ các thay đổi về cấu trúc cơ sở dữ liệu (bảng mới, cột mới, ràng buộc, snapshot và dữ liệu danh mục) đã được kiểm thử trên môi trường staging (`xettuyen`), dùng để nâng cấp đồng bộ lên CSDL chính thức (`tuyensinh_thv`) khi deploy.

---

## 0. BƯỚC BẮT BUỘC TRƯỚC KHI NÂNG CẤP: BACKUP CSDL CHÍNH THỨC

Trước khi chạy bất kỳ lệnh migration nào trên server chính thức, luôn tạo bản sao lưu dự phòng:

```bash
pg_dump -U tuyensinh_app -h 127.0.0.1 -d tuyensinh_thv -F c -f /root/backup_tuyensinh_thv_$(date +%Y%m%d_%H%M%S).dump
```

---

## 1. DANH SÁCH THAY ĐỔI CSDL THEO THỨ TỰ THỰC THI

Tất cả các tệp migration SQL đều được viết theo chuẩn **idempotent** (`IF NOT EXISTS` / `DO $$ ... END $$`), an toàn khi chạy trên dữ liệu đang vận hành (không xóa dữ liệu năm 2026).

### Bước 1: Phân hệ Tích hợp RESTful API (`v35`)
- **Tệp SQL:** [`migrations/v35_create_api_clients_and_logs.sql`](../migrations/v35_create_api_clients_and_logs.sql)
- **Nội dung thay đổi:**
  - Tạo mới bảng `api_clients` (quản lý Client Key, Secret Token, IP Whitelist, Scopes JSONB, Rate Limit).
  - Tạo mới bảng `api_logs` (lưu nhật ký gọi API).
  - Thêm 2 cột vào bảng `ket_qua_trung_tuyen`: `ma_sinh_vien VARCHAR(50)`, `lop_sinh_hoat VARCHAR(50)`.

### Bước 2: Phân hệ Tuyển sinh Đa bậc - Liên thông & Thạc sĩ (`v36_multi_tier`)
- **Tệp SQL:** [`migrations/v36_multi_tier_admission.sql`](../migrations/v36_multi_tier_admission.sql)
- **Nội dung thay đổi:**
  - Thêm cột `he_dao_tao` vào bảng `dot_tuyen_sinh` và `ho_so_xet_tuyen`.
  - Tạo mới bảng danh mục: `dm_nganh_lien_thong`, `dm_chuyen_nganh_thac_si`.
  - Tạo mới bảng hồ sơ: `ho_so_lien_thong`, `ho_so_thac_si`.

### Bước 3: Nâng cấp Danh mục Hành chính & Trường THPT 2027 (`v36_locations` + Script Import)
- **Tệp SQL:** [`migrations/v36_upgrade_master_locations_2027.sql`](../migrations/v36_upgrade_master_locations_2027.sql)
- **Script thực thi:** [`scripts/import_locations_2027.php`](../scripts/import_locations_2027.php) (yêu cầu thư mục `tmp/data.xlsx` và `tmp/Danh sach trường THPT.xls`).
- **Nội dung thay đổi:**
  - Tạo 3 bảng đóng băng lịch sử 2026: `dm_tinh_2026_snapshot`, `dm_xa_2026_snapshot`, `dm_truong_thpt_2026_snapshot`.
  - Mở rộng cột mới: `nam_cap_nhat` (trên `dm_tinh`, `dm_xa`, `dm_truong_thpt`), `ma_xa VARCHAR(15)` và `dia_chi TEXT` (trên `dm_truong_thpt`).
  - Không xóa mã cũ 2026 (bảo toàn Foreign Key cho thí sinh 2026); chuyển các mã cũ không dùng ở 2027 sang `is_active = FALSE` và upsert 34 Tỉnh/TP, 3.322 Xã/Phường, 4.922 Trường THPT mới.
- **Lệnh chạy (chỉ cần chạy script PHP, script tự gọi SQL `v36_upgrade_master_locations_2027.sql`):**
  ```bash
  # 1. Kiểm tra đối soát trước (không ghi DB)
  php scripts/import_locations_2027.php --dry-run

  # 2. Chạy cập nhật thật (trong Transaction + tự xóa cache)
  php scripts/import_locations_2027.php --apply
  ```

### Bước 4: Nâng cấp Hồ sơ Cao học / Thạc sĩ (`v37`)
- **Tệp SQL:** [`migrations/v37_upgrade_ho_so_thac_si.sql`](../migrations/v37_upgrade_ho_so_thac_si.sql)
- **Nội dung thay đổi (bảng `ho_so_thac_si`):**
  - Định danh & Cư trú: `noi_sinh`, `nguyen_quan`, `ngay_cap_cccd`, `noi_cap_cccd`, `cho_o_hien_nay`, `dia_chi_lien_he`.
  - Công tác: `nghe_nghiep`, `phong_ban`, `thoi_gian_bat_dau_cong_tac`.
  - Văn bằng & Bổ sung kiến thức (BSKT): `diem_tb_thang_4`, `loai_nganh_tot_nghiep` (`nganh_dung` / `nganh_gan` / `nganh_khac`), `so_tin_chi_bo_sung`.
  - Ngoại ngữ & Minh chứng: `ly_do_mien_ngoai_ngu`, `dang_ky_thi_b1`, `file_cccd`, `file_anh_3x4`, `file_don_bskt`.
  - Quản lý duyệt hồ sơ: `checklist_ho_so JSONB` (12 đầu mục hồ sơ bản cứng).

### Bước 5: Nạp Danh mục 6 Chuyên ngành Thạc sĩ theo Thông tư 74/2026/TT-BGDĐT (`v38`)
- **Tệp SQL:** [`migrations/v38_seed_chuyen_nganh_thac_si.sql`](../migrations/v38_seed_chuyen_nganh_thac_si.sql)
- **Nội dung thay đổi:** Tắt kích hoạt các mã ngành cũ và upsert 6 chuyên ngành Thạc sĩ mới (`140101`, `140110`, `220130`, `310110`, `420101`, `620110`) kèm chỉ tiêu vào `dm_chuyen_nganh_thac_si`, đồng thời ánh xạ các hồ sơ đang dùng mã 7 số cũ sang mã 6 số mới.

### Bước 6: Đồng bộ Menu Sidebar Admin (`v39`)
- **Tệp SQL:** [`migrations/v39_seed_admin_menus.sql`](../migrations/v39_seed_admin_menus.sql)
- **Nội dung thay đổi:** Tự động bổ sung 4 mục menu mới vào `admin_sidebar` (*Hồ sơ xét tuyển Liên thông*, *Hồ sơ xét tuyển Thạc sĩ*, *Danh mục Chuyên ngành ThS*, *Quản lý Khóa API*) nếu chưa tồn tại.

---

## 2. LỆNH CHẠY NHANH TOÀN BỘ MIGRATION SQL TRÊN SERVER CHÍNH THỨC

```bash
cd /var/www/tuyensinh

# Chạy các file SQL theo thứ tự
psql -U tuyensinh_app -h 127.0.0.1 -d tuyensinh_thv -f migrations/v35_create_api_clients_and_logs.sql
psql -U tuyensinh_app -h 127.0.0.1 -d tuyensinh_thv -f migrations/v36_multi_tier_admission.sql
psql -U tuyensinh_app -h 127.0.0.1 -d tuyensinh_thv -f migrations/v37_upgrade_ho_so_thac_si.sql
psql -U tuyensinh_app -h 127.0.0.1 -d tuyensinh_thv -f migrations/v38_seed_chuyen_nganh_thac_si.sql
psql -U tuyensinh_app -h 127.0.0.1 -d tuyensinh_thv -f migrations/v39_seed_admin_menus.sql

# Chạy đồng bộ danh mục 2027 (bao gồm v36_upgrade_master_locations_2027.sql + dữ liệu Excel)
php scripts/import_locations_2027.php --dry-run
php scripts/import_locations_2027.php --apply
```

---

## 3. CHECKLIST KIỂM TRA SAU KHI NÂNG CẤP

- [ ] Trang chủ & Trang chọn bậc (`/profile/select-program`) hiển thị đúng 3 bậc (ĐH Chính quy, Liên thông, Thạc sĩ).
- [ ] Form đăng ký mới hiển thị đúng 34 Tỉnh/TP, 3.322 Xã/Phường, 4.922 Trường THPT; hồ sơ thí sinh 2026 cũ vẫn mở xem và xuất báo cáo bình thường.
- [ ] Đăng ký Thạc sĩ (`/profile/thac-si/step1` $\rightarrow$ `step5`), In Đơn (`/profile/thac-si/print-don`), và Duyệt hồ sơ Admin (`/admin/thac-si/review`) hoạt động đầy đủ với các trường mới và checklist 12 đầu mục.
