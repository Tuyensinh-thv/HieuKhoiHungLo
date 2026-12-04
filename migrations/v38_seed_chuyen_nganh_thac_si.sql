-- Migration: v38_seed_chuyen_nganh_thac_si.sql
-- Description: Switch Master's admission majors to new 6-digit codes per Circular 74/2026/TT-BGDDT and deactivate old codes

BEGIN;

-- 1. Deactivate all old/sample codes first (keep records for historical reference)
UPDATE dm_chuyen_nganh_thac_si SET kich_hoat = FALSE, updated_at = NOW();

-- 2. Upsert 6 official Master's majors per Circular 74/2026/TT-BGDDT
INSERT INTO dm_chuyen_nganh_thac_si (ma_chuyen_nganh, ten_chuyen_nganh, chi_tieu, yeu_cau_nn_toi_thieu, kich_hoat, ghi_chu)
VALUES
    ('140101', 'Giáo dục học (Tiểu học)', 90, 'B1', TRUE, 'Thông tư 74/2026/TT-BGDĐT (Mã cũ: 8140101) - Định hướng: Ứng dụng (chuyên nghiệp), Nghiên cứu (học thuật)'),
    ('140110', 'Lý luận và phương pháp dạy học (bộ môn Toán)', 35, 'B1', TRUE, 'Thông tư 74/2026/TT-BGDĐT (Mã cũ: 8140111) - Định hướng: Ứng dụng (chuyên nghiệp), Nghiên cứu (học thuật)'),
    ('220130', 'Văn học', 20, 'B1', TRUE, 'Thông tư 74/2026/TT-BGDĐT (Mã cũ: 8220120) - Định hướng: Ứng dụng (chuyên nghiệp), Nghiên cứu (học thuật)'),
    ('310110', 'Quản lý kinh tế', 90, 'B1', TRUE, 'Thông tư 74/2026/TT-BGDĐT (Mã cũ: 8310110) - Định hướng: Ứng dụng (chuyên nghiệp), Nghiên cứu (học thuật)'),
    ('420101', 'Sinh học', 8, 'B1', TRUE, 'Thông tư 74/2026/TT-BGDĐT (Mã cũ: 8420101) - Định hướng: Ứng dụng (chuyên nghiệp), Nghiên cứu (học thuật)'),
    ('620110', 'Khoa học cây trồng', 7, 'B1', TRUE, 'Thông tư 74/2026/TT-BGDĐT (Mã cũ: 8620110) - Định hướng: Ứng dụng (chuyên nghiệp)')
ON CONFLICT (ma_chuyen_nganh) DO UPDATE SET
    ten_chuyen_nganh = EXCLUDED.ten_chuyen_nganh,
    chi_tieu = EXCLUDED.chi_tieu,
    yeu_cau_nn_toi_thieu = EXCLUDED.yeu_cau_nn_toi_thieu,
    kich_hoat = TRUE,
    ghi_chu = EXCLUDED.ghi_chu,
    updated_at = NOW();

-- 3. Map any existing applications using old 7-digit codes to new 6-digit codes
UPDATE ho_so_thac_si SET chuyen_nganh_dang_ky = '140101' WHERE chuyen_nganh_dang_ky = '8140101';
UPDATE ho_so_thac_si SET chuyen_nganh_dang_ky = '140110' WHERE chuyen_nganh_dang_ky = '8140111';
UPDATE ho_so_thac_si SET chuyen_nganh_dang_ky = '220130' WHERE chuyen_nganh_dang_ky = '8220120';
UPDATE ho_so_thac_si SET chuyen_nganh_dang_ky = '310110' WHERE chuyen_nganh_dang_ky = '8310110';
UPDATE ho_so_thac_si SET chuyen_nganh_dang_ky = '420101' WHERE chuyen_nganh_dang_ky = '8420101';
UPDATE ho_so_thac_si SET chuyen_nganh_dang_ky = '620110' WHERE chuyen_nganh_dang_ky = '8620110';

COMMIT;
