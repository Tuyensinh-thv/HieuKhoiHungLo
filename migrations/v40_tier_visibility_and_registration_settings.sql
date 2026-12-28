-- Migration: v40_tier_visibility_and_registration_settings.sql
-- Description: Seed dynamic visibility and registration toggles per admission tier

INSERT INTO public.settings (key, value, description, updated_at)
VALUES
    ('show_tier_dai_hoc', '1', 'Hiển thị hệ Đại học Chính quy trên cổng tuyển sinh (1=Hiện, 0=Ẩn)', NOW()),
    ('allow_register_dai_hoc', '1', 'Cho phép thí sinh đăng ký hệ Đại học Chính quy (1=Mở, 0=Đóng)', NOW()),
    ('show_tier_lien_thong', '1', 'Hiển thị hệ Đại học Liên thông VLVH trên cổng tuyển sinh (1=Hiện, 0=Ẩn)', NOW()),
    ('allow_register_lien_thong', '1', 'Cho phép thí sinh đăng ký hệ Đại học Liên thông VLVH (1=Mở, 0=Đóng)', NOW()),
    ('show_tier_thac_si', '1', 'Hiển thị hệ Thạc sĩ trên cổng tuyển sinh (1=Hiện, 0=Ẩn)', NOW()),
    ('allow_register_thac_si', '1', 'Cho phép thí sinh đăng ký hệ Thạc sĩ (1=Mở, 0=Đóng)', NOW())
ON CONFLICT (key) DO NOTHING;
