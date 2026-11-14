-- ==============================================================================
-- Migration v36: Mở rộng hệ thống tuyển sinh Đa bậc đào tạo (Multi-tier Admission)
-- Bao gồm: Đại học Chính quy (dai_hoc), Đại học Liên thông (lien_thong), Thạc sĩ (thac_si)
-- ==============================================================================

-- 1. Thêm cột he_dao_tao vào bảng đợt tuyển sinh
ALTER TABLE dot_tuyen_sinh
    ADD COLUMN IF NOT EXISTS he_dao_tao VARCHAR(20) DEFAULT 'dai_hoc';

DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint WHERE conname = 'chk_dot_tuyen_sinh_he_dao_tao'
    ) THEN
        ALTER TABLE dot_tuyen_sinh
            ADD CONSTRAINT chk_dot_tuyen_sinh_he_dao_tao
            CHECK (he_dao_tao IN ('dai_hoc', 'lien_thong', 'thac_si'));
    END IF;
END $$;

COMMENT ON COLUMN dot_tuyen_sinh.he_dao_tao IS 'Bậc đào tạo của đợt tuyển sinh: dai_hoc, lien_thong, thac_si';

-- 2. Thêm cột he_dao_tao vào hồ sơ xét tuyển
ALTER TABLE ho_so_xet_tuyen
    ADD COLUMN IF NOT EXISTS he_dao_tao VARCHAR(20) DEFAULT 'dai_hoc';

DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint WHERE conname = 'chk_ho_so_he_dao_tao'
    ) THEN
        ALTER TABLE ho_so_xet_tuyen
            ADD CONSTRAINT chk_ho_so_he_dao_tao
            CHECK (he_dao_tao IN ('dai_hoc', 'lien_thong', 'thac_si'));
    END IF;
END $$;

COMMENT ON COLUMN ho_so_xet_tuyen.he_dao_tao IS 'Bậc đào tạo ứng với hồ sơ nộp: dai_hoc, lien_thong, thac_si';

-- 3. Thêm cột he_dao_tao vào danh mục ngành
ALTER TABLE dm_nganh
    ADD COLUMN IF NOT EXISTS he_dao_tao VARCHAR(20) DEFAULT 'dai_hoc';

DO $$
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM pg_constraint WHERE conname = 'chk_dm_nganh_he_dao_tao'
    ) THEN
        ALTER TABLE dm_nganh
            ADD CONSTRAINT chk_dm_nganh_he_dao_tao
            CHECK (he_dao_tao IN ('dai_hoc', 'lien_thong', 'thac_si'));
    END IF;
END $$;

