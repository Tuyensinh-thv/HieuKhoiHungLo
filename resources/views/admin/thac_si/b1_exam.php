<?php
$title = "Quản lý Thi ĐGNL B1 & Nhập điểm Ngoại ngữ - Thạc sĩ HVU";
include __DIR__ . '/../layouts/admin.php';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center text-xs text-gray-500 mb-1 space-x-2">
                <a href="<?= url('/admin/thac-si') ?>" class="hover:text-indigo-700">Hồ sơ Thạc sĩ</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Thi ĐGNL Tiếng Anh B1</span>
            </nav>
            <h1 class="text-xl font-bold text-gray-900 tracking-tight flex items-center">
                <i class="fas fa-language text-blue-600 mr-2.5"></i> Danh sách Thi ĐGNL Tiếng Anh B1 & Nhập điểm
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= url('/admin/thac-si/b1-exam/template') ?>" class="inline-flex items-center px-3 py-2 bg-emerald-600 text-white rounded-md text-xs font-semibold hover:bg-emerald-700 transition shadow-sm">
                <i class="fas fa-download mr-1.5"></i> Tải mẫu nhập điểm (.csv)
            </a>
            <a href="<?= url('/admin/thac-si') ?>" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-md text-xs font-semibold hover:bg-gray-200 transition">
                <i class="fas fa-arrow-left mr-1.5"></i> Quay lại
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-xs font-medium flex items-center">
            <i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($_SESSION['flash_message']) ?>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="p-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-xs font-medium flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($_SESSION['flash_error']) ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Filter & Import Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
            <form method="GET" action="<?= url('/admin/thac-si/b1-exam') ?>" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Phạm vi</label>
                    <select name="scope" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                        <option value="registered" <?= ($filters['scope'] ?? 'registered') === 'registered' ? 'selected' : '' ?>>ĐK thi B1 tại HVU</option>
                        <option value="all_non_exempt" <?= ($filters['scope'] ?? '') === 'all_non_exempt' ? 'selected' : '' ?>>Tất cả (trừ miễn thi)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Chuyên ngành</label>
                    <select name="chuyen_nganh" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($chuyenNganhs as $cn): ?>
                            <option value="<?= htmlspecialchars($cn['ma_chuyen_nganh']) ?>" <?= ($filters['chuyen_nganh'] ?? '') === $cn['ma_chuyen_nganh'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cn['ten_chuyen_nganh']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Đợt tuyển sinh</label>
                    <select name="dot_id" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($sessions as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= ($filters['dot_id'] ?? '') == $s['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['ten_dot']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-600 mb-1 font-medium">Tìm CCCD / Tên</label>
                    <div class="flex gap-1.5">
                        <input type="text" name="keyword" value="<?= htmlspecialchars($filters['keyword'] ?? '') ?>" placeholder="CCCD, Họ tên..." class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                        <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded font-medium hover:bg-indigo-700 shrink-0">Lọc</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Import Excel / CSV Box -->
        <div class="bg-white border border-blue-200 rounded-lg p-4 shadow-sm">
            <form method="POST" action="<?= url('/admin/thac-si/b1-exam/import') ?>" enctype="multipart/form-data" class="space-y-2.5 text-xs">
                <?= csrf_field() ?>
                <div class="font-semibold text-blue-900 flex items-center">
                    <i class="fas fa-file-import mr-1.5"></i> Import điểm B1 hàng loạt (Excel / CSV)
                </div>
                <div class="flex items-center gap-2">
                    <input type="date" name="ngay_thi" value="<?= date('Y-m-d') ?>" class="px-2 py-1 border border-gray-300 rounded text-xs w-32" title="Ngày thi">
                    <input type="file" name="b1_file" accept=".xlsx,.xls,.csv" required class="w-full text-[11px] text-gray-600">
                </div>
                <button type="submit" class="w-full py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded transition">
                    <i class="fas fa-upload mr-1"></i> Tải lên & Cập nhật điểm xét tuyển
                </button>
            </form>
        </div>
    </div>

    <!-- Inline Score Entry Table -->
    <form method="POST" action="<?= url('/admin/thac-si/b1-exam/save') ?>" class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <?= csrf_field() ?>
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
            <div class="flex items-center gap-3">
                <span class="font-semibold text-gray-700">Tổng số: <?= count($candidates) ?> thí sinh</span>
                <label class="flex items-center gap-1.5 text-gray-600">
                    <span>Ngày thi/cấp:</span>
                    <input type="date" name="ngay_thi" value="<?= date('Y-m-d') ?>" class="px-2 py-1 border border-gray-300 rounded text-xs">
                </label>
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-md transition shadow-sm">
                <i class="fas fa-save mr-1.5"></i> Lưu điểm B1 & Tính lại ĐXT
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-700">
                <thead class="bg-gray-50 border-b border-gray-200 text-[11px] uppercase text-gray-600">
                    <tr>
                        <th class="px-3 py-2.5 text-center w-10">STT</th>
                        <th class="px-3 py-2.5">Họ tên & CCCD</th>
                        <th class="px-3 py-2.5">Chuyên ngành ĐK</th>
                        <th class="px-3 py-2.5 text-center">Điểm ĐH (60%)</th>
                        <th class="px-3 py-2.5">Điểm thi B1 (0-10 / Đạt)</th>
                        <th class="px-3 py-2.5">Điểm quy đổi (30%)</th>
                        <th class="px-3 py-2.5 text-center">ĐXT Hiện tại</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($candidates)): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400 italic">
                                Chưa có thí sinh nào trong danh sách thi ĐGNL B1.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($candidates as $i => $c): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-center"><?= $i + 1 ?></td>
                                <td class="px-3 py-2">
                                    <div class="font-semibold text-gray-900"><?= htmlspecialchars($c['ho_va_ten']) ?></div>
                                    <div class="text-[11px] text-gray-500 font-mono"><?= htmlspecialchars($c['so_cccd']) ?> · <?= htmlspecialchars($c['dien_thoai'] ?? '') ?></div>
                                </td>
                                <td class="px-3 py-2"><?= htmlspecialchars($c['ten_chuyen_nganh'] ?? $c['chuyen_nganh_dang_ky']) ?></td>
                                <td class="px-3 py-2 text-center font-semibold"><?= number_format($c['diem_tb_toan_khoa'] ?? 0, 2) ?></td>
                                <td class="px-3 py-2">
                                    <input type="text" name="scores[<?= $c['id'] ?>][raw]"
                                           value="<?= htmlspecialchars($c['diem_chung_chi_nn'] ?? '') ?>"
                                           placeholder="VD: 6.5 hoặc Đạt"
                                           class="w-32 px-2 py-1 border border-gray-300 rounded text-xs">
                                </td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" min="0" max="10" name="scores[<?= $c['id'] ?>][converted]"
                                           value="<?= !empty($c['diem_nn_quy_doi']) ? htmlspecialchars($c['diem_nn_quy_doi']) : '' ?>"
                                           placeholder="Tự quy đổi"
                                           class="w-24 px-2 py-1 border border-gray-300 rounded text-xs">
                                </td>
                                <td class="px-3 py-2 text-center font-bold text-rose-600">
                                    <?= number_format($c['diem_xet_tuyen'] ?? 0, 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </form>
</div>
