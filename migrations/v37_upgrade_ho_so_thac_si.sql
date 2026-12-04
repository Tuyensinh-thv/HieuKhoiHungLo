-- Migration: v37_upgrade_ho_so_thac_si.sql
-- Description: Extend ho_so_thac_si with essential management fields, BSKT classification, and 12-item hardcopy checklist

BEGIN;

ALTER TABLE ho_so_thac_si
    -- 1. Định danh & Cư trú bổ sung
    ADD COLUMN IF NOT EXISTS noi_sinh TEXT,
    ADD COLUMN IF NOT EXISTS nguyen_quan TEXT,
    ADD COLUMN IF NOT EXISTS ngay_cap_cccd DATE,
    ADD COLUMN IF NOT EXISTS noi_cap_cccd VARCHAR(150),
    ADD COLUMN IF NOT EXISTS cho_o_hien_nay TEXT,
    ADD COLUMN IF NOT EXISTS dia_chi_lien_he TEXT,

    -- 2. Công tác
    ADD COLUMN IF NOT EXISTS nghe_nghiep VARCHAR(150),
    ADD COLUMN IF NOT EXISTS phong_ban VARCHAR(150),
    ADD COLUMN IF NOT EXISTS thoi_gian_bat_dau_cong_tac VARCHAR(50),

    -- 3. Văn bằng ĐH & Bổ sung kiến thức (BSKT)
    ADD COLUMN IF NOT EXISTS diem_tb_thang_4 NUMERIC(3,2),
    ADD COLUMN IF NOT EXISTS loai_nganh_tot_nghiep VARCHAR(20) DEFAULT 'nganh_dung',
    ADD COLUMN IF NOT EXISTS so_tin_chi_bo_sung INT DEFAULT 0,

    -- 4. Ngoại ngữ & File minh chứng bổ sung
    ADD COLUMN IF NOT EXISTS ly_do_mien_ngoai_ngu VARCHAR(255),
    ADD COLUMN IF NOT EXISTS dang_ky_thi_b1 BOOLEAN DEFAULT FALSE,
    ADD COLUMN IF NOT EXISTS file_cccd TEXT,
    ADD COLUMN IF NOT EXISTS file_anh_3x4 TEXT,
    ADD COLUMN IF NOT EXISTS file_don_bskt TEXT,

    -- 5. Checklist kiểm duyệt hồ sơ bản cứng cho Cán bộ QL (12 đầu mục)
    ADD COLUMN IF NOT EXISTS checklist_ho_so JSONB DEFAULT '{}'::jsonb;

DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint
        WHERE conname = 'chk_ho_so_thac_si_loai_nganh'
    ) THEN
        ALTER TABLE ho_so_thac_si
            ADD CONSTRAINT chk_ho_so_thac_si_loai_nganh
            CHECK (loai_nganh_tot_nghiep IN ('nganh_dung', 'nganh_gan', 'nganh_khac'));
    END IF;
END $$;

COMMIT;
