<?php
$title = "Hội đồng xét tuyển Thạc sĩ - Khóa 2026";
include __DIR__ . '/../../layouts/admin/header.php';
?>

<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <!-- Breadcrumb & Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center text-xs text-gray-500 mb-1 space-x-2">
                <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700">Trang chủ</a>
                <span>/</span>
                <a href="<?= url('/admin/thac-si') ?>" class="hover:text-blue-700">Tuyển sinh Thạc sĩ</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Hội đồng xét tuyển & Lọc ảo</span>
            </nav>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-calculator text-indigo-700 mr-2.5"></i> Hội đồng xét tuyển Sau đại học (Thạc sĩ)
            </h1>
            <p class="text-xs text-gray-500 mt-1">Xếp hạng thí sinh theo công thức $ĐXT = ĐH \times 0.6 + NN \times 0.3 + ƯT \times 0.1$, kiểm tra điểm sàn và chỉ tiêu từng chuyên ngành.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= url('/admin/thac-si/export-decision?chuyen_nganh=' . urlencode($selectedCn)) ?>" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-indigo-700 text-white rounded-md text-xs font-semibold hover:bg-indigo-800 transition shadow-sm">
                <i class="fas fa-print mr-1.5"></i> Xuất Quyết định trúng tuyển A4
            </a>
            <a href="<?= url('/admin/thac-si') ?>" class="inline-flex items-center px-3 py-2 bg-white border border-gray-300 text-gray-700 rounded-md text-xs font-semibold hover:bg-gray-50 transition">
                <i class="fas fa-arrow-left mr-1.5"></i> Danh sách hồ sơ
            </a>
        </div>
    </div>

    <!-- Flash message -->
    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="p-4 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2 text-emerald-600"></i>
                <?= htmlspecialchars($_SESSION['flash_message']) ?>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800"><i class="fas fa-times"></i></button>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>

    <!-- Major Selection Filter Bar -->
    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="<?= url('/admin/thac-si/admission-run') ?>" class="flex flex-wrap items-center gap-3">
            <label class="text-xs font-semibold text-gray-700">Chọn chuyên ngành xét tuyển:</label>
            <select name="chuyen_nganh" onchange="this.form.submit()" class="px-3 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium text-gray-900 focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                <?php foreach ($chuyenNganhs as $cn): ?>
                    <option value="<?= htmlspecialchars($cn['ma_chuyen_nganh']) ?>" <?= $cn['ma_chuyen_nganh'] === $selectedCn ? 'selected' : '' ?>>
                        [<?= htmlspecialchars($cn['ma_chuyen_nganh']) ?>] <?= htmlspecialchars($cn['ten_chuyen_nganh']) ?> (Chỉ tiêu: <?= $cn['chi_tieu'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <div class="flex items-center gap-6 text-xs text-gray-600 border-t md:border-t-0 pt-2 md:pt-0">
            <div>
                <span class="text-gray-400">Chỉ tiêu phê duyệt:</span>
                <span class="font-bold text-gray-900 ml-1"><?= $chiTieu ?> học viên</span>
            </div>
            <div>
                <span class="text-gray-400">Điểm sàn xét tuyển:</span>
                <span class="font-bold text-indigo-700 ml-1">&ge; <?= number_format($diemSan, 2) ?></span>
            </div>
            <div>
                <span class="text-gray-400">Chuẩn đầu vào NN:</span>
                <span class="font-bold text-gray-900 ml-1">Bậc 3/6 (B1)</span>
            </div>
        </div>
    </div>

    <!-- Stats Overview Cards -->
    <?php
    $totalApps = count($candidates);
    $qualifiedCount = 0;
    $underThreshold = 0;
    foreach ($candidates as $c) {
        if ($c['diem_xet_tuyen'] >= $diemSan) {
            $qualifiedCount++;
        } else {
            $underThreshold++;
        }
    }
    $withinQuota = min($qualifiedCount, $chiTieu);
    $waitlist = max(0, $qualifiedCount - $chiTieu);
    ?>
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
            <div class="text-xs text-gray-500 font-medium uppercase">Tổng hồ sơ đăng ký</div>
            <div class="text-2xl font-bold text-gray-900 mt-1"><?= $totalApps ?></div>
            <div class="text-[11px] text-gray-400 mt-0.5">Ứng viên đã nộp</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
            <div class="text-xs text-emerald-600 font-medium uppercase">Đạt chuẩn trúng tuyển</div>
            <div class="text-2xl font-bold text-emerald-700 mt-1"><?= $withinQuota ?></div>
            <div class="text-[11px] text-gray-400 mt-0.5">Trong chỉ tiêu (<?= $chiTieu ?>)</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
            <div class="text-xs text-amber-600 font-medium uppercase">Dự khuyết / Vượt chỉ tiêu</div>
            <div class="text-2xl font-bold text-amber-700 mt-1"><?= $waitlist ?></div>
            <div class="text-[11px] text-gray-400 mt-0.5">&ge; điểm sàn nhưng hết chỉ tiêu</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
            <div class="text-xs text-red-600 font-medium uppercase">Dưới điểm sàn</div>
            <div class="text-2xl font-bold text-red-700 mt-1"><?= $underThreshold ?></div>
            <div class="text-[11px] text-gray-400 mt-0.5">&lt; <?= number_format($diemSan, 2) ?> điểm</div>
        </div>
    </div>

    <!-- Candidate Ranking Form & Table -->
    <form method="POST" action="<?= url('/admin/thac-si/admission-run?chuyen_nganh=' . urlencode($selectedCn)) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="confirm_admission" value="1">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list-ol text-gray-400 mr-2"></i> Bảng thứ bậc xét tuyển hồ sơ (Sắp xếp từ cao xuống thấp)
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" onclick="return confirm('Bạn có chắc chắn muốn phê duyệt Trúng tuyển cho các thí sinh đã chọn?');"
                            class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md text-xs font-semibold hover:bg-emerald-700 transition shadow-sm">
                        <i class="fas fa-check-double mr-1.5"></i> Phê duyệt trúng tuyển các hồ sơ đã chọn
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-gray-50 text-gray-600 uppercase border-b border-gray-200 font-semibold tracking-wider">
                        <tr>
                            <th class="py-3 px-3 text-center w-10">
                                <input type="checkbox" id="checkAll" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            </th>
                            <th class="py-3 px-3 text-center w-12">Hạng</th>
                            <th class="py-3 px-4">Thí sinh</th>
                            <th class="py-3 px-3 text-center">Bằng ĐH (x0.6)</th>
                            <th class="py-3 px-3 text-center">Ngoại ngữ (x0.3)</th>
                            <th class="py-3 px-3 text-center">Ưu tiên (x0.1)</th>
                            <th class="py-3 px-3 text-center">Điểm XT</th>
                            <th class="py-3 px-3 text-center">Xếp loại</th>
                            <th class="py-3 px-3 text-center">Trạng thái hiện tại</th>
                            <th class="py-3 px-3 text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-gray-700">
                        <?php if (empty($candidates)): ?>
                            <tr>
                                <td colspan="10" class="py-8 text-center text-gray-400">
                                    Không có hồ sơ nào đăng ký chuyên ngành này.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($candidates as $idx => $c): 
                                $rank = $idx + 1;
                                $isPass = ($c['diem_xet_tuyen'] >= $diemSan);
                                $isWithin = ($isPass && $rank <= $chiTieu);
                                $isAdmitted = ($c['trang_thai'] === 'TrungTuyen');
                            ?>
                                <tr class="hover:bg-gray-50/80 transition <?= $isWithin ? 'bg-emerald-50/20' : '' ?>">
                                    <td class="py-3 px-3 text-center">
                                        <input type="checkbox" name="admitted_ids[]" value="<?= $c['id'] ?>"
                                               <?= ($isAdmitted || ($isWithin && $c['trang_thai'] !== 'KhongTrungTuyen')) ? 'checked' : '' ?>
                                               class="cand-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    </td>
                                    <td class="py-3 px-3 text-center font-bold <?= $rank <= 3 ? 'text-indigo-700' : 'text-gray-500' ?>">
                                        #<?= $rank ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-gray-900"><?= htmlspecialchars($c['ho_va_ten']) ?></div>
                                        <div class="text-[11px] text-gray-500 font-mono">CCCD: <?= htmlspecialchars($c['so_cccd']) ?></div>
                                        <div class="text-[10px] text-gray-400"><?= htmlspecialchars($c['nganh_tot_nghiep'] ?? '') ?> (<?= htmlspecialchars($c['truong_tot_nghiep'] ?? '') ?>)</div>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="font-medium text-gray-900"><?= number_format($c['diem_tb_toan_khoa'] ?? 0, 2) ?></span>
                                        <div class="text-[10px] text-gray-400">x0.6 = <?= number_format(($c['diem_tb_toan_khoa'] ?? 0) * 0.6, 2) ?></div>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="font-medium text-gray-900"><?= number_format($c['diem_nn_quy_doi'] ?? 0, 2) ?></span>
                                        <div class="text-[10px] text-gray-400"><?= htmlspecialchars($c['loai_chung_chi_nn'] ?? ($c['dien_mien_ngoai_ngu'] ? 'Miễn' : 'B1')) ?></div>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="font-medium text-gray-900"><?= number_format($c['diem_uu_tien'] ?? 0, 2) ?></span>
                                    </td>
                                    <td class="py-3 px-3 text-center font-bold text-sm text-indigo-700">
                                        <?= number_format($c['diem_xet_tuyen'] ?? 0, 2) ?>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <?php if ($isWithin): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                                Đạt (Trong chỉ tiêu)
                                            </span>
                                        <?php elseif ($isPass): ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-100 text-amber-800">
                                                Dự khuyết
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-red-100 text-red-800">
                                                Dưới điểm sàn
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($c['can_hoc_bo_sung'])): ?>
                                            <div class="text-[10px] text-amber-600 mt-0.5 font-medium">Học bổ sung KT</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <?php if ($c['trang_thai'] === 'TrungTuyen'): ?>
                                            <span class="font-bold text-emerald-700">Trúng tuyển</span>
                                        <?php elseif ($c['trang_thai'] === 'KhongTrungTuyen'): ?>
                                            <span class="text-red-600">Không trúng tuyển</span>
                                        <?php else: ?>
                                            <span class="text-gray-500"><?= htmlspecialchars($c['trang_thai']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="<?= url('/admin/thac-si/review?id=' . $c['id']) ?>" target="_blank"
                                               class="p-1.5 text-gray-500 hover:text-blue-700 transition" title="Xem hồ sơ">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= url('/admin/thac-si/print-don?id=' . $c['id']) ?>" target="_blank"
                                               class="p-1.5 text-gray-500 hover:text-indigo-700 transition" title="In đơn">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('.cand-checkbox');

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = checkAll.checked);
        });
    }
});
</script>

<?php include __DIR__ . '/../../layouts/admin/footer.php'; ?>
