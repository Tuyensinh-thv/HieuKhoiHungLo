-- Migration: v36_upgrade_master_locations_2027.sql
-- Description: Preserve 2026 location snapshots and extend schema for 2027 administrative & high school catalogs (QD 19/2025/QD-TTg)

BEGIN;

-- 1. Create immutable 2026 snapshot tables if not exists (run once before 2027 upsert)
CREATE TABLE IF NOT EXISTS dm_tinh_2026_snapshot AS
SELECT *, CURRENT_TIMESTAMP AS snapshotted_at FROM dm_tinh WHERE 1=0;

INSERT INTO dm_tinh_2026_snapshot (ma_tinh, ten_tinh, is_active, snapshotted_at)
SELECT ma_tinh, ten_tinh, is_active, CURRENT_TIMESTAMP
FROM dm_tinh
WHERE NOT EXISTS (SELECT 1 FROM dm_tinh_2026_snapshot LIMIT 1);

CREATE TABLE IF NOT EXISTS dm_xa_2026_snapshot AS
SELECT *, CURRENT_TIMESTAMP AS snapshotted_at FROM dm_xa WHERE 1=0;

INSERT INTO dm_xa_2026_snapshot (ma_xa, ten_xa, ma_tinh, is_active, snapshotted_at)
SELECT ma_xa, ten_xa, ma_tinh, is_active, CURRENT_TIMESTAMP
FROM dm_xa
WHERE NOT EXISTS (SELECT 1 FROM dm_xa_2026_snapshot LIMIT 1);

CREATE TABLE IF NOT EXISTS dm_truong_thpt_2026_snapshot AS
SELECT *, CURRENT_TIMESTAMP AS snapshotted_at FROM dm_truong_thpt WHERE 1=0;

INSERT INTO dm_truong_thpt_2026_snapshot (ma_truong, ten_truong, khu_vuc, ma_tinh, is_active, snapshotted_at)
SELECT ma_truong, ten_truong, khu_vuc, ma_tinh, is_active, CURRENT_TIMESTAMP
FROM dm_truong_thpt
WHERE NOT EXISTS (SELECT 1 FROM dm_truong_thpt_2026_snapshot LIMIT 1);

-- 2. Extend active master tables with 2027 metadata columns
ALTER TABLE dm_tinh
    ADD COLUMN IF NOT EXISTS nam_cap_nhat INT DEFAULT 2026;

ALTER TABLE dm_xa
    ADD COLUMN IF NOT EXISTS nam_cap_nhat INT DEFAULT 2026;

ALTER TABLE dm_truong_thpt
    ADD COLUMN IF NOT EXISTS ma_xa VARCHAR(15) NULL,
    ADD COLUMN IF NOT EXISTS dia_chi TEXT NULL,
    ADD COLUMN IF NOT EXISTS nam_cap_nhat INT DEFAULT 2026;

-- 3. Helpful indexes for 2027 filtering & ward-school lookups
CREATE INDEX IF NOT EXISTS idx_dm_tinh_active ON dm_tinh(is_active);
CREATE INDEX IF NOT EXISTS idx_dm_xa_tinh_active ON dm_xa(ma_tinh, is_active);
CREATE INDEX IF NOT EXISTS idx_dm_truong_tinh_active ON dm_truong_thpt(ma_tinh, is_active);
CREATE INDEX IF NOT EXISTS idx_dm_truong_ma_xa ON dm_truong_thpt(ma_xa);

COMMIT;
