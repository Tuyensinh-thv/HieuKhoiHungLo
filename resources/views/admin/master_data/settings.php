<?php $title = 'Cấu hình hệ thống - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-4xl mx-auto p-4 md:p-6">
    <header class="mb-6">
        <h2 class="text-lg font-medium text-gray-900 flex items-center gap-2">
            <i class="fas fa-sliders-h text-blue-700"></i> Thiết lập hệ thống
        </h2>
        <p class="text-sm text-gray-500 mt-0.5">Quản lý các tham số cấu hình chung của hệ thống tuyển sinh</p>
    </header>

    <?php if (isset($_GET['updated'])): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 p-3 mb-6 rounded-md flex items-center text-sm">
            <i class="fas fa-check-circle mr-2 text-green-600"></i>
            Cập nhật cấu hình thành công!
        </div>
    <?php endif; ?>

    <form action="<?= url('/admin/master-data/settings/save') ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-base font-medium text-gray-900 flex items-center">
                    <i class="fas fa-cogs mr-2 text-blue-700"></i>
                    Tham số quy trình nộp hồ sơ
                </h3>
            </div>

            <div class="divide-y divide-gray-200">
                <!-- Step 4 Toggle -->
                <?php
                $enableTHPT = '0';
                foreach ($settings as $s) {
                    if ($s['key'] === 'enable_thpt_step') {
                        $enableTHPT = $s['value'];
                        break;
                    }
                }
                ?>
                <div class="px-6 py-5 flex items-center justify-between">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-md bg-blue-50 flex items-center justify-center text-blue-700 flex-shrink-0">
                            <i class="fas fa-graduation-cap text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 mb-0.5">Hiển thị Bước 4 (Nhập điểm thi THPT)</h4>
                            <p class="text-sm text-gray-500 max-w-md">Bật tính năng này để thí sinh có thể nhập điểm thi THPT năm 2026. Nếu tắt, hệ thống sẽ ẩn bước này.</p>
                        </div>
                    </div>
                    <div class="relative inline-block w-11 h-6 flex-shrink-0">
                        <input type="hidden" name="settings[enable_thpt_step]" value="0">
                        <input type="checkbox" name="settings[enable_thpt_step]" id="enable_thpt" value="1" <?= $enableTHPT == '1' ? 'checked' : '' ?>
                            class="sr-only peer">
                        <label for="enable_thpt" class="block w-11 h-6 bg-gray-200 rounded-full cursor-pointer peer-checked:bg-blue-700 transition-colors"></label>
                        <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5 pointer-events-none"></div>
                    </div>
                </div>

                <!-- External Redirection -->
                <?php
                $redirectExternalEnable = '0';
                $redirectExternalUrl = '';
                foreach ($settings as $s) {
                    if ($s['key'] === 'redirect_external_enable') {
                        $redirectExternalEnable = $s['value'];
                    }
                    if ($s['key'] === 'redirect_external_url') {
                        $redirectExternalUrl = $s['value'];
                    }
                }
                ?>
                <div class="px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-md bg-orange-50 flex items-center justify-center text-orange-600 flex-shrink-0">
                                <i class="fas fa-external-link-alt text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900 mb-0.5">Chuyển hướng Đăng ký / Đăng nhập ngoài</h4>
                                <p class="text-sm text-gray-500 max-w-md">Bật để chuyển hướng thí sinh sang cổng thông tin bên ngoài (VD: Cổng thông tin thi tốt nghiệp THPT của Bộ GD&ĐT).</p>
                            </div>
                        </div>
                        <div class="relative inline-block w-11 h-6 flex-shrink-0">
                            <input type="hidden" name="settings[redirect_external_enable]" value="0">
                            <input type="checkbox" name="settings[redirect_external_enable]" id="redirect_external_enable" value="1" <?= $redirectExternalEnable == '1' ? 'checked' : '' ?>
                                class="sr-only peer">
                            <label for="redirect_external_enable" class="block w-11 h-6 bg-gray-200 rounded-full cursor-pointer peer-checked:bg-blue-700 transition-colors"></label>
                            <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5 pointer-events-none"></div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100 ml-14">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Liên kết chuyển hướng ngoài (URL)</label>
                        <input type="url" name="settings[redirect_external_url]" value="<?= htmlspecialchars($redirectExternalUrl) ?>"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Ví dụ: https://thisinh.thitotnghiepthpt.edu.vn/">
                    </div>
                </div>

                <!-- Home Announcement -->
                <?php
                $announcement = '';
                foreach ($settings as $s) {
                    if ($s['key'] === 'home_announcement') {
                        $announcement = $s['value'];
                        break;
                    }
                }
                ?>
                <div class="px-6 py-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Dòng chữ thông báo chạy (Trang chủ)</label>
                    <textarea name="settings[home_announcement]" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Hãy nhập nội dung thông báo sẽ hiển thị chạy trên trang chủ..."><?= htmlspecialchars($announcement) ?></textarea>
                    <p class="text-xs text-gray-500 mt-1">Dòng chữ này sẽ hiển thị dưới dạng thanh chạy (marquee) ngay bên dưới menu chính của trang chủ.</p>
                </div>

                <!-- Email Retention Days -->
                <?php
                $retentionDays = '10';
                foreach ($settings as $s) {
                    if ($s['key'] === 'email_retention_days') {
                        $retentionDays = $s['value'];
                        break;
                    }
                }
                ?>
                <div class="px-6 py-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Số ngày lưu trữ email đã gửi</label>
                    <input type="number" name="settings[email_retention_days]" value="<?= htmlspecialchars($retentionDays) ?>" min="1" max="365"
                        class="w-full max-w-xs px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Ví dụ: 10">
                    <p class="text-xs text-gray-500 mt-1">Các email có trạng thái "đã gửi" (sent) vượt quá số ngày này sẽ tự động được dọn dẹp hàng ngày.</p>
                </div>

                <!-- Google Drive Folder ID -->
                <?php
                $driveFolderId = '';
                foreach ($settings as $s) {
                    if ($s['key'] === 'google_drive_giay_bao_folder_id') {
                        $driveFolderId = $s['value'];
                        break;
                    }
                }
                ?>
                <div class="px-6 py-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">ID thư mục Google Drive chứa Giấy báo (PDF)</label>
                    <input type="text" name="settings[google_drive_giay_bao_folder_id]" value="<?= htmlspecialchars($driveFolderId) ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Ví dụ: 1A2b3C4d5E6f7G8h9I0j...">
                    <p class="text-xs text-gray-500 mt-1">ID của thư mục trên Google Drive mà bạn đã lưu trữ toàn bộ các file PDF Giấy báo của thí sinh.</p>
                </div>

                <!-- Master Password -->
                <?php
                $masterPassword = '';
                foreach ($settings as $s) {
                    if ($s['key'] === 'master_password') {
                        $masterPassword = $s['value'];
                        break;
                    }
                }
                ?>
                <div class="px-6 py-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Mật khẩu chung cho Cán bộ (Master Password)</label>
                    <input type="text" name="settings[master_password]" value="<?= htmlspecialchars($masterPassword) ?>"
                        class="w-full max-w-md px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Ví dụ: hvu@master2026">
                    <p class="text-xs text-gray-500 mt-1">Mật khẩu này cho phép cán bộ tuyển sinh đăng nhập vào bất kỳ tài khoản thí sinh nào mà không cần biết mật khẩu thật.</p>
                </div>
            </div>

            <!-- Multi-tier Admission Dynamic Visibility & Registration Controls -->
            <?php
            $settingsMap = [];
            foreach ($settings as $s) {
                $settingsMap[$s['key']] = $s['value'];
            }
            $tierRows = [
                [
                    'key' => 'dai_hoc',
                    'name' => 'Đại học Chính quy',
                    'desc' => 'Xét tuyển học bạ THPT, điểm thi THPT và chứng chỉ quốc tế.',
                    'icon' => 'fa-university',
                    'badge' => 'bg-red-50 text-red-700',
                    'show_key' => 'show_tier_dai_hoc',
                    'reg_key' => 'allow_register_dai_hoc',
                ],
                [
                    'key' => 'lien_thong',
                    'name' => 'Đại học Liên thông (VLVH)',
                    'desc' => 'Liên thông từ Trung cấp, Cao đẳng lên Đại học, vừa làm vừa học.',
                    'icon' => 'fa-exchange-alt',
                    'badge' => 'bg-emerald-50 text-emerald-700',
                    'show_key' => 'show_tier_lien_thong',
                    'reg_key' => 'allow_register_lien_thong',
                ],
                [
                    'key' => 'thac_si',
                    'name' => 'Thạc sĩ (Sau đại học)',
                    'desc' => 'Xét tuyển hồ sơ văn bằng Đại học và chuẩn ngoại ngữ.',
                    'icon' => 'fa-user-graduate',
                    'badge' => 'bg-blue-50 text-blue-700',
                    'show_key' => 'show_tier_thac_si',
                    'reg_key' => 'allow_register_thac_si',
                ],
            ];
            ?>
            <div class="px-6 py-4 border-t border-b border-gray-200 bg-gray-50">
                <h3 class="text-base font-medium text-gray-900 flex items-center">
                    <i class="fas fa-layer-group mr-2 text-blue-700"></i>
                    Cấu hình hiển thị &amp; mở đăng ký từng hệ đào tạo
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Điều khiển động các tab/card trên Trang chủ, trang Chọn bậc học và khóa truy cập tại Controller khi hệ đào tạo chưa mở đăng ký.</p>
            </div>

            <div class="divide-y divide-gray-200">
                <?php foreach ($tierRows as $tier): ?>
                    <?php
                    $isShow = ($settingsMap[$tier['show_key']] ?? '1') === '1';
                    $isReg = ($settingsMap[$tier['reg_key']] ?? '1') === '1';
                    ?>
                    <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-md <?= $tier['badge'] ?> flex items-center justify-center flex-shrink-0">
                                <i class="fas <?= $tier['icon'] ?> text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-900 mb-0.5"><?= htmlspecialchars($tier['name']) ?></h4>
                                <p class="text-xs text-gray-500 max-w-md"><?= htmlspecialchars($tier['desc']) ?></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-6 sm:gap-8 ml-14 sm:ml-0 flex-shrink-0">
                            <!-- Toggle Hiển thị -->
                            <div class="flex items-center gap-2.5">
                                <span class="text-xs font-medium text-gray-700">Hiển thị</span>
                                <div class="relative inline-block w-11 h-6 flex-shrink-0">
                                    <input type="hidden" name="settings[<?= $tier['show_key'] ?>]" value="0">
                                    <input type="checkbox" name="settings[<?= $tier['show_key'] ?>]" id="<?= $tier['show_key'] ?>" value="1" <?= $isShow ? 'checked' : '' ?>
                                        class="sr-only peer">
                                    <label for="<?= $tier['show_key'] ?>" class="block w-11 h-6 bg-gray-200 rounded-full cursor-pointer peer-checked:bg-blue-700 transition-colors"></label>
                                    <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5 pointer-events-none"></div>
                                </div>
                            </div>

                            <!-- Toggle Cho phép đăng ký -->
                            <div class="flex items-center gap-2.5">
                                <span class="text-xs font-medium text-gray-700">Cho phép ĐK</span>
                                <div class="relative inline-block w-11 h-6 flex-shrink-0">
                                    <input type="hidden" name="settings[<?= $tier['reg_key'] ?>]" value="0">
                                    <input type="checkbox" name="settings[<?= $tier['reg_key'] ?>]" id="<?= $tier['reg_key'] ?>" value="1" <?= $isReg ? 'checked' : '' ?>
                                        class="sr-only peer">
                                    <label for="<?= $tier['reg_key'] ?>" class="block w-11 h-6 bg-gray-200 rounded-full cursor-pointer peer-checked:bg-blue-700 transition-colors"></label>
                                    <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5 pointer-events-none"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Submit -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    <i class="fas fa-save mr-1.5"></i> Lưu cấu hình
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    input[type="checkbox"].sr-only:checked + label { background-color: #1d4ed8; }
</style>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php';
?>
