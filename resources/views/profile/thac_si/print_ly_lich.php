<?php
// Màn hình in A4: Sơ yếu lý lịch ứng viên Thạc sĩ
$title = "Sơ yếu lý lịch Thạc sĩ - " . ($user['ho_va_ten'] ?? 'Thí sinh');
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
            .page-break {
                page-break-before: always;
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
            margin-top: 10px;
            margin-bottom: 2px;
        }
        .subtitle {
            text-align: center;
            font-style: italic;
            font-size: 12pt;
            margin-bottom: 15px;
        }
        .photo-box {
            width: 4cm;
            height: 6cm;
            border: 1px dashed #444;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 11pt;
            float: right;
            margin-left: 15px;
            margin-bottom: 10px;
        }
        .data-val {
            font-weight: bold;
            color: #000;
        }
        .section-heading {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 13pt;
            margin-top: 14px;
            margin-bottom: 6px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 2px;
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
        .table-custom th {
            background-color: #f8fafc;
            text-align: center;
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
            background: #4338ca;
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
            background: #3730a3;
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print no-print">
        <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        In Sơ Yếu Lý Lịch (Ctrl + P)
    </button>

    <div class="page-container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 100%;">
                    <div style="font-weight: bold; font-size: 13pt;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                    <div style="font-weight: bold; font-size: 13pt;">Độc lập – Tự do – Hạnh phúc</div>
                    <div style="width: 160px; margin: 4px auto; border-bottom: 1px solid #000;"></div>
                </td>
            </tr>
        </table>

        <div class="photo-box">
            Ảnh 4x6<br>(đóng dấu<br>giáp lai)
        </div>

        <div class="title">SƠ YẾU LÝ LỊCH</div>
        <div class="subtitle">(Dành cho thí sinh đăng ký dự tuyển trình độ thạc sĩ)</div>

        <div style="clear: left; margin-top: 10px;"></div>

        <div class="content-line">
            <strong>Họ và tên:</strong> <span class="data-val" style="text-transform: uppercase; font-size: 13.5pt;"><?= htmlspecialchars($user['ho_va_ten'] ?? '') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Giới tính:</strong> <span class="data-val"><?= htmlspecialchars($user['gioi_tinh'] ?? 'Nam') ?></span>
        </div>

        <div class="content-line">
            <strong>Tên thường gọi khác:</strong> ...................................................................................................................
        </div>

        <div class="content-line">
            <strong>Sinh ngày:</strong> <span class="data-val"><?= !empty($user['ngay_sinh']) ? date('d/m/Y', strtotime($user['ngay_sinh'])) : '...../...../..........' ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Tại:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['noi_sinh'] ?? '...................................................') ?></span>
        </div>

        <div class="content-line">
            <strong>Nguyên quán:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['nguyen_quan'] ?? '.........................................................................') ?></span>
        </div>

        <div class="content-line">
            <strong>Hộ khẩu thường trú:</strong> <span class="data-val"><?= htmlspecialchars($user['dia_chi_thuong_tru'] ?? '') ?></span>
        </div>

        <div class="content-line">
            <strong>Chỗ ở hiện nay:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['cho_o_hien_nay'] ?? $user['dia_chi_thuong_tru'] ?? '') ?></span>
        </div>

        <div class="content-line">
            <strong>Dân tộc:</strong> <span class="data-val"><?= htmlspecialchars($user['dan_toc'] ?? 'Kinh') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Tôn giáo:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['ton_giao'] ?? 'Không') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Thành phần gia đình:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['thanh_phan_gia_dinh'] ?? 'Công chức/Viên chức') ?></span>
        </div>

        <div class="content-line">
            <strong>Trình độ văn hóa:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['trinh_do_van_hoa'] ?? '12/12') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Ngoại ngữ:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['loai_chung_chi_nn'] ?? 'Tiếng Anh B1') ?></span>
        </div>

        <div class="content-line">
            <strong>Kết nạp Đảng CSVN ngày:</strong> <span class="data-val"><?= !empty($hoSo['ngay_vao_dang']) ? date('d/m/Y', strtotime($hoSo['ngay_vao_dang'])) : 'Chưa' ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Tình trạng sức khỏe:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['tinh_trang_suc_khoe'] ?? 'Tốt') ?></span>
        </div>

        <div class="content-line">
            <strong>Nghề nghiệp:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['nghe_nghiep'] ?? $hoSo['chuc_vu'] ?? 'Tự do') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Chức vụ:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['chuc_vu'] ?? 'Không') ?></span>
        </div>

        <div class="content-line">
            <strong>Cơ quan công tác:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['co_quan_cong_tac'] ?? 'Tự do') ?></span>
        </div>

        <div class="content-line">
            <strong>Điện thoại cơ quan:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['dien_thoai_co_quan'] ?? 'Không') ?></span>
            &nbsp;&nbsp;&nbsp;&nbsp;<strong>Di động:</strong> <span class="data-val"><?= htmlspecialchars($user['dien_thoai'] ?? '') ?></span>
        </div>

        <!-- HOÀN CẢNH GIA ĐÌNH -->
        <div class="section-heading">I. HOÀN CẢNH GIA ĐÌNH</div>

        <div class="content-line">
            <strong>1. Họ và tên bố:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['ho_ten_bo'] ?? '......................................................') ?></span>
            &nbsp;&nbsp;<strong>Năm sinh:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['nam_sinh_bo'] ?? '.........') ?></span><br>
            - Nghề nghiệp: <span class="data-val"><?= htmlspecialchars($hoSo['nghe_nghiep_bo'] ?? '...........................') ?></span><br>
            - Chỗ ở hiện nay: <span class="data-val"><?= htmlspecialchars($hoSo['cho_o_bo'] ?? '...........................................................................') ?></span>
        </div>

        <div class="content-line" style="margin-top: 6px;">
            <strong>2. Họ và tên mẹ:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['ho_ten_me'] ?? '......................................................') ?></span>
            &nbsp;&nbsp;<strong>Năm sinh:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['nam_sinh_me'] ?? '.........') ?></span><br>
            - Nghề nghiệp: <span class="data-val"><?= htmlspecialchars($hoSo['nghe_nghiep_me'] ?? '...........................') ?></span><br>
            - Chỗ ở hiện nay: <span class="data-val"><?= htmlspecialchars($hoSo['cho_o_me'] ?? '...........................................................................') ?></span>
        </div>

        <div class="content-line" style="margin-top: 6px;">
            <strong>3. Họ và tên vợ (chồng):</strong> <span class="data-val"><?= htmlspecialchars($hoSo['ho_ten_vo_chong'] ?? '......................................................') ?></span>
            &nbsp;&nbsp;<strong>Năm sinh:</strong> <span class="data-val"><?= htmlspecialchars($hoSo['nam_sinh_vo_chong'] ?? '.........') ?></span><br>
            - Nghề nghiệp: <span class="data-val"><?= htmlspecialchars($hoSo['nghe_nghiep_vo_chong'] ?? '...........................') ?></span><br>
            - Chỗ ở hiện nay: <span class="data-val"><?= htmlspecialchars($hoSo['cho_o_vo_chong'] ?? '...........................................................................') ?></span>
        </div>

        <!-- QUÁ TRÌNH HỌC TẬP VÀ CÔNG TÁC -->
        <div class="section-heading">II. QUÁ TRÌNH HỌC TẬP VÀ CÔNG TÁC</div>

        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width: 25%;">Từ tháng/năm<br>đến tháng/năm</th>
                    <th style="width: 35%;">Làm công tác gì?</th>
                    <th style="width: 40%;">Ở đâu? Giữ chức vụ gì?</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center;"><?= intval($hoSo['nam_tot_nghiep'] ?? 2022) - 4 ?> - <?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? '2022') ?></td>
                    <td>Sinh viên đại học hệ <?= htmlspecialchars($hoSo['he_dao_tao_dh'] ?? 'Chính quy') ?>, ngành <?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?></td>
                    <td><?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?></td>
                </tr>
                <tr>
                    <td style="text-align: center;"><?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? '2022') ?> - nay</td>
                    <td>Công tác chuyên môn (Thâm niên: <?= intval($hoSo['tham_nien_nam'] ?? 0) ?> năm)</td>
                    <td><?= htmlspecialchars($hoSo['co_quan_cong_tac'] ?? 'Tự do') ?> - <?= htmlspecialchars($hoSo['chuc_vu'] ?? '') ?></td>
                </tr>
            </tbody>
        </table>

        <!-- KHEN THƯỞNG VÀ KỶ LUẬT -->
        <div class="section-heading">III. KHEN THƯỞNG VÀ KỶ LUẬT</div>
        <div class="content-line">
            - Khen thưởng: .........................................................................................................................<br>
            - Kỷ luật: .................................................................................................................................
        </div>

        <!-- LỜI CAM ĐOAN -->
        <div class="section-heading">IV. LỜI CAM ĐOAN</div>
        <div class="content-line" style="font-style: italic;">
            Tôi xin cam đoan những lời khai trên là đúng sự thật, nếu có gì sai trái tôi xin chịu hoàn toàn trách nhiệm trước pháp luật và Hội đồng tuyển sinh Trường Đại học Hùng Vương.
        </div>

        <!-- Ký tên & Xác nhận -->
        <table class="sign-table">
            <tr>
                <td>
                    <strong>XÁC NHẬN CỦA CƠ QUAN</strong><br>
                    <em>(hoặc chính quyền địa phương)</em><br>
                    <em>(Ký, đóng dấu và ghi rõ họ tên)</em>
                    <div style="height: 70px;"></div>
                </td>
                <td>
                    <em>......., ngày ..... tháng ..... năm 20....</em><br>
                    <strong>NGƯỜI KHAI</strong><br>
                    <em>(Ký và ghi rõ họ tên)</em>
                    <div style="height: 60px;"></div>
                    <div class="data-val"><?= htmlspecialchars($user['ho_va_ten'] ?? '') ?></div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
