<?php
// Màn hình in A4: Đơn đăng ký dự tuyển Thạc sĩ
$title = "Đơn đăng ký dự tuyển Thạc sĩ - " . ($user['ho_va_ten'] ?? 'Thí sinh');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm 15mm 15mm 20mm;
            }
            body {
                background: white !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .page-container {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 13pt;
            line-height: 1.35;
            color: #000;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px 0;
        }
        .page-container {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: white;
            padding: 20mm 15mm 20mm 20mm;
            box-sizing: border-box;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .header-table td {
            vertical-align: top;
            text-align: center;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 15pt;
            text-transform: uppercase;
            margin-top: 15px;
            margin-bottom: 4px;
        }
        .subtitle {
            text-align: center;
            font-style: italic;
            font-size: 12pt;
            margin-bottom: 15px;
        }
        .photo-box {
            width: 3cm;
            height: 4cm;
            border: 1px dashed #444;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 10pt;
            float: right;
            margin-left: 15px;
            margin-bottom: 10px;
        }
        .dots {
            border-bottom: 1px dotted #555;
            display: inline-block;
            min-width: 60px;
        }
        .data-val {
            font-weight: bold;
            color: #000;
        }
        .content-line {
            margin-bottom: 6px;
            text-align: justify;
        }
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        .table-custom th, .table-custom td {
            border: 1px solid #333;
            padding: 6px 8px;
            font-size: 12pt;
        }
        .sign-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }
        .sign-table td {
            vertical-align: top;
            text-align: center;
            width: 50%;
        }
        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 9999;
            font-family: sans-serif;
            font-size: 14px;
        }
        .btn-print:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print no-print">
        <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        In Đơn Đăng Ký (Ctrl + P)
    </button>

    <div class="page-container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 45%;">
                    <div style="font-size: 12pt;">UBND TỈNH PHÚ THỌ</div>
                    <div style="font-weight: bold; font-size: 12pt;">TRƯỜNG ĐẠI HỌC HÙNG VƯƠNG</div>
                    <div style="width: 120px; margin: 3px auto; border-bottom: 1px solid #000;"></div>
                </td>
                <td style="width: 55%;">
                    <div style="font-weight: bold; font-size: 12pt;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                    <div style="font-weight: bold; font-size: 12pt;">Độc lập – Tự do – Hạnh phúc</div>
                    <div style="width: 140px; margin: 3px auto; border-bottom: 1px solid #000;"></div>
                </td>
            </tr>
        </table>

        <div class="photo-box">
            Ảnh 3x4<br>(đóng dấu<br>giáp lai)
        </div>

        <div class="title">ĐƠN ĐĂNG KÝ DỰ TUYỂN TRÌNH ĐỘ THẠC SĨ</div>
        <div class="subtitle">Kỳ tuyển sinh năm <?= date('Y') ?></div>

        <div style="clear: left; margin-top: 15px;"></div>

        <!-- 1. Cá nhân -->
        <div class="content-line">
            <strong>1. Họ và tên:</strong> <span class="data-val" style="text-transform: uppercase;"><?= htmlspecialchars($user['ho_va_ten'] ?? '') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Giới tính:</strong> <span class="data-val"><?= htmlspecialchars($user['gioi_tinh'] ?? 'Nam') ?></span>
        </div>

        <div class="content-line">
            <strong>2. Ngày sinh:</strong> <span class="data-val"><?= !empty($user['ngay_sinh']) ? date('d/m/Y', strtotime($user['ngay_sinh'])) : '........................' ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Nơi sinh:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['noi_sinh'] ?? '........................') ?></span>
        </div>

        <div class="content-line">
            <strong>Dân tộc:</strong> <span class="data-val"><?= htmlspecialchars($user['dan_toc'] ?? 'Kinh') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Tôn giáo:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['ton_giao'] ?? 'Không') ?></span>
        </div>

        <div class="content-line">
            <strong>3. Số CCCD:</strong> <span class="data-val" style="font-family: monospace; font-size: 13pt;"><?= htmlspecialchars($user['so_cccd'] ?? '') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Ngày cấp:</strong> <span class="data-val"><?= !empty($hoSo['ngay_cap_cccd']) ? date('d/m/Y', strtotime($hoSo['ngay_cap_cccd'])) : '................' ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Nơi cấp:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['noi_cap_cccd'] ?? 'Cục CS QLHC về TTXH') ?></span>
        </div>

        <div class="content-line">
            <strong>4. Điện thoại:</strong> <span class="data-val"><?= htmlspecialchars($user['dien_thoai'] ?? '') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Email:</strong> <span class="data-val"><?= htmlspecialchars($user['email'] ?? '') ?></span>
        </div>

        <div class="content-line">
            <strong>5. Hộ khẩu thường trú:</strong> <span class="data-val"><?= htmlspecialchars($user['dia_chi_thuong_tru'] ?? '') ?></span>
        </div>

        <div class="content-line">
            <strong>6. Chỗ ở hiện nay:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['cho_o_hien_nay'] ?? $user['dia_chi_thuong_tru'] ?? '') ?></span>
        </div>

        <div class="content-line">
            <strong>Địa chỉ liên hệ:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['dia_chi_lien_he'] ?? $hoSo['cho_o_hien_nay'] ?? $user['dia_chi_thuong_tru'] ?? '') ?></span>
        </div>

        <!-- 2. Cơ quan công tác -->
        <div class="content-line">
            <strong>7. Đối tượng dự thi:</strong>
            <?php if (($hoSo['doi_tuong_du_thi'] ?? '') === 'cu_di_hoc'): ?>
                [X] Cán bộ, công chức, viên chức được cơ quan cử đi học &nbsp;&nbsp;&nbsp;&nbsp; [ &nbsp; ] Thí sinh tự do
            <?php else: ?>
                [ &nbsp; ] Cán bộ, công chức, viên chức được cơ quan cử đi học &nbsp;&nbsp;&nbsp;&nbsp; [X] Thí sinh tự do
            <?php endif; ?>
        </div>

        <div class="content-line">
            <strong>8. Cơ quan công tác:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['co_quan_cong_tac'] ?? 'Không có') ?></span>
            <?php if (!empty($hoSo['phong_ban'])): ?>
                &nbsp;&nbsp;&nbsp;&nbsp;<strong>Phòng/ban:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['phong_ban']) ?></span>
            <?php endif; ?>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Chức vụ:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['chuc_vu'] ?? 'Không có') ?></span>
        </div>

        <div class="content-line">
            <strong>9. Thâm niên công tác:</strong> <span class="data-val"><?= intval($hoSo['tham_nien_nam'] ?? 0) ?></span> năm
            <?php if (!empty($hoSo['thoi_gian_bat_dau_cong_tac'])): ?>
                (Bắt đầu từ: <span class="data-val"><?= htmlspecialchars($hoSo['thoi_gian_bat_dau_cong_tac']) ?></span>)
            <?php endif; ?>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Điện thoại cơ quan:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['dien_thoai_co_quan'] ?? 'Không') ?></span>
        </div>

        <!-- 3. Văn bằng ĐH -->
        <div class="content-line">
            <strong>10. Văn bằng đại học:</strong>
            <div style="padding-left: 20px; margin-top: 4px;">
                - Trường tốt nghiệp: <span class="data-val"><?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?></span><br>
                - Ngành tốt nghiệp: <span class="data-val"><?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?></span>
                &nbsp;&nbsp;&nbsp;&nbsp;- Hệ đào tạo: <span class="data-val"><?= htmlspecialchars($hoSo['he_dao_tao_dh'] ?? 'Chính quy') ?></span><br>
                - Năm tốt nghiệp: <span class="data-val"><?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? '') ?></span>
                &nbsp;&nbsp;&nbsp;&nbsp;- Xếp loại: <span class="data-val"><?= htmlspecialchars($hoSo['loai_tot_nghiep'] ?? '') ?></span>
                &nbsp;&nbsp;&nbsp;&nbsp;- Điểm TB: <span class="data-val"><?= number_format($hoSo['diem_tb_toan_khoa'] ?? 0, 2) ?>/10</span>
                <?php if (!empty($hoSo['diem_tb_thang_4'])): ?>
                    (Thang 4: <span class="data-val"><?= number_format($hoSo['diem_tb_thang_4'], 2) ?>/4</span>)
                <?php endif; ?>
            </div>
        </div>

        <!-- 4. Ngoại ngữ -->
        <div class="content-line">
            <strong>11. Trình độ Ngoại ngữ:</strong>
            <?php if (!empty($hoSo['dien_mien_ngoai_ngu'])): ?>
                <span class="data-val">Thuộc diện miễn kiểm tra ngoại ngữ<?= !empty($hoSo['ly_do_mien_ngoai_ngu']) ? ' (' . htmlspecialchars($hoSo['ly_do_mien_ngoai_ngu']) . ')' : '' ?>.</span>
            <?php elseif (!empty($hoSo['loai_chung_chi_nn'])): ?>
                Chứng chỉ: <span class="data-val"><?= htmlspecialchars($hoSo['loai_chung_chi_nn']) ?></span>
                &nbsp;&nbsp;Điểm/Bậc: <span class="data-val"><?= htmlspecialchars($hoSo['diem_chung_chi_nn'] ?? '') ?></span>
                &nbsp;&nbsp;Điểm quy đổi: <span class="data-val"><?= number_format($hoSo['diem_nn_quy_doi'] ?? 0, 2) ?></span>/10
            <?php elseif (!empty($hoSo['dang_ky_thi_b1'])): ?>
                <span class="data-val">Đăng ký dự thi ĐGNL Tiếng Anh bậc B1 tại Trường Đại học Hùng Vương</span>
            <?php else: ?>
                <span class="data-val">Chưa có chứng chỉ quốc tế / Dự kiến kiểm tra chuẩn đầu vào B1</span>
            <?php endif; ?>
        </div>

        <!-- 5. Bổ sung kiến thức -->
        <div class="content-line">
            <strong>12. Đăng ký học bổ sung kiến thức:</strong>
            <?= !empty($hoSo['can_hoc_bo_sung']) ? '<strong>Có đăng ký</strong>' : 'Không thuộc diện phải học bổ sung' ?>
            <?php if (!empty($hoSo['mon_hoc_bo_sung'])): ?>
                <br><em>(Danh mục học phần: <?= htmlspecialchars($hoSo['mon_hoc_bo_sung']) ?>)</em>
            <?php endif; ?>
        </div>

        <!-- 6. Đối tượng ưu tiên -->
        <div class="content-line">
            <strong>13. Đối tượng ưu tiên:</strong>
            <?php
            $ut = [];
            if (!empty($hoSo['uu_tien_kv1_2nam'])) $ut[] = 'Công tác liên tục từ 2 năm tại KV1';
            if (!empty($hoSo['uu_tien_thuong_binh'])) $ut[] = 'Thương binh/Người hưởng chính sách như TB';
            if (!empty($hoSo['uu_tien_con_liet_si'])) $ut[] = 'Con liệt sĩ';
            if (!empty($hoSo['uu_tien_anh_hung'])) $ut[] = 'Anh hùng LLVT/Anh hùng Lao động';
            if (!empty($hoSo['uu_tien_dan_toc_kv1'])) $ut[] = 'Người DTTS có hộ khẩu thường trú tại KV1';
            if (!empty($hoSo['uu_tien_chat_doc_da_cam'])) $ut[] = 'Người hoạt động kháng chiến bị nhiễm chất độc hóa học';
            echo !empty($ut) ? '<span class="data-val">' . implode('; ', $ut) . ' (+ ' . number_format($hoSo['diem_uu_tien'] ?? 0, 2) . ' điểm)</span>' : 'Không';
            ?>
        </div>

        <!-- 7. Ngành đăng ký -->
        <div class="content-line">
            <strong>14. Chuyên ngành đăng ký dự tuyển:</strong>
            <span class="data-val" style="font-size: 13.5pt; color: #1e3a8a;">
                <?= htmlspecialchars($hoSo['ten_chuyen_nganh'] ?? $hoSo['chuyen_nganh_dang_ky'] ?? 'Chưa đăng ký') ?>
            </span>
            <div style="padding-left: 20px; margin-top: 2px;">
                - Mã chuyên ngành: <strong><?= htmlspecialchars($hoSo['chuyen_nganh_dang_ky'] ?? '') ?></strong><br>
                - Chương trình đào tạo: <strong><?= ($hoSo['chuong_trinh_dao_tao'] ?? '') === 'nghien_cuu' ? 'Định hướng nghiên cứu' : 'Định hướng ứng dụng' ?></strong><br>
                - Hình thức đào tạo: <strong><?= ($hoSo['he_dao_tao_dang_ky'] ?? '') === 'vlvh' ? 'Vừa làm vừa học (Học buổi tối/cuối tuần)' : 'Chính quy' ?></strong><br>
                - Điểm xét tuyển hồ sơ dự kiến: <strong style="font-size: 14pt;"><?= number_format($hoSo['diem_xet_tuyen'] ?? 0, 2) ?></strong> điểm
            </div>
        </div>

        <div class="content-line" style="margin-top: 15px; font-style: italic;">
            Tôi xin cam đoan những lời khai trong đơn này là hoàn toàn đúng sự thật. Nếu sai tôi xin chịu xử lý theo Quy chế tuyển sinh và đào tạo trình độ thạc sĩ hiện hành của Bộ Giáo dục và Đào tạo.
        </div>

        <!-- Ký tên -->
        <table class="sign-table">
            <tr>
                <td>
                    <?php if (($hoSo['doi_tuong_du_thi'] ?? '') === 'cu_di_hoc'): ?>
                        <strong>XÁC NHẬN CỦA THỦ TRƯỞNG CƠ QUAN</strong><br>
                        <em>(Ký, ghi rõ họ tên và đóng dấu)</em>
                        <div style="height: 70px;"></div>
                    <?php else: ?>
                        &nbsp;
                    <?php endif; ?>
                </td>
                <td>
                    <em>......., ngày ..... tháng ..... năm 20....</em><br>
                    <strong>NGƯỜI LÀM ĐƠN</strong><br>
                    <em>(Ký và ghi rõ họ tên)</em>
                    <div style="height: 60px;"></div>
                    <div class="data-val"><?= htmlspecialchars($user['ho_va_ten'] ?? '') ?></div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
