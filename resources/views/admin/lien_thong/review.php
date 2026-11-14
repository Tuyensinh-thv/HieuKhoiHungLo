<?php
$title = "Thẩm định Hồ sơ Đại học Liên thông - Quản trị Tuyển sinh HVU";
include __DIR__ . '/../layouts/admin.php';
?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center text-xs text-gray-500 mb-1 space-x-2">
                <a href="<?= url('/admin/lien-thong') ?>" class="hover:text-emerald-700">Tuyển sinh Liên thông</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Thẩm định hồ sơ</span>
            </nav>
            <h1 class="text-xl font-bold text-gray-900">
                Thẩm định hồ sơ: <?= htmlspecialchars($hoSo['ho_va_ten']) ?> (CCCD: <?= htmlspecialchars($hoSo['so_cccd']) ?>)
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= url('/admin/lien-thong/print-phieu?id=' . $hoSo['id']) ?>" target="_blank"
               class="inline-flex items-center px-3 py-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded text-xs font-medium hover:bg-emerald-100 transition">
                <i class="fas fa-print mr-1.5"></i> In Phiếu ĐK
            </a>
            <a href="<?= url('/admin/lien-thong') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center ml-2">
                <i class="fas fa-arrow-left mr-1.5"></i> Quay lại
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded text-xs flex items-center">
            <i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($_SESSION['flash_message']) ?>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Thông tin hồ sơ (Cột trái 2 phần) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Box 1: Kết quả học tập cũ -->
            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider mb-4 border-b pb-2">
                    1. Văn bằng tốt nghiệp & Điểm xét tuyển Liên thông
                </h3>
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div><span class="text-gray-500">Bậc đào tạo cũ:</span> <strong class="text-gray-900 uppercase"><?= htmlspecialchars($hoSo['bac_tot_nghiep']) ?></strong></div>
                    <div><span class="text-gray-500">Trường đã tốt nghiệp:</span> <strong class="text-gray-900"><?= htmlspecialchars($hoSo['truong_tot_nghiep']) ?></strong></div>
                    <div><span class="text-gray-500">Ngành tốt nghiệp:</span> <strong class="text-gray-900"><?= htmlspecialchars($hoSo['nganh_tot_nghiep']) ?></strong></div>
                    <div><span class="text-gray-500">Xếp loại:</span> <span class="text-gray-900"><?= htmlspecialchars($hoSo['loai_tot_nghiep']) ?></span> (Năm <?= $hoSo['nam_tot_nghiep'] ?>)</div>
                    <div><span class="text-gray-500">Điểm TB toàn khóa (TBCHT):</span> <strong class="text-emerald-700 text-sm"><?= number_format($hoSo['diem_tbcht'], 2) ?></strong></div>
                    <div><span class="text-gray-500">Đối tượng ưu tiên:</span> <strong class="text-emerald-700"><?= htmlspecialchars($hoSo['doi_tuong_uu_tien'] ?? 'Không') ?> (+<?= number_format($hoSo['diem_uu_tien'], 2) ?>)</strong></div>
                    <div class="col-span-2 pt-2 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-gray-600 font-medium">Tổng điểm xét tuyển Liên thông:</span>
                        <strong class="text-emerald-700 text-base"><?= number_format($hoSo['diem_xet_tuyen'], 2) ?></strong>
                    </div>
                </div>
            </div>

            <!-- Box 2: Minh chứng đính kèm -->
            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider mb-4 border-b pb-2">
                    2. Minh chứng đính kèm
                </h3>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <?php 
                    $files = [
                        'file_bang_tot_nghiep' => 'Bằng tốt nghiệp TC/CĐ/ĐH',
                        'file_bang_diem' => 'Bảng điểm toàn khóa',
                        'file_cccd' => 'Căn cước công dân',
                        'file_giay_uu_tien' => 'Giấy xác nhận ưu tiên',
                    ];
                    foreach ($files as $fKey => $fLabel):
                    ?>
                        <div class="p-3 border border-gray-100 rounded bg-gray-50/50 flex justify-between items-center">
                            <span class="text-gray-700 font-medium"><?= $fLabel ?>:</span>
                            <?php if (!empty($hoSo[$fKey])): ?>
                                <a href="<?= url($hoSo[$fKey]) ?>" target="_blank" class="px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded border border-emerald-200 text-[11px] font-semibold hover:bg-emerald-100">
                                    <i class="fas fa-external-link-alt mr-1"></i> Xem tệp
                                </a>
                            <?php else: ?>
                                <span class="text-gray-400 text-[11px] italic">Chưa tải lên</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Cột duyệt & phê duyệt (Cột phải 1 phần) -->
        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-lg p-5 shadow-sm">
                <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider mb-4 border-b pb-2">
                    Phê duyệt hồ sơ liên thông
                </h3>
                <form method="POST" action="<?= url('/admin/lien-thong/review?id=' . $hoSo['id']) ?>" class="space-y-4 text-xs">
                    <?= csrf_field() ?>

                    <div>
                        <label class="block text-gray-700 mb-1 font-medium">Trạng thái hồ sơ:</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded text-xs text-gray-900 font-medium">
                            <option value="DaDuyet" <?= $hoSo['trang_thai'] === 'DaDuyet' ? 'selected' : '' ?>>Đã duyệt (Đủ điều kiện xét trúng tuyển)</option>
                            <option value="ChoDuyet" <?= $hoSo['trang_thai'] === 'ChoDuyet' ? 'selected' : '' ?>>Chờ thẩm định bổ sung</option>
                            <option value="TuChoi" <?= $hoSo['trang_thai'] === 'TuChoi' ? 'selected' : '' ?>>Từ chối hồ sơ (Không hợp lệ)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-1 font-medium">Ghi chú của Hội đồng / Cán bộ duyệt:</label>
                        <textarea name="note" rows="4" placeholder="Nhập lý do hoặc hướng dẫn thí sinh chỉnh sửa..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded text-xs text-gray-900"><?= htmlspecialchars($hoSo['ghi_chu_duyet'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="w-full py-2 bg-emerald-600 text-white rounded text-xs font-medium hover:bg-emerald-700 transition">
                        <i class="fas fa-check-circle mr-1.5"></i> Cập nhật kết quả thẩm định
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