-- 4. Bảng danh mục chuyên ngành Thạc sĩ
CREATE TABLE IF NOT EXISTS dm_chuyen_nganh_thac_si (
    id SERIAL PRIMARY KEY,
    ma_chuyen_nganh VARCHAR(50) UNIQUE NOT NULL,
    ten_chuyen_nganh VARCHAR(255) NOT NULL,
    khoa_quan_ly VARCHAR(255),
    nganh_dung TEXT[],
    nganh_gan TEXT[],
    chi_tieu INT DEFAULT 0,
    diem_chuan NUMERIC(4,2) DEFAULT 0,
    yeu_cau_nn_toi_thieu VARCHAR(20) DEFAULT 'B1',
    kich_hoat BOOLEAN DEFAULT TRUE,
    ghi_chu TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

COMMENT ON TABLE dm_chuyen_nganh_thac_si IS 'Danh mục các chuyên ngành đào tạo trình độ Thạc sĩ';

-- 5. Bảng hồ sơ thí sinh đăng ký Đại học Liên thông (ho_so_lien_thong)
CREATE TABLE IF NOT EXISTS ho_so_lien_thong (
    id BIGSERIAL PRIMARY KEY,
    so_cccd TEXT NOT NULL REFERENCES thi_sinh(so_cccd) ON DELETE CASCADE,
    ho_so_id BIGINT REFERENCES ho_so_xet_tuyen(id) ON DELETE CASCADE,
    dot_tuyen_sinh_id INT REFERENCES dot_tuyen_sinh(id) ON DELETE SET NULL,

    -- Văn bằng trước
    bac_tot_nghiep VARCHAR(30) NOT NULL CHECK (bac_tot_nghiep IN ('trung_cap', 'cao_dang', 'dai_hoc')),
    truong_tot_nghiep TEXT NOT NULL,
    nganh_tot_nghiep TEXT NOT NULL,
    he_dao_tao_cu VARCHAR(50),
    nam_tot_nghiep INT NOT NULL,
    loai_tot_nghiep VARCHAR(50),

    -- Điểm và kết quả
    diem_tbcht NUMERIC(4,2) NOT NULL DEFAULT 0,
    doi_tuong_uu_tien VARCHAR(20),
    diem_uu_tien NUMERIC(4,2) DEFAULT 0,
    diem_xet_tuyen NUMERIC(5,2) DEFAULT 0,

    -- Ngành đăng ký xét tuyển liên thông
    ma_nganh_dang_ky VARCHAR(50) NOT NULL,
    dia_diem_lien_ket TEXT,

    -- Minh chứng đính kèm
    file_bang_tot_nghiep TEXT,
    file_bang_diem TEXT,
    file_cccd TEXT,
    file_giay_uu_tien TEXT,

    -- Trạng thái duyệt
    trang_thai VARCHAR(50) DEFAULT 'ChoDuyet',
    ghi_chu_duyet TEXT,
    nguoi_duyet_id INT,
    ngay_duyet TIMESTAMP,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_ho_so_lien_thong_cccd_hoso UNIQUE (so_cccd, ho_so_id)
);

CREATE INDEX IF NOT EXISTS idx_ho_so_lt_cccd ON ho_so_lien_thong(so_cccd);
CREATE INDEX IF NOT EXISTS idx_ho_so_lt_dot ON ho_so_lien_thong(dot_tuyen_sinh_id);

-- 6. Bảng hồ sơ thí sinh đăng ký Thạc sĩ (ho_so_thac_si)
CREATE TABLE IF NOT EXISTS ho_so_thac_si (
    id BIGSERIAL PRIMARY KEY,
    so_cccd TEXT NOT NULL REFERENCES thi_sinh(so_cccd) ON DELETE CASCADE,
    ho_so_id BIGINT REFERENCES ho_so_xet_tuyen(id) ON DELETE CASCADE,
    dot_tuyen_sinh_id INT REFERENCES dot_tuyen_sinh(id) ON DELETE SET NULL,

    -- Thông tin cá nhân & lý lịch bổ sung
    ton_giao VARCHAR(50),
    thanh_phan_gia_dinh VARCHAR(100),
    trinh_do_van_hoa VARCHAR(50) DEFAULT '12/12',
    ngay_vao_dang DATE,
    tinh_trang_suc_khoe VARCHAR(100),

    -- Thông tin công tác
    doi_tuong_du_thi VARCHAR(30) DEFAULT 'tu_do' CHECK (doi_tuong_du_thi IN ('cu_di_hoc', 'tu_do')),
    co_quan_cong_tac TEXT,
    chuc_vu VARCHAR(100),
    dien_can_bo VARCHAR(30) CHECK (dien_can_bo IN ('bien_che', 'hop_dong', 'tu_do', NULL)),
    tham_nien_nam INT DEFAULT 0,
    dien_thoai_co_quan VARCHAR(30),

    -- Hoàn cảnh gia đình (phục vụ Sơ yếu lý lịch chuẩn HVU)
    ho_ten_bo VARCHAR(150), nam_sinh_bo INT, nghe_nghiep_bo VARCHAR(150), cho_o_bo TEXT,
    ho_ten_me VARCHAR(150), nam_sinh_me INT, nghe_nghiep_me VARCHAR(150), cho_o_me TEXT,
    ho_ten_vo_chong VARCHAR(150), nam_sinh_vo_chong INT, nghe_nghiep_vo_chong VARCHAR(150), cho_o_vo_chong TEXT,

    -- Văn bằng Đại học
    truong_tot_nghiep TEXT NOT NULL,
    nganh_tot_nghiep TEXT NOT NULL,
    he_dao_tao_dh VARCHAR(50),
    nam_tot_nghiep INT NOT NULL,
    loai_tot_nghiep VARCHAR(50) NOT NULL,
    diem_tb_toan_khoa NUMERIC(4,2) NOT NULL,

    -- Chuyên ngành đăng ký tuyển sinh
    chuyen_nganh_dang_ky VARCHAR(50) NOT NULL,
    chuong_trinh_dao_tao VARCHAR(30) DEFAULT 'ung_dung' CHECK (chuong_trinh_dao_tao IN ('nghien_cuu', 'ung_dung')),
    he_dao_tao_dang_ky VARCHAR(30) DEFAULT 'chinh_quy' CHECK (he_dao_tao_dang_ky IN ('chinh_quy', 'vlvh')),

    -- Bổ sung kiến thức (BSKT)
    can_hoc_bo_sung BOOLEAN DEFAULT FALSE,
    mon_hoc_bo_sung TEXT,

    -- Ngoại ngữ (chuẩn xét tuyển hồ sơ ThS)
    dien_mien_ngoai_ngu BOOLEAN DEFAULT FALSE,
    loai_chung_chi_nn VARCHAR(50),
    diem_chung_chi_nn VARCHAR(50),
    ngay_cap_chung_chi DATE,
    diem_nn_quy_doi NUMERIC(4,2) DEFAULT 0,

    -- Đối tượng ưu tiên
    uu_tien_kv1_2nam BOOLEAN DEFAULT FALSE,
    uu_tien_thuong_binh BOOLEAN DEFAULT FALSE,
    uu_tien_con_liet_si BOOLEAN DEFAULT FALSE,
    uu_tien_anh_hung BOOLEAN DEFAULT FALSE,
    uu_tien_dan_toc_kv1 BOOLEAN DEFAULT FALSE,
    uu_tien_chat_doc_da_cam BOOLEAN DEFAULT FALSE,
    diem_uu_tien NUMERIC(4,2) DEFAULT 0,

    -- Điểm xét tuyển Thạc sĩ tổng hợp
    diem_xet_tuyen NUMERIC(5,2) DEFAULT 0,

    -- Tệp minh chứng
    file_so_yeu_ly_lich TEXT,
    file_bang_dai_hoc TEXT,
    file_bang_diem_dh TEXT,
    file_chung_chi_nn TEXT,
    file_giay_uu_tien TEXT,
    file_quyet_dinh_cu_di_hoc TEXT,

    -- Trạng thái duyệt
    trang_thai VARCHAR(50) DEFAULT 'ChoDuyet',
    ghi_chu_duyet TEXT,
    nguoi_duyet_id INT,
    ngay_duyet TIMESTAMP,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_ho_so_thac_si_cccd_hoso UNIQUE (so_cccd, ho_so_id)
);

CREATE INDEX IF NOT EXISTS idx_ho_so_ts_cccd ON ho_so_thac_si(so_cccd);
CREATE INDEX IF NOT EXISTS idx_ho_so_ts_dot ON ho_so_thac_si(dot_tuyen_sinh_id);
CREATE INDEX IF NOT EXISTS idx_ho_so_ts_nganh ON ho_so_thac_si(chuyen_nganh_dang_ky);

-- 7. Bổ sung trường he_dao_tao cho ket_qua_trung_tuyen
ALTER TABLE ket_qua_trung_tuyen
    ADD COLUMN IF NOT EXISTS he_dao_tao VARCHAR(20) DEFAULT 'dai_hoc';
