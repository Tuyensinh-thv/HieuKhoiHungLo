<?php
$title = "Quản lý Hồ sơ Tuyển sinh Thạc sĩ - Quản trị Tuyển sinh HVU";
include __DIR__ . '/../layouts/admin.php';
?>

<div class="space-y-6">
    <!-- Breadcrumb & Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center text-xs text-gray-500 mb-1 space-x-2">
                <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700">Trang chủ</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Tuyển sinh Sau đại học</span>
            </nav>
            <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center">
                <i class="fas fa-user-graduate text-indigo-600 mr-2.5"></i> Hồ sơ xét tuyển trình độ Thạc sĩ
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <?php
            $qs = http_build_query(array_filter([
                'chuyen_nganh' => $filters['chuyen_nganh'] ?? '',
                'dot_id' => $filters['dot_id'] ?? '',
                'status' => $filters['status'] ?? '',
            ]));
            $qsSuffix = $qs ? '?' . $qs : '';
            ?>
            <a href="<?= url('/admin/thac-si/b1-exam' . $qsSuffix) ?>" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white rounded-md text-xs font-semibold hover:bg-blue-700 transition shadow-sm">
                <i class="fas fa-language mr-1.5"></i> Thi ĐGNL B1
            </a>
            <a href="<?= url('/admin/thac-si/export-bskt' . $qsSuffix) ?>" target="_blank" class="inline-flex items-center px-3 py-2 bg-amber-600 text-white rounded-md text-xs font-semibold hover:bg-amber-700 transition shadow-sm">
                <i class="fas fa-book-open mr-1.5"></i> DS học BSKT
            </a>
            <a href="<?= url('/admin/thac-si/export-summary' . $qsSuffix) ?>" class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white rounded-md text-xs font-semibold hover:bg-emerald-700 transition shadow-sm">
                <i class="fas fa-file-excel mr-1.5"></i> Xuất Tổng hợp (12 mục)
            </a>
            <a href="<?= url('/admin/thac-si/admission-run') ?>" class="inline-flex items-center px-3.5 py-2 bg-indigo-700 text-white rounded-md text-xs font-semibold hover:bg-indigo-800 transition shadow-sm">
                <i class="fas fa-calculator mr-1.5"></i> Hội đồng xét tuyển & Lọc ảo
            </a>
            <span class="text-xs text-gray-500 ml-2">Tổng số hồ sơ: <strong class="text-gray-900 font-semibold"><?= number_format($total) ?></strong></span>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
        <form method="GET" action="<?= url('/admin/thac-si') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-gray-600 mb-1 font-medium">Đợt tuyển sinh</label>
                <select name="dot_id" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                    <option value="">-- Tất cả các đợt --</option>
                    <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= ($filters['dot_id'] ?? '') == $s['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['ten_dot']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-gray-600 mb-1 font-medium">Chuyên ngành Thạc sĩ</label>
                <select name="chuyen_nganh" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                    <option value="">-- Tất cả chuyên ngành --</option>
                    <?php foreach ($chuyenNganhs as $cn): ?>
                        <option value="<?= htmlspecialchars($cn['ma_chuyen_nganh']) ?>" <?= ($filters['chuyen_nganh'] ?? '') === $cn['ma_chuyen_nganh'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cn['ten_chuyen_nganh']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-gray-600 mb-1 font-medium">Trạng thái duyệt</label>
                <select name="status" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="ChoDuyet" <?= ($filters['status'] ?? '') === 'ChoDuyet' ? 'selected' : '' ?>>Chờ duyệt</option>
                    <option value="DaDuyet" <?= ($filters['status'] ?? '') === 'DaDuyet' ? 'selected' : '' ?>>Đã duyệt</option>
                    <option value="TuChoi" <?= ($filters['status'] ?? '') === 'TuChoi' ? 'selected' : '' ?>>Từ chối</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-600 mb-1 font-medium">Từ khóa tìm kiếm</label>
                <div class="flex gap-2">
                    <input type="text" name="keyword" placeholder="Họ tên, CCCD, SĐT..." value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>"
                           class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                    <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded text-xs font-medium hover:bg-indigo-700 shrink-0">
                        <i class="fas fa-search mr-1"></i> Lọc
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-gray-50 border-b border-gray-200 text-[11px] uppercase font-semibold text-gray-700">
                    <tr>
                        <th class="py-3 px-3">TT</th>
                        <th class="py-3 px-3">Họ và tên thí sinh</th>
                        <th class="py-3 px-3">Số CCCD</th>
                        <th class="py-3 px-3">Đơn vị công tác</th>
                        <th class="py-3 px-3">Chuyên ngành Thạc sĩ</th>
                        <th class="py-3 px-3 text-right">Điểm ĐH (x0.6)</th>
                        <th class="py-3 px-3 text-right">Điểm NN (x0.3)</th>
                        <th class="py-3 px-3 text-right">Điểm XT</th>
                        <th class="py-3 px-3 text-center">Bổ sung KT</th>
                        <th class="py-3 px-3 text-center">Trạng thái</th>
                        <th class="py-3 px-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($candidates)): ?>
                        <tr>
                            <td colspan="11" class="py-8 text-center text-gray-400">Chưa có hồ sơ tuyển sinh Thạc sĩ nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($candidates as $idx => $c): ?>
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3 px-3 font-mono"><?= $idx + 1 ?></td>
                                <td class="py-3 px-3 font-medium text-gray-900"><?= htmlspecialchars($c['ho_va_ten']) ?></td>
                                <td class="py-3 px-3 font-mono"><?= htmlspecialchars($c['so_cccd']) ?></td>
                                <td class="py-3 px-3">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($c['co_quan_cong_tac'] ?? 'Thí sinh tự do') ?></div>
                                    <div class="text-[10px] text-gray-400"><?= htmlspecialchars($c['chuc_vu'] ?? '') ?></div>
                                </td>
                                <td class="py-3 px-3 font-medium text-gray-900">
                                    <?= htmlspecialchars($c['ten_chuyen_nganh'] ?? $c['chuyen_nganh_dang_ky']) ?>
                                    <div class="text-[10px] text-indigo-600 font-normal"><?= htmlspecialchars($c['chuong_trinh_dao_tao'] === 'nghien_cuu' ? 'Định hướng nghiên cứu' : 'Định hướng ứng dụng') ?></div>
                                </td>
                                <td class="py-3 px-3 text-right font-mono"><?= number_format($c['diem_tb_toan_khoa'], 2) ?></td>
                                <td class="py-3 px-3 text-right font-mono text-indigo-600">
                                    <?= number_format($c['diem_nn_quy_doi'], 2) ?>
                                    <span class="block text-[10px] text-gray-400"><?= htmlspecialchars($c['loai_chung_chi_nn'] ?? ($c['dien_mien_ngoai_ngu'] ? 'Miễn thi' : '')) ?></span>
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-gray-900 text-sm"><?= number_format($c['diem_xet_tuyen'], 2) ?></td>
                                <td class="py-3 px-3 text-center">
                                    <?php if (!empty($c['can_hoc_bo_sung'])): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-amber-100 text-amber-800">Cần BSKT</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-600">Đúng ngành</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <?php if ($c['trang_thai'] === 'DaDuyet'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-100 text-emerald-800">Đã duyệt</span>
                                    <?php elseif ($c['trang_thai'] === 'TuChoi'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-rose-100 text-rose-800">Từ chối</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-800">Chờ duyệt</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <a href="<?= url('/admin/thac-si/review?id=' . $c['id']) ?>" 
                                       class="inline-flex items-center px-2.5 py-1 bg-white border border-gray-300 rounded text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-indigo-700">
                                        <i class="fas fa-eye mr-1"></i> Thẩm định
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
