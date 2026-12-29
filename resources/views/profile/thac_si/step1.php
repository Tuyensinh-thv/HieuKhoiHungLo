<?php
$title = "Hồ sơ Thạc sĩ - Bước 1: Thông tin cá nhân & Công tác";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'Cá nhân & Công tác', 'url' => url('/profile/thac-si/step1')],
    2 => ['title' => 'Văn bằng ĐH', 'url' => url('/profile/thac-si/step2')],
    3 => ['title' => 'Ngoại ngữ & Ưu tiên', 'url' => url('/profile/thac-si/step3')],
    4 => ['title' => 'Đính kèm hồ sơ', 'url' => url('/profile/thac-si/step4')],
    5 => ['title' => 'Chuyên ngành & Hoàn tất', 'url' => url('/profile/thac-si/step5')]
];
$currentStep = 1;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuẩn ĐH chính quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-user-graduate"></i> BẬC ĐÀO TẠO THẠC SĨ (SAU ĐẠI HỌC)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Hồ sơ tuyển sinh Thạc sĩ</h2>
            <p class="text-white/80 text-sm mt-1">Bước 1/5: Thông tin nhân thân & Quá trình công tác (Theo mẫu Sơ yếu lý lịch chuẩn HVU)</p>
        </div>

        <!-- Wizard Navigation chuẩn giao diện ĐH chính quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/thac-si/step1') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: Cá nhân cơ bản -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Thông tin cá nhân cơ bản</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Họ và tên <span class="text-hvu-red">*</span></label>
                            <input type="text" name="fullname" required value="<?= htmlspecialchars($user['ho_va_ten'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ngày sinh <span class="text-hvu-red">*</span></label>
                            <input type="date" name="ngay_sinh" required value="<?= htmlspecialchars($user['ngay_sinh'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Giới tính <span class="text-hvu-red">*</span></label>
                            <select name="gioi_tinh" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Nam" <?= ($user['gioi_tinh'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                                <option value="Nữ" <?= ($user['gioi_tinh'] ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Dân tộc <span class="text-hvu-red">*</span></label>
                            <input type="text" name="dan_toc" required value="<?= htmlspecialchars($user['dan_toc'] ?? 'Kinh') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tôn giáo</label>
                            <input type="text" name="ton_giao" value="<?= htmlspecialchars($user['ton_giao'] ?? 'Không') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tình trạng sức khỏe</label>
                            <input type="text" name="tinh_trang_suc_khoe" value="<?= htmlspecialchars($hoSo['tinh_trang_suc_khoe'] ?? 'Tốt') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nơi sinh (Tỉnh/Thành phố)</label>
                            <input type="text" name="noi_sinh" value="<?= htmlspecialchars($hoSo['noi_sinh'] ?? ($user['noi_sinh'] ?? '')) ?>"
                                   placeholder="Tỉnh/Thành phố nơi sinh"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Hộ khẩu thường trú (Tỉnh/TP) <span class="text-hvu-red">*</span></label>
                            <select name="ma_tinh_ho_khau" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="">-- Chọn Tỉnh --</option>
                                <?php foreach ($provinces as $p): ?>
                                    <option value="<?= htmlspecialchars($p['ma_tinh']) ?>" <?= ($user['ma_tinh_ho_khau'] ?? '') == $p['ma_tinh'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['ten_tinh']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-[11px] text-gray-400 mt-1 italic">* Nơi đăng ký hộ khẩu thường trú lâu dài.</p>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Định danh & Liên hệ -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Căn cước công dân & Thông tin liên lạc</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Số CCCD / CMND <span class="text-hvu-red">*</span></label>
                            <input type="text" readonly value="<?= htmlspecialchars($user['so_cccd'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm font-mono font-bold text-gray-600 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ngày cấp CCCD</label>
                            <input type="date" name="ngay_cap_cccd" value="<?= htmlspecialchars($hoSo['ngay_cap_cccd'] ?? ($user['ngay_cap_cccd'] ?? '')) ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nơi cấp CCCD</label>
                            <input type="text" name="noi_cap_cccd" value="<?= htmlspecialchars($hoSo['noi_cap_cccd'] ?? ($user['noi_cap_cccd'] ?? 'Cục Cảnh sát QLHC về TTXH')) ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Số điện thoại liên hệ <span class="text-hvu-red">*</span></label>
                            <input type="tel" name="phone" required value="<?= htmlspecialchars($user['dien_thoai'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email nhận thông báo <span class="text-hvu-red">*</span></label>
                            <input type="email" name="email" required value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="text-sm font-black text-gray-800 uppercase tracking-tight mb-4 flex items-center gap-2">
                            <i class="fas fa-address-book text-hvu-red"></i> Thông tin liên lạc hiện nay
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2"><i class="fas fa-map text-hvu-red mr-1"></i> Tỉnh / Thành phố <span class="text-hvu-red">*</span></label>
                                <select name="ma_tinh_thuong_tru" id="thacsi_province_contact" required
                                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                    <option value="">-- Chọn Tỉnh/TP --</option>
                                    <?php foreach ($provinces as $p): ?>
                                        <option value="<?= htmlspecialchars($p['ma_tinh']) ?>"
                                            <?= ($user['ma_tinh_thuong_tru'] ?? '') == $p['ma_tinh'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($p['ten_tinh']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2"><i class="fas fa-building text-hvu-red mr-1"></i> Xã / Phường <span class="text-hvu-red">*</span></label>
                                <div x-data="wardSearch('<?= htmlspecialchars($user['ma_tinh_thuong_tru'] ?? '') ?>', '<?= htmlspecialchars($user['ma_xa_thuong_tru'] ?? '') ?>')"
                                     @ward-province-change.window="handleProvinceChange($event.detail)"
                                     @click.away="handleClickAway()"
                                     class="relative">
                                    <input type="hidden" name="ma_xa_thuong_tru" :value="selectedCode" required>
                                    <div class="relative group">
                                        <i class="fas fa-building absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-hvu-red transition-colors"></i>
                                        <input type="text"
                                               x-model="search"
                                               @focus="handleFocus()"
                                               placeholder="-- Nhập tên xã/phường --"
                                               class="w-full pl-11 pr-10 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:bg-white focus:border-hvu-red focus:ring-2 focus:ring-hvu-red/20 transition-all outline-none">
                                        <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
                                            <i x-show="isLoading" class="fas fa-circle-notch fa-spin text-hvu-red text-xs"></i>
                                            <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                                        </div>
                                    </div>

                                    <!-- Dropdown -->
                                    <div x-show="open"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 translate-y-2"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         class="absolute z-[100] w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-2xl max-h-60 overflow-y-auto"
                                         style="top: 100%; left: 0;">
                                        <div x-show="wards.length === 0 && !isLoading" class="p-4 text-center">
                                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Không tìm thấy xã/phường</p>
                                        </div>
                                        <template x-for="ward in filteredWards" :key="ward.ma_xa">
                                            <div @click="select(ward)" class="px-4 py-3 hover:bg-red-50 cursor-pointer border-b border-gray-50 last:border-0 transition-colors group">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-sm font-bold text-gray-700 group-hover:text-hvu-red transition-colors" x-text="ward.ten_xa"></span>
                                                    <i class="fas fa-check text-hvu-red opacity-0 group-hover:opacity-100 transition-opacity" x-show="selectedCode == ward.ma_xa"></i>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1 italic">* Chọn Tỉnh/TP bên trái trước, sau đó tìm kiếm tại đây.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2"><i class="fas fa-home text-hvu-red mr-1"></i> Địa chỉ chi tiết (Thôn/Xóm/Số nhà...) <span class="text-hvu-red">*</span></label>
                                <input type="text" name="address" required value="<?= htmlspecialchars($user['dia_chi_chi_tiet'] ?? '') ?>"
                                       placeholder="Ví dụ: Tổ dân phố Hùng Lô"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 3: Quá trình công tác -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">3</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Cơ quan & Quá trình công tác hiện tại</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Đối tượng dự thi</label>
                            <select name="doi_tuong_du_thi" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="tu_do" <?= ($hoSo['doi_tuong_du_thi'] ?? 'tu_do') === 'tu_do' ? 'selected' : '' ?>>Thí sinh tự do</option>
                                <option value="cu_di_hoc" <?= ($hoSo['doi_tuong_du_thi'] ?? '') === 'cu_di_hoc' ? 'selected' : '' ?>>Cán bộ, công chức, viên chức được cử đi học</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Cơ quan / Đơn vị công tác</label>
                            <input type="text" name="co_quan_cong_tac" value="<?= htmlspecialchars($hoSo['co_quan_cong_tac'] ?? '') ?>"
                                   placeholder="Tên trường học, công ty, cơ quan..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Phòng / Ban công tác</label>
                            <input type="text" name="phong_ban" value="<?= htmlspecialchars($hoSo['phong_ban'] ?? '') ?>"
                                   placeholder="VD: Phòng Đào tạo, Tổ Toán..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nghề nghiệp</label>
                            <input type="text" name="nghe_nghiep" value="<?= htmlspecialchars($hoSo['nghe_nghiep'] ?? '') ?>"
                                   placeholder="VD: Giáo viên, Kỹ sư..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Chức vụ hiện nay</label>
                            <input type="text" name="chuc_vu" value="<?= htmlspecialchars($hoSo['chuc_vu'] ?? '') ?>"
                                   placeholder="VD: Chuyên viên, Nhân viên..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Thời gian bắt đầu công tác</label>
                            <input type="text" name="thoi_gian_bat_dau_cong_tac" value="<?= htmlspecialchars($hoSo['thoi_gian_bat_dau_cong_tac'] ?? '') ?>"
                                   placeholder="VD: 09/2020"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Thâm niên (Số năm)</label>
                            <input type="number" min="0" name="tham_nien_nam" value="<?= htmlspecialchars($hoSo['tham_nien_nam'] ?? '0') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Thuộc diện cán bộ</label>
                            <select name="dien_can_bo" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="tu_do" <?= ($hoSo['dien_can_bo'] ?? 'tu_do') === 'tu_do' ? 'selected' : '' ?>>Tự do / Không thuộc biên chế</option>
                                <option value="bien_che" <?= ($hoSo['dien_can_bo'] ?? '') === 'bien_che' ? 'selected' : '' ?>>Biên chế</option>
                                <option value="hop_dong" <?= ($hoSo['dien_can_bo'] ?? '') === 'hop_dong' ? 'selected' : '' ?>>Hợp đồng</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Điện thoại cơ quan</label>
                            <input type="text" name="dien_thoai_co_quan" value="<?= htmlspecialchars($hoSo['dien_thoai_co_quan'] ?? '') ?>"
                                   placeholder="Số điện thoại đơn vị công tác (nếu có)"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/select-program') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Chọn bậc học khác
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        Lưu và tiếp tục Bước 2 <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('wardSearch', (initialProvince, initialWard) => ({
        open: false,
        search: '',
        selectedCode: initialWard || '',
        provinceId: initialProvince || '',
        wards: [],
        isLoading: false,

        async init() {
            if (this.provinceId) {
                await this.fetchWards(this.provinceId);
            }
        },

        async handleProvinceChange(newPid) {
            this.provinceId = newPid;
            this.selectedCode = '';
            this.search = '';
            await this.fetchWards(newPid);
        },

        async fetchWards(pid) {
            if (!pid) {
                this.wards = [];
                return;
            }
            this.isLoading = true;
            try {
                const cacheKey = `hvu_wards_${pid}`;
                const cached = sessionStorage.getItem(cacheKey);
                if (cached) {
                    this.wards = JSON.parse(cached);
                } else {
                    const res = await fetch(`<?= url('/api/wards') ?>?province_id=${encodeURIComponent(pid)}`);
                    this.wards = await res.json();
                    sessionStorage.setItem(cacheKey, JSON.stringify(this.wards));
                }

                if (this.selectedCode) {
                    const found = this.wards.find(w => w.ma_xa == this.selectedCode);
                    this.search = found ? found.ten_xa : '';
                }
            } catch (e) {
                console.error(e);
            }
            this.isLoading = false;
        },

        select(ward) {
            this.selectedCode = ward.ma_xa;
            this.search = ward.ten_xa;
            this.open = false;
        },

        handleFocus() {
            this.open = true;
            this.search = '';
        },

        handleClickAway() {
            this.open = false;
            if (this.selectedCode) {
                const found = this.wards.find(w => w.ma_xa == this.selectedCode);
                this.search = found ? found.ten_xa : '';
            } else {
                this.search = '';
            }
        },

        get filteredWards() {
            if (!this.search) return this.wards;
            const lower = this.search.toLowerCase();
            return this.wards.filter(w => w.ten_xa && w.ten_xa.toLowerCase().includes(lower));
        }
    }));
});

document.addEventListener('DOMContentLoaded', function() {
    const provSelect = document.getElementById('thacsi_province_contact');
    if (provSelect) {
        provSelect.addEventListener('change', function() {
            window.dispatchEvent(new CustomEvent('ward-province-change', { detail: this.value }));
        });
    }
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
