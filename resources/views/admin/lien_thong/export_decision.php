<?php
$title = "Danh sách thí sinh trúng tuyển Đại học Liên thông - Trường Đại học Hùng Vương";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm 10mm 12mm 15mm;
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
            font-size: 11pt;
            line-height: 1.3;
            color: #000;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px 0;
        }
        .page-container {
            width: 297mm;
            min-height: 210mm;
            margin: 0 auto;
            background: white;
            padding: 15mm 15mm;
            box-sizing: border-box;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .header-table td {
            vertical-align: top;
            text-align: center;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            text-transform: uppercase;
            margin-top: 5px;
            margin-bottom: 2px;
        }
        .subtitle {
            text-align: center;
            font-style: italic;
            font-size: 11pt;
            margin-bottom: 15px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 5px 6px;
            font-size: 10.5pt;
        }
        .table-data th {
            background-color: #f3f4f6;
            text-align: center;
            font-weight: bold;
        }
        .sign-table {
            width: 100%;
            margin-top: 20px;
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
            background: #047857;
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
            font-size: 13px;
        }
        .btn-print:hover {
            background: #065f46;
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print no-print">
        <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        In Danh Sách (Ctrl + P)
    </button>

    <div class="page-container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 45%;">
                    <div style="font-size: 11pt;">UBND TỈNH PHÚ THỌ</div>
                    <div style="font-weight: bold; font-size: 11pt;">TRƯỜNG ĐẠI HỌC HÙNG VƯƠNG</div>
                    <div style="width: 130px; margin: 3px auto; border-bottom: 1px solid #000;"></div>
                </td>
                <td style="width: 55%;">
                    <div style="font-weight: bold; font-size: 11pt;">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                    <div style="font-weight: bold; font-size: 11pt;">Độc lập – Tự do – Hạnh phúc</div>
                    <div style="width: 150px; margin: 3px auto; border-bottom: 1px solid #000;"></div>
                </td>
            </tr>
        </table>

        <div class="title">DANH SÁCH THÍ SINH TRÚNG TUYỂN ĐẠI HỌC LIÊN THÔNG VỪA LÀM VỪA HỌC</div>
        <div class="subtitle">(Kèm theo Quyết định số: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/QĐ-ĐHHV ngày &nbsp;&nbsp;&nbsp;&nbsp; tháng &nbsp;&nbsp;&nbsp;&nbsp; năm 2026 của Hiệu trưởng Trường Đại học Hùng Vương)</div>

        <table class="table-data">
            <thead>
                <tr>
                    <th style="width: 35px;">STT</th>
                    <th style="width: 100px;">Số CCCD</th>
                    <th style="width: 170px;">Họ và tên</th>
                    <th style="width: 80px;">Ngày sinh</th>
                    <th style="width: 45px;">Phái</th>
                    <th style="width: 55px;">Dân tộc</th>
                    <th>Nơi cư trú / Quê quán</th>
                    <th style="width: 150px;">Ngành trúng tuyển</th>
                    <th style="width: 70px;">Bằng đã có</th>
                    <th style="width: 65px;">Điểm TBCHT</th>
                    <th style="width: 55px;">Điểm ƯT</th>
                    <th style="width: 65px;">Tổng ĐXT</th>
                    <th style="width: 110px;">Địa điểm học</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($admitted)): ?>
                    <tr>
                        <td colspan="13" style="text-align: center; padding: 20px; font-style: italic;">
                            Chưa có thí sinh nào được phê duyệt trạng thái Trúng tuyển.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($admitted as $i => $row): ?>
                        <tr>
                            <td style="text-align: center;"><?= $i + 1 ?></td>
                            <td style="text-align: center; font-family: monospace;"><?= htmlspecialchars($row['so_cccd']) ?></td>
                            <td style="font-weight: bold;"><?= htmlspecialchars($row['ho_va_ten']) ?></td>
                            <td style="text-align: center;"><?= !empty($row['ngay_sinh']) ? date('d/m/Y', strtotime($row['ngay_sinh'])) : '' ?></td>
                            <td style="text-align: center;"><?= htmlspecialchars($row['gioi_tinh'] ?? 'Nam') ?></td>
                            <td style="text-align: center;"><?= htmlspecialchars($row['dan_toc'] ?? 'Kinh') ?></td>
                            <td><?= htmlspecialchars($row['dia_chi_thuong_tru'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['ten_nganh'] ?? $row['ma_nganh_dang_ky']) ?></td>
                            <td style="text-align: center; font-size: 10pt;"><?= ($row['bac_tot_nghiep'] === 'trung_cap' ? 'TC' : 'CĐ') ?></td>
                            <td style="text-align: center;"><?= number_format($row['diem_tbcht'] ?? 0, 2) ?></td>
                            <td style="text-align: center;"><?= number_format($row['diem_uu_tien'] ?? 0, 2) ?></td>
                            <td style="text-align: center; font-weight: bold; color: #047857;"><?= number_format($row['diem_xet_tuyen'] ?? 0, 2) ?></td>
                            <td style="font-size: 9.5pt;">
                                <?= htmlspecialchars($row['dia_diem_lien_ket'] ?? 'Tại trường HVU') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 10px; font-size: 10.5pt; font-style: italic;">
            (Danh sách gồm có: <strong><?= count($admitted) ?></strong> thí sinh trúng tuyển).
        </div>

        <!-- Chữ ký -->
        <table class="sign-table">
            <tr>
                <td style="width: 50%;">
                    <strong>HỘI ĐỒNG TUYỂN SINH</strong><br>
                    <strong>TRƯỞNG PHÒNG ĐÀO TẠO</strong><br>
                    <em>(Ký và ghi rõ họ tên)</em>
                    <div style="height: 60px;"></div>
                </td>
                <td style="width: 50%;">
                    <em>Phú Thọ, ngày ..... tháng ..... năm 2026</em><br>
                    <strong>HIỆU TRƯỞNG</strong><br>
                    <strong>CHỦ TỊCH HỘI ĐỒNG TUYỂN SINH</strong><br>
                    <em>(Ký, đóng dấu và ghi rõ họ tên)</em>
                    <div style="height: 60px;"></div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
