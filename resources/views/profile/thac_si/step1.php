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
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nguyên quán</label>
                            <input type="text" name="nguyen_quan" value="<?= htmlspecialchars($hoSo['nguyen_quan'] ?? '') ?>"
                                   placeholder="Xã/Phường, Tỉnh/TP nguyên quán"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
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

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Hộ khẩu thường trú</label>
                            <input type="text" name="dia_chi_thuong_tru" value="<?= htmlspecialchars($user['dia_chi_thuong_tru'] ?? '') ?>"
                                   placeholder="Số nhà, đường/thôn, xã/phường, tỉnh/thành phố"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Chỗ ở hiện nay</label>
                            <input type="text" name="cho_o_hien_nay" value="<?= htmlspecialchars($hoSo['cho_o_hien_nay'] ?? ($user['dia_chi_thuong_tru'] ?? '')) ?>"
                                   placeholder="Để trống nếu giống hộ khẩu thường trú"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Địa chỉ liên hệ / Gửi giấy báo trúng tuyển <span class="text-hvu-red">*</span></label>
                        <input type="text" name="dia_chi_lien_he" required value="<?= htmlspecialchars($hoSo['dia_chi_lien_he'] ?? ($user['dia_chi_thuong_tru'] ?? '')) ?>"
                               placeholder="Địa chỉ chính xác để Nhà trường chuyển phát nhanh giấy báo nhập học"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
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

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
