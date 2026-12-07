-- Migration: v39_seed_admin_menus.sql
-- Description: Ensure Admin Sidebar menus exist for Multi-tier Admissions (Lien thong, Thac si) and API Integration

BEGIN;

DO $$
DECLARE
    v_hoso_parent_id INT;
    v_danhmuc_parent_id INT;
    v_hethong_parent_id INT;
BEGIN
    -- Resolve parent menu IDs dynamically by existing child URLs (fallback to title match)
    SELECT parent_id INTO v_hoso_parent_id
    FROM menus
    WHERE position = 'admin_sidebar' AND url = '/admin/candidates' AND parent_id IS NOT NULL
    LIMIT 1;
    IF v_hoso_parent_id IS NULL THEN
        SELECT id INTO v_hoso_parent_id FROM menus WHERE position = 'admin_sidebar' AND UPPER(title) LIKE '%HỒ SƠ%' AND parent_id IS NULL LIMIT 1;
    END IF;

    SELECT parent_id INTO v_danhmuc_parent_id
    FROM menus
    WHERE position = 'admin_sidebar' AND url = '/admin/master-data/majors' AND parent_id IS NOT NULL
    LIMIT 1;
    IF v_danhmuc_parent_id IS NULL THEN
        SELECT id INTO v_danhmuc_parent_id FROM menus WHERE position = 'admin_sidebar' AND UPPER(title) LIKE '%DANH MỤC%' AND parent_id IS NULL LIMIT 1;
    END IF;

    SELECT parent_id INTO v_hethong_parent_id
    FROM menus
    WHERE position = 'admin_sidebar' AND url = '/admin/roles' AND parent_id IS NOT NULL
    LIMIT 1;
    IF v_hethong_parent_id IS NULL THEN
        SELECT id INTO v_hethong_parent_id FROM menus WHERE position = 'admin_sidebar' AND UPPER(title) LIKE '%HỆ THỐNG%' AND parent_id IS NULL LIMIT 1;
    END IF;

    -- 1. Hồ sơ xét tuyển Liên thông
    IF NOT EXISTS (SELECT 1 FROM menus WHERE position = 'admin_sidebar' AND url = '/admin/lien-thong') THEN
        INSERT INTO menus (parent_id, position, title, url, icon, order_index, is_active, visibility, permission_required)
        VALUES (v_hoso_parent_id, 'admin_sidebar', 'Hồ sơ xét tuyển Liên thông', '/admin/lien-thong', 'fa-layer-group', 11, TRUE, 'admin_only', 'dashboard');
    END IF;

    -- 2. Hồ sơ xét tuyển Thạc sĩ
    IF NOT EXISTS (SELECT 1 FROM menus WHERE position = 'admin_sidebar' AND url = '/admin/thac-si') THEN
        INSERT INTO menus (parent_id, position, title, url, icon, order_index, is_active, visibility, permission_required)
        VALUES (v_hoso_parent_id, 'admin_sidebar', 'Hồ sơ xét tuyển Thạc sĩ', '/admin/thac-si', 'fa-user-graduate', 12, TRUE, 'admin_only', 'dashboard');
    END IF;

    -- 3. Danh mục Chuyên ngành ThS
    IF NOT EXISTS (SELECT 1 FROM menus WHERE position = 'admin_sidebar' AND url = '/admin/master-data/chuyen-nganh-thac-si') THEN
        INSERT INTO menus (parent_id, position, title, url, icon, order_index, is_active, visibility, permission_required)
        VALUES (v_danhmuc_parent_id, 'admin_sidebar', 'Danh mục Chuyên ngành ThS', '/admin/master-data/chuyen-nganh-thac-si', 'fa-graduation-cap', 15, TRUE, 'admin_only', 'master_data');
    END IF;

    -- 4. Quản lý Khóa API
    IF NOT EXISTS (SELECT 1 FROM menus WHERE position = 'admin_sidebar' AND url = '/admin/settings/api-clients') THEN
        INSERT INTO menus (parent_id, position, title, url, icon, order_index, is_active, visibility, permission_required)
        VALUES (v_hethong_parent_id, 'admin_sidebar', 'Quản lý Khóa API', '/admin/settings/api-clients', 'fa-network-wired', 11, TRUE, 'admin_only', 'settings.edit');
    END IF;
END $$;

COMMIT;
