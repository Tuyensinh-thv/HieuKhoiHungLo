<?php
$title = "Há»“ sÆ¡ Tháº¡c sÄ© - BÆ°á»›c 5: ChuyÃªn ngÃ nh & HoÃ n táº¥t";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'CÃ¡ nhÃ¢n & CÃ´ng tÃ¡c', 'url' => url('/profile/thac-si/step1')],
    2 => ['title' => 'VÄƒn báº±ng ÄH', 'url' => url('/profile/thac-si/step2')],
    3 => ['title' => 'Ngoáº¡i ngá»¯ & Æ¯u tiÃªn', 'url' => url('/profile/thac-si/step3')],
    4 => ['title' => 'ÄÃ­nh kÃ¨m há»“ sÆ¡', 'url' => url('/profile/thac-si/step4')],
    5 => ['title' => 'ChuyÃªn ngÃ nh & HoÃ n táº¥t', 'url' => url('/profile/thac-si/step5')]
];
$currentStep = 5;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuáº©n ÄH chÃ­nh quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-check-double"></i> Báº¬C ÄÃ€O Táº O THáº C SÄ¨ (SAU Äáº I Há»ŒC)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">ÄÄƒng kÃ½ chuyÃªn ngÃ nh & HoÃ n táº¥t há»“ sÆ¡</h2>
            <p class="text-white/80 text-sm mt-1">BÆ°á»›c 5/5: Lá»±a chá»n chuyÃªn ngÃ nh dá»± tuyá»ƒn Tháº¡c sÄ© vÃ  xÃ¡c nháº­n ná»™p há»“ sÆ¡ xÃ©t tuyá»ƒn</p>
        </div>

        <!-- Wizard Navigation chuáº©n giao diá»‡n ÄH chÃ­nh quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">

            <?php if (!empty($_SESSION['flash_success'])): ?>
                <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-900 text-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-xl text-green-600"></i>
                        <span class="font-bold"><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800"><i class="fas fa-times"></i></button>
                </div>
                <?php unset($_SESSION['flash_success']); ?>
            <?php endif; ?>

            <form method="POST" action="<?= url('/profile/thac-si/step5') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: Chá»n ChuyÃªn ngÃ nh Tháº¡c sÄ© -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Chá»n Ä‘á»£t tuyá»ƒn sinh & ChuyÃªn ngÃ nh Ä‘Ã o táº¡o</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äá»£t tuyá»ƒn sinh Tháº¡c sÄ© <span class="text-hvu-red">*</span></label>
                            <select name="dot_tuyen_sinh_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <?php if (!empty($dotList)): ?>
                                    <?php foreach ($dotList as $dot): ?>
                                        <option value="<?= $dot['id'] ?>" <?= ($hoSo['dot_tuyen_sinh_id'] ?? '') == $dot['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dot['ten_dot']) ?> (<?= $dot['nam_tuyen_sinh'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">Tuyá»ƒn sinh Sau Ä‘áº¡i há»c nÄƒm <?= date('Y') ?></option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">ChuyÃªn ngÃ nh Tháº¡c sÄ© dá»± tuyá»ƒn <span class="text-hvu-red">*</span></label>
                            <select name="chuyen_nganh_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="">-- Chá»n chuyÃªn ngÃ nh --</option>
                                <?php foreach ($chuyenNganhList as $cn): ?>
                                    <option value="<?= $cn['id'] ?>" <?= ($hoSo['chuyen_nganh_id'] ?? '') == $cn['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cn['ten_chuyen_nganh']) ?> (MÃ£: <?= htmlspecialchars($cn['ma_chuyen_nganh']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: TÃ³m táº¯t Ä‘iá»ƒm xÃ©t tuyá»ƒn dá»± kiáº¿n -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">TÃ³m táº¯t káº¿t quáº£ xÃ©t tuyá»ƒn dá»± kiáº¿n</h3>
                    </div>

                    <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-100 rounded-2xl p-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                            <div class="bg-white p-4 rounded-xl shadow-sm border border-red-50">
                                <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">MÃ´n chuyÃªn mÃ´n (70%)</span>
                                <span class="text-2xl font-black text-hvu-red mt-1 block">
                                    <?= number_format($hoSo['diem_chuyen_mon'] ?? 0, 2) ?>
                                </span>
                                <span class="text-[10px] text-gray-400">Quy Ä‘á»•i tá»« TN ÄH</span>
                            </div>

                            <div class="bg-white p-4 rounded-xl shadow-sm border border-red-50">
                                <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Ngoáº¡i ngá»¯ (30%)</span>
                                <span class="text-2xl font-black text-blue-600 mt-1 block">
                                    <?= number_format($hoSo['diem_ngoai_ngu'] ?? 0, 2) ?>
                                </span>
                                <span class="text-[10px] text-gray-400"><?= !empty($hoSo['dien_mien_ngoai_ngu']) ? 'Diá»‡n miá»…n (10Ä‘)' : ($hoSo['loai_chung_chi_nn'] ?: 'B1/VSTEP') ?></span>
                            </div>

                            <div class="bg-white p-4 rounded-xl shadow-sm border border-red-50">
                                <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Äiá»ƒm Æ°u tiÃªn</span>
                                <span class="text-2xl font-black text-emerald-600 mt-1 block">
                                    +<?= number_format($hoSo['diem_uu_tien'] ?? 0, 1) ?>
                                </span>
                                <span class="text-[10px] text-gray-400">ChÃ­nh sÃ¡ch Æ°u tiÃªn</span>
                            </div>

                            <div class="bg-white p-4 rounded-xl shadow-sm border-2 border-hvu-red">
                                <span class="text-[11px] font-bold text-hvu-red uppercase tracking-wider block">Tá»•ng Ä‘iá»ƒm xÃ©t tuyá»ƒn</span>
                                <span class="text-3xl font-black text-hvu-red mt-1 block">
                                    <?= number_format($hoSo['tong_diem_xet_tuyen'] ?? 0, 2) ?>
                                </span>
                                <span class="text-[10px] text-gray-500 font-bold">Thang Ä‘iá»ƒm 10</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-dashed border-red-200 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-600">
                            <span><i class="fas fa-calculator mr-1 text-hvu-red"></i> <strong>CÃ´ng thá»©c:</strong> Tá»•ng Ä‘iá»ƒm = (MÃ´n chuyÃªn mÃ´n x 0.7) + (Ngoáº¡i ngá»¯ x 0.3) + Äiá»ƒm Æ°u tiÃªn</span>
                            <span class="mt-2 sm:mt-0 font-bold text-gray-800">Tráº¡ng thÃ¡i há»“ sÆ¡: <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full font-black"><?= htmlspecialchars($hoSo['trang_thai'] ?? 'Chá» duyá»‡t') ?></span></span>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 3: In biá»ƒu máº«u há»“ sÆ¡ A4 chuáº©n HVU -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">3</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">In biá»ƒu máº«u há»“ sÆ¡ dá»± tuyá»ƒn (Chuáº©n HVU)</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="<?= url('/profile/thac-si/print-don') ?>" target="_blank"
                           class="flex items-center justify-between p-5 bg-gray-50 hover:bg-red-50 border-2 border-gray-200 hover:border-hvu-red rounded-2xl transition group">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center text-xl mr-4 group-hover:scale-110 transition">
                                    <i class="fas fa-file-contract"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-sm group-hover:text-hvu-red">1. ÄÆ¡n Ä‘Äƒng kÃ½ dá»± tuyá»ƒn Tháº¡c sÄ©</h4>
                                    <p class="text-xs text-gray-500 mt-0.5">Biá»ƒu máº«u khá»• A4 in ná»™p kÃ¨m há»“ sÆ¡</p>
                                </div>
                            </div>
                            <i class="fas fa-print text-gray-400 group-hover:text-hvu-red text-lg"></i>
                        </a>

                        <a href="<?= url('/profile/thac-si/print-ly-lich') ?>" target="_blank"
                           class="flex items-center justify-between p-5 bg-gray-50 hover:bg-red-50 border-2 border-gray-200 hover:border-hvu-red rounded-2xl transition group">
                            <div class="flex items-center">
                                <div class="w-12 h-12 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center text-xl mr-4 group-hover:scale-110 transition">
                                    <i class="fas fa-file-signature"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-sm group-hover:text-hvu-red">2. SÆ¡ yáº¿u lÃ½ lá»‹ch thÃ­ sinh dá»± tuyá»ƒn</h4>
                                    <p class="text-xs text-gray-500 mt-0.5">Máº«u SÆ¡ yáº¿u lÃ½ lá»‹ch chuáº©n HVU Ä‘á»ƒ xin xÃ¡c nháº­n</p>
                                </div>
                            </div>
                            <i class="fas fa-print text-gray-400 group-hover:text-hvu-red text-lg"></i>
                        </a>
                    </div>
                </section>

                <!-- Cam káº¿t & HoÃ n táº¥t -->
                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200">
                    <label class="flex items-start text-xs text-gray-700 leading-relaxed cursor-pointer">
                        <input type="checkbox" required class="w-5 h-5 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3 mt-0.5">
                        <span>
                            TÃ´i cam Ä‘oan nhá»¯ng lá»i khai trong há»“ sÆ¡ tuyá»ƒn sinh lÃ  Ä‘Ãºng sá»± tháº­t. Náº¿u cÃ³ sai sÃ³t, tÃ´i xin hoÃ n toÃ n chá»‹u trÃ¡ch nhiá»‡m trÆ°á»›c Há»™i Ä‘á»“ng tuyá»ƒn sinh vÃ  quy Ä‘á»‹nh cá»§a phÃ¡p luáº­t.
                        </span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/thac-si/step4') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Quay láº¡i BÆ°á»›c 4
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-10 py-4 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        <i class="fas fa-paper-plane mr-2"></i> XÃ¡c nháº­n & Ná»™p há»“ sÆ¡ Tháº¡c sÄ©
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
