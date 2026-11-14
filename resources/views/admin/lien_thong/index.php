<?php
$title = "Quản lý Hồ sơ Đại học Liên thông - Quản trị Tuyển sinh HVU";
include __DIR__ . '/../layouts/admin.php';
?>

<div class="space-y-6">
    <!-- Breadcrumb & Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center text-xs text-gray-500 mb-1 space-x-2">
                <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700">Trang chủ</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Tuyển sinh Liên thông</span>
            </nav>
            <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center">
                <i class="fas fa-layer-group text-emerald-600 mr-2.5"></i> Hồ sơ xét tuyển Đại học Liên thông
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= url('/admin/lien-thong/admission-run') ?>" class="inline-flex items-center px-3.5 py-2 bg-emerald-700 text-white rounded-md text-xs font-semibold hover:bg-emerald-800 transition shadow-sm">
                <i class="fas fa-calculator mr-1.5"></i> Hội đồng xét tuyển & Lọc ảo
            </a>
            <span class="text-xs text-gray-500 ml-2">Tổng số hồ sơ: <strong class="text-gray-900 font-semibold"><?= number_format($total) ?></strong></span>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
        <form method="GET" action="<?= url('/admin/lien-thong') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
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
                <label class="block text-gray-600 mb-1 font-medium">Bậc tốt nghiệp cũ</label>
                <select name="bac_tot_nghiep" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                    <option value="">-- Tất cả bậc --</option>
                    <option value="cao_dang" <?= ($filters['bac_tot_nghiep'] ?? '') === 'cao_dang' ? 'selected' : '' ?>>Cao đẳng</option>
                    <option value="trung_cap" <?= ($filters['bac_tot_nghiep'] ?? '') === 'trung_cap' ? 'selected' : '' ?>>Trung cấp</option>
                    <option value="dai_hoc" <?= ($filters['bac_tot_nghiep'] ?? '') === 'dai_hoc' ? 'selected' : '' ?>>Đại học khác</option>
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
                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white rounded text-xs font-medium hover:bg-emerald-700 shrink-0">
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
                        <th class="py-3 px-3">Bằng cũ</th>
                        <th class="py-3 px-3">Ngành ĐK Liên thông</th>
                        <th class="py-3 px-3 text-right">Điểm TBCHT</th>
                        <th class="py-3 px-3 text-right">Điểm ƯT</th>
                        <th class="py-3 px-3 text-right">Điểm XT</th>
                        <th class="py-3 px-3 text-center">Trạng thái</th>
                        <th class="py-3 px-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($candidates)): ?>
                        <tr>
                            <td colspan="10" class="py-8 text-center text-gray-400">Không tìm thấy hồ sơ liên thông nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($candidates as $idx => $c): ?>
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3 px-3 font-mono"><?= $idx + 1 ?></td>
                                <td class="py-3 px-3 font-medium text-gray-900"><?= htmlspecialchars($c['ho_va_ten']) ?></td>
                                <td class="py-3 px-3 font-mono"><?= htmlspecialchars($c['so_cccd']) ?></td>
                                <td class="py-3 px-3">
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-gray-100 text-[10px] font-semibold text-gray-700 uppercase">
                                        <?= htmlspecialchars($c['bac_tot_nghiep']) ?>
                                    </span>
                                    <div class="text-[11px] text-gray-500 mt-0.5"><?= htmlspecialchars($c['nganh_tot_nghiep']) ?></div>
                                </td>
                                <td class="py-3 px-3 font-medium text-gray-900">
                                    <?= htmlspecialchars($c['ten_nganh'] ?? $c['ma_nganh_dang_ky']) ?>
                                </td>
                                <td class="py-3 px-3 text-right font-mono"><?= number_format($c['diem_tbcht'], 2) ?></td>
                                <td class="py-3 px-3 text-right font-mono text-emerald-600">+<?= number_format($c['diem_uu_tien'], 2) ?></td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-gray-900 text-sm"><?= number_format($c['diem_xet_tuyen'], 2) ?></td>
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
                                    <a href="<?= url('/admin/lien-thong/review?id=' . $c['id']) ?>" 
                                       class="inline-flex items-center px-2.5 py-1 bg-white border border-gray-300 rounded text-xs font-medium text-gray-700 hover:bg-gray-50 hover:text-emerald-700">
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
