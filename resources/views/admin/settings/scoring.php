<?php $title = 'Cấu hình Điểm Ưu tiên - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Cấu hình tuyển sinh</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Cấu hình Điểm</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Cấu hình Điểm Ưu tiên & Quy đổi</h1>
                <p class="text-sm text-gray-500 mt-0.5">Thiết lập định mức điểm ưu tiên theo khu vực, đối tượng chính sách và công thức giảm trừ theo Quy chế của Bộ GD&ĐT.</p>
            </div>
            <a href="<?= url('/admin/dashboard') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Về Dashboard</span>
            </a>
        </div>
    </div>

    <!-- Alert khi lưu thành công -->
    <?php if (!empty($_GET['msg']) && $_GET['msg'] === 'saved'): ?>
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-md text-emerald-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span>Cập nhật cấu hình điểm ưu tiên thành công! Toàn bộ công thức tính điểm đã được đồng bộ.</span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Form Configuration Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <form action="<?= url('/admin/settings/scoring/save') ?>" method="POST" class="divide-y divide-gray-200">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">

            <!-- 1. Điểm ưu tiên theo Khu vực -->
            <div class="p-6">
                <div class="flex items-center gap-2.5 mb-1">
                    <div class="w-7 h-7 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-xs">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h2 class="text-base font-medium text-gray-900">1. Mức điểm ưu tiên theo Khu vực</h2>
                </div>
                <p class="text-xs text-gray-500 mb-4 ml-9.5">Cộng điểm ưu tiên theo địa bàn trường THPT nơi thí sinh học và tốt nghiệp.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-gray-50/60 p-3.5 rounded-md border border-gray-200">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Khu vực 1 (KV1)</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="score_priority_kv1" value="<?= htmlspecialchars((string)($settings['score_priority_kv1'] ?? '0.75')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">điểm</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Xã khu vực I, II, III thuộc vùng DT&MN</span>
                    </div>

                    <div class="bg-gray-50/60 p-3.5 rounded-md border border-gray-200">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nông thôn (KV2-NT)</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="score_priority_kv2_nt" value="<?= htmlspecialchars((string)($settings['score_priority_kv2_nt'] ?? '0.5')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">điểm</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Các địa bàn không thuộc KV1, KV2, KV3</span>
                    </div>

                    <div class="bg-gray-50/60 p-3.5 rounded-md border border-gray-200">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Khu vực 2 (KV2)</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="score_priority_kv2" value="<?= htmlspecialchars((string)($settings['score_priority_kv2'] ?? '0.25')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">điểm</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Thị xã, thành phố trực thuộc tỉnh</span>
                    </div>

                    <div class="bg-gray-50/60 p-3.5 rounded-md border border-gray-200">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Khu vực 3 (KV3)</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="score_priority_kv3" value="<?= htmlspecialchars((string)($settings['score_priority_kv3'] ?? '0')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">điểm</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Quận nội thành các thành phố lớn</span>
                    </div>
                </div>
            </div>

            <!-- 2. Điểm ưu tiên theo Đối tượng -->
            <div class="p-6">
                <div class="flex items-center gap-2.5 mb-1">
                    <div class="w-7 h-7 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-xs">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h2 class="text-base font-medium text-gray-900">2. Mức điểm ưu tiên theo Đối tượng chính sách</h2>
                </div>
                <p class="text-xs text-gray-500 mb-4 ml-9.5">Cộng điểm ưu tiên cho con liệt sĩ, thương binh, người dân tộc thiểu số và các đối tượng ưu tiên.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gray-50/60 p-4 rounded-md border border-gray-200">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-medium text-gray-700">Nhóm Ưu tiên 1 (Đối tượng 01, 02, 03, 04)</label>
                        </div>
                        <div class="relative">
                            <input type="number" step="0.01" name="score_priority_ut1" value="<?= htmlspecialchars((string)($settings['score_priority_ut1'] ?? '2.0')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">điểm</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Người dân tộc thiểu số tại vùng đặc biệt khó khăn, thương bệnh binh nặng...</span>
                    </div>

                    <div class="bg-gray-50/60 p-4 rounded-md border border-gray-200">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-xs font-medium text-gray-700">Nhóm Ưu tiên 2 (Đối tượng 05, 06, 07)</label>
                        </div>
                        <div class="relative">
                            <input type="number" step="0.01" name="score_priority_ut2" value="<?= htmlspecialchars((string)($settings['score_priority_ut2'] ?? '1.0')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">điểm</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Con thương binh, con bệnh binh, quân nhân xuất ngũ...</span>
                    </div>
                </div>
            </div>

            <!-- 3. Công thức tính điểm ưu tiên (Quy đổi theo Quy chế Bộ GD&ĐT) -->
            <div class="p-6">
                <div class="flex items-center gap-2.5 mb-1">
                    <div class="w-7 h-7 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-xs">
                        <i class="fas fa-square-root-variable"></i>
                    </div>
                    <h2 class="text-base font-medium text-gray-900">3. Công thức tính điểm ưu tiên quy đổi (Quy chế Bộ GD&ĐT)</h2>
                </div>
                <p class="text-xs text-gray-500 mb-4 ml-9.5">Áp dụng công thức giảm dần đối với các thí sinh có tổng điểm xét tuyển đạt từ ngưỡng quy định trở lên.</p>

                <!-- Box giải thích công thức chuẩn -->
                <div class="mb-4 p-4 bg-amber-50/80 border border-amber-200 rounded-md text-xs text-amber-900 space-y-1.5">
                    <div class="font-medium text-amber-950 flex items-center gap-1.5">
                        <i class="fas fa-calculator text-amber-700"></i>
                        <span>Công thức chuẩn theo Thông tư tuyển sinh:</span>
                    </div>
                    <div class="bg-white p-2.5 rounded border border-amber-200 font-mono text-xs text-gray-900">
                        Điểm ưu tiên quy đổi = [(30 - Tổng điểm 3 môn) / <strong class="text-blue-700">Hệ số chia</strong>] × Điểm ưu tiên quy định
                    </div>
                    <p class="text-amber-800 text-[11px]">
                        * Lưu ý: Công thức này chỉ áp dụng khi <strong>Tổng điểm đạt được (thang 30) ≥ Ngưỡng điểm áp dụng (mặc định 22.5)</strong>. Thí sinh có tổng điểm dưới ngưỡng sẽ được hưởng 100% điểm ưu tiên thông thường.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-gray-50/60 p-4 rounded-md border border-gray-200">
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Ngưỡng điểm áp dụng giảm trừ (Threshold)
                        </label>
                        <div class="relative">
                            <input type="number" step="0.1" name="score_threshold_dampening" value="<?= htmlspecialchars((string)($settings['score_threshold_dampening'] ?? '22.5')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">điểm</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Mặc định theo Quy chế của Bộ GD&ĐT là <strong>22.5</strong> điểm.</span>
                    </div>

                    <div class="bg-gray-50/60 p-4 rounded-md border border-gray-200">
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Hệ số chia giảm trừ (Divisor)
                        </label>
                        <div class="relative">
                            <input type="number" step="0.1" name="score_dampening_divisor" value="<?= htmlspecialchars((string)($settings['score_dampening_divisor'] ?? '7.5')) ?>" 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="absolute right-3 top-2.5 text-xs text-gray-400">hệ số</span>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-1 block">Mặc định theo Quy chế của Bộ GD&ĐT là <strong>7.5</strong>.</span>
                    </div>
                </div>
            </div>

            <!-- Footer & Lưu cấu hình -->
            <div class="px-6 py-4 bg-gray-50 flex items-center justify-between">
                <span class="text-xs text-gray-500">Các thay đổi sẽ có hiệu lực ngay trong lần tính điểm tiếp theo.</span>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    <i class="fas fa-save text-xs"></i>
                    <span>Lưu Cấu Hình</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
