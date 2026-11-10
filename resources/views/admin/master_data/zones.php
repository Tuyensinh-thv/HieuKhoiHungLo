<?php $title = 'Quản lý Vùng Tuyển sinh - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Cấu hình tuyển sinh</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Cấu hình Vùng</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Cấu hình Vùng Tuyển sinh</h1>
                <p class="text-sm text-gray-500 mt-0.5">Thiết lập giới hạn hộ khẩu thường trú theo tỉnh/thành phố đối với các nhóm ngành đặc thù (VD: Nhóm ngành Sư phạm).</p>
            </div>
            <button onclick="openModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Thêm cấu hình mới</span>
            </button>
        </div>
    </div>

    <!-- Alert / Lưu ý nghiệp vụ chuẩn hành chính -->
    <div class="mb-5 p-4 bg-blue-50 border border-blue-200 rounded-md text-sm text-blue-900 flex items-start gap-3">
        <div class="text-blue-600 mt-0.5">
            <i class="fas fa-info-circle text-base"></i>
        </div>
        <div class="text-xs leading-relaxed text-blue-900">
            <span class="font-medium">Nguyên tắc áp dụng vùng:</span> Hệ thống sẽ tự động kiểm tra hộ khẩu thường trú của thí sinh. Nếu đăng ký vào các ngành có mã bắt đầu bằng <strong class="font-medium text-blue-950">Mã tiền tố (Prefix)</strong>, thí sinh bắt buộc phải có nơi thường trú thuộc <strong class="font-medium text-blue-950">Tỉnh/Thành phố</strong> tương ứng được quy định trong bảng dưới đây.
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <span class="text-xs font-medium text-gray-700 uppercase tracking-wider">Danh mục quy định vùng tuyển sinh (<?= count($zones ?? []) ?>)</span>
            <span class="text-xs text-gray-500">Áp dụng trực tiếp tại bước đăng ký nguyện vọng</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm text-gray-900">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-200 text-xs font-medium text-gray-700">
                        <th class="py-3 px-4 w-12 text-center">STT</th>
                        <th class="py-3 px-4">Mã tiền tố ngành (Prefix)</th>
                        <th class="py-3 px-4">Tỉnh / Thành phố được phép đăng ký</th>
                        <th class="py-3 px-4 text-center w-28">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($zones)): ?>
                        <tr>
                            <td colspan="4" class="py-12 px-4 text-center text-gray-500">
                                <i class="fas fa-map-marked-alt text-3xl text-gray-300 mb-2 block"></i>
                                <span>Chưa có quy định giới hạn vùng tuyển sinh nào.</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($zones as $idx => $zone): ?>
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3 px-4 text-center text-gray-500 text-xs font-normal">
                                    <?= $idx + 1 ?>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-mono font-medium bg-blue-50 text-blue-800 border border-blue-200">
                                        <?= htmlspecialchars($zone['ma_nganh_prefix']) ?>*
                                    </span>
                                    <span class="text-xs text-gray-500 ml-2">
                                        <?= $zone['ma_nganh_prefix'] === '7140' ? '(Nhóm ngành Sư phạm / Đào tạo giáo viên)' : '' ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-normal text-gray-900">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fas fa-map-marker-alt text-gray-400 text-xs"></i>
                                        <span class="font-medium text-gray-900"><?= htmlspecialchars($zone['ten_tinh'] ?? $zone['ma_tinh']) ?></span>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <form action="<?= url('/admin/master-data/zones/delete') ?>" method="POST" onsubmit="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa quy định vùng này?')" class="inline-block">
                                        <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
                                        <input type="hidden" name="id" value="<?= $zone['id'] ?>">
                                        <button type="submit" class="px-2.5 py-1 text-xs font-medium text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded border border-rose-200 transition" title="Xóa quy định">
                                            Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Thêm Cấu hình Vùng - Chuẩn Hành chính Nhà Nước -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-[100]">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col max-h-[92vh] animate-in fade-in zoom-in-95 duration-150">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <h3 class="text-base font-medium text-gray-900">Thêm cấu hình vùng</h3>
                    <p class="text-xs text-gray-500">Giới hạn hộ khẩu cho nhóm ngành xét tuyển</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="<?= url('/admin/master-data/zones/save') ?>" method="POST" class="flex flex-col flex-grow overflow-hidden">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            
            <div class="p-6 overflow-y-auto space-y-4 text-sm text-gray-900 flex-grow">
                <div>
                    <label for="ma_nganh_prefix" class="block text-sm font-medium text-gray-900 mb-1">
                        Mã tiền tố ngành (Prefix) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="ma_nganh_prefix" id="ma_nganh_prefix" required value="7140" placeholder="VD: 7140" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    <p class="text-xs text-gray-500 mt-1">Nhập 4 ký tự đầu của mã ngành. Ví dụ: <code class="bg-gray-100 px-1 py-0.5 rounded text-gray-700">7140</code> là nhóm ngành Sư phạm.</p>
                </div>
                
                <div>
                    <label for="ma_tinh" class="block text-sm font-medium text-gray-900 mb-1">
                        Tỉnh / Thành phố được phép <span class="text-rose-500">*</span>
                    </label>
                    <select name="ma_tinh" id="ma_tinh" required 
                            class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                        <option value="">-- Chọn Tỉnh / Thành phố --</option>
                        <?php foreach ($provinces as $p): ?>
                            <option value="<?= htmlspecialchars($p['ma_tinh']) ?>">
                                <?= htmlspecialchars($p['ma_tinh'] . ' - ' . $p['ten_tinh']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Chỉ những thí sinh có hộ khẩu tại tỉnh này mới được đăng ký các ngành thuộc tiền tố trên.</p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex items-center justify-end gap-3 flex-shrink-0">
                <button type="button" onclick="closeModal()" 
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    Lưu cấu hình
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        const modal = document.getElementById('modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeModal() {
        const modal = document.getElementById('modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
