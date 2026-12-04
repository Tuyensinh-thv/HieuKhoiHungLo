<?php
$title = "Danh sách học Bổ sung kiến thức Thạc sĩ - Trường ĐH Hùng Vương";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        @media print {
            @page { size: A4 landscape; margin: 12mm; }
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
            .sheet { box-shadow: none !important; margin: 0 !important; width: 100% !important; padding: 0 !important; }
        }
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; background: #f3f4f6; margin: 0; padding: 20px; }
        .sheet { width: 297mm; min-height: 210mm; margin: 0 auto; background: #fff; padding: 15mm; box-sizing: border-box; box-shadow: 0 4px 10px rgba(0,0,0,0.08); }
        .toolbar { max-width: 297mm; margin: 0 auto 12px; display: flex; justify-content: space-between; align-items: center; }
        .btn { padding: 8px 16px; border-radius: 6px; font-family: Arial, sans-serif; font-size: 13px; font-weight: bold; text-decoration: none; cursor: pointer; border: none; }
        .btn-print { background: #1d4ed8; color: #fff; }
        .btn-back { background: #e5e7eb; color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #000; padding: 5px 6px; font-size: 11pt; }
        th { background: #f8fafc; text-align: center; font-weight: bold; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="<?= url('/admin/thac-si') ?>" class="btn btn-back">← Quay lại danh sách</a>
        <button onclick="window.print()" class="btn btn-print">In danh sách (Ctrl + P)</button>
    </div>

    <div class="sheet">
        <div style="font-weight: bold; font-size: 12pt;">ỦY BAN NHÂN DÂN TỈNH PHÚ THỌ</div>
        <div style="font-weight: bold; font-size: 12pt; text-decoration: underline;">TRƯỜNG ĐH HÙNG VƯƠNG</div>

        <div style="text-align: center; margin-top: 14px;">
            <div style="font-weight: bold; font-size: 13pt; text-transform: uppercase;">
                DANH SÁCH THÍ SINH HỌC BỔ SUNG KIẾN THỨC TRƯỚC KHI DỰ TUYỂN ĐÀO TẠO TRÌNH ĐỘ THẠC SĨ NĂM <?= date('Y') ?>
            </div>
            <div style="font-weight: bold; font-size: 12pt; margin-top: 4px;">
                CHUYÊN NGÀNH: <?= htmlspecialchars($tenChuyenNganh) ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 38px;">STT</th>
                    <th>Họ và tên</th>
                    <th style="width: 55px;">Giới tính</th>
                    <th style="width: 85px;">Ngày sinh</th>
                    <th>Tốt nghiệp ngành</th>
                    <th style="width: 65px;">Loại</th>
                    <th style="width: 55px;">Năm TN</th>
                    <th style="width: 60px;">Hệ ĐT</th>
                    <th style="width: 60px;">Ngành gần</th>
                    <th style="width: 60px;">Ngành khác</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($list)): ?>
                    <tr>
                        <td colspan="11" class="center" style="padding: 20px; font-style: italic;">
                            Chưa có thí sinh nào thuộc diện học Bổ sung kiến thức.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($list as $i => $row): ?>
                        <?php
                        $he = $row['he_dao_tao_dh'] ?? 'CQ';
                        $heShort = mb_stripos($he, 'chính quy') !== false ? 'CQ' : (mb_stripos($he, 'vừa làm') !== false ? 'VLVH' : $he);
                        $loaiNganh = $row['loai_nganh_tot_nghiep'] ?? 'nganh_dung';
                        $soTc = intval($row['so_tin_chi_bo_sung'] ?? 0);
                        $ghiChu = $soTc > 0 ? "Học BSKT {$soTc} TC" : (!empty($row['mon_hoc_bo_sung']) ? $row['mon_hoc_bo_sung'] : 'Học BSKT');
                        ?>
                        <tr>
                            <td class="center"><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['ho_va_ten'] ?? '') ?></td>
                            <td class="center"><?= htmlspecialchars($row['gioi_tinh'] ?? '') ?></td>
                            <td class="center"><?= !empty($row['ngay_sinh']) ? date('d/m/Y', strtotime($row['ngay_sinh'])) : '' ?></td>
                            <td><?= htmlspecialchars($row['nganh_tot_nghiep'] ?? '') ?></td>
                            <td class="center"><?= htmlspecialchars($row['loai_tot_nghiep'] ?? '') ?></td>
                            <td class="center"><?= htmlspecialchars($row['nam_tot_nghiep'] ?? '') ?></td>
                            <td class="center"><?= htmlspecialchars($heShort) ?></td>
                            <td class="center"><?= $loaiNganh === 'nganh_gan' ? 'x' : '' ?></td>
                            <td class="center"><?= $loaiNganh === 'nganh_khac' ? 'x' : '' ?></td>
                            <td><?= htmlspecialchars($ghiChu) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="display: flex; justify-content: space-between; margin-top: 10px; font-style: italic;">
            <span>Ấn định danh sách có <?= count($list) ?> thí sinh</span>
            <span>Ngày ..... tháng ..... năm <?= date('Y') ?></span>
        </div>

        <table style="border: none; margin-top: 12px;">
            <tr>
                <td style="border: none; text-align: center; font-weight: bold; width: 25%;">TP Đào tạo</td>
                <td style="border: none; text-align: center; font-weight: bold; width: 25%;">Trưởng khoa</td>
                <td style="border: none; text-align: center; font-weight: bold; width: 25%;">Trưởng bộ môn</td>
                <td style="border: none; text-align: center; font-weight: bold; width: 25%;">Người lập</td>
            </tr>
        </table>
    </div>
</body>
</html>
