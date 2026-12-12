<?php
$title = "Há»“ sÆ¡ Äáº¡i há»c LiÃªn thÃ´ng - BÆ°á»›c 1: ThÃ´ng tin cÃ¡ nhÃ¢n";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'ThÃ´ng tin cÃ¡ nhÃ¢n', 'url' => url('/profile/lien-thong/step1')],
    2 => ['title' => 'VÄƒn báº±ng & Äiá»ƒm TBCHT', 'url' => url('/profile/lien-thong/step2')],
    3 => ['title' => 'ÄÃ­nh kÃ¨m minh chá»©ng', 'url' => url('/profile/lien-thong/step3')],
    4 => ['title' => 'NgÃ nh ÄK & HoÃ n táº¥t', 'url' => url('/profile/lien-thong/step4')]
];
$currentStep = 1;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuáº©n ÄH chÃ­nh quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-layer-group"></i> Báº¬C ÄÃ€O Táº O Äáº I Há»ŒC LIÃŠN THÃ”NG (VLVH)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Há»“ sÆ¡ tuyá»ƒn sinh Äáº¡i há»c LiÃªn thÃ´ng</h2>
            <p class="text-white/80 text-sm mt-1">BÆ°á»›c 1/4: Cáº­p nháº­t thÃ´ng tin cÃ¡ nhÃ¢n vÃ  Ä‘á»‹a chá»‰ liÃªn láº¡c</p>
        </div>

        <!-- Wizard Navigation chuáº©n giao diá»‡n ÄH chÃ­nh quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/lien-thong/step1') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: CÃ¡ nhÃ¢n cÆ¡ báº£n -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">ThÃ´ng tin nhÃ¢n thÃ¢n cÆ¡ báº£n</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Há» vÃ  tÃªn <span class="text-hvu-red">*</span></label>
                            <input type="text" name="fullname" required value="<?= htmlspecialchars($user['ho_va_ten'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">NgÃ y sinh <span class="text-hvu-red">*</span></label>
                            <input type="date" name="ngay_sinh" required value="<?= htmlspecialchars($user['ngay_sinh'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Giá»›i tÃ­nh <span class="text-hvu-red">*</span></label>
                            <select name="gioi_tinh" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Nam" <?= ($user['gioi_tinh'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                                <option value="Ná»¯" <?= ($user['gioi_tinh'] ?? '') === 'Ná»¯' ? 'selected' : '' ?>>Ná»¯</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">DÃ¢n tá»™c <span class="text-hvu-red">*</span></label>
                            <input type="text" name="dan_toc" required value="<?= htmlspecialchars($user['dan_toc'] ?? 'Kinh') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">TÃ´n giÃ¡o</label>
                            <input type="text" name="ton_giao" value="<?= htmlspecialchars($user['ton_giao'] ?? 'KhÃ´ng') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">NÆ¡i sinh (Tá»‰nh/ThÃ nh phá»‘)</label>
                            <input type="text" name="noi_sinh" value="<?= htmlspecialchars($user['noi_sinh'] ?? '') ?>"
                                   placeholder="Tá»‰nh/ThÃ nh phá»‘"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Äá»‹nh danh & LiÃªn há»‡ -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">CÄƒn cÆ°á»›c cÃ´ng dÃ¢n & ThÃ´ng tin liÃªn láº¡c</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Sá»‘ CCCD / CMND <span class="text-hvu-red">*</span></label>
                            <input type="text" readonly value="<?= htmlspecialchars($user['so_cccd'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm font-mono font-bold text-gray-600 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Sá»‘ Ä‘iá»‡n thoáº¡i liÃªn há»‡ <span class="text-hvu-red">*</span></label>
                            <input type="tel" name="phone" required value="<?= htmlspecialchars($user['dien_thoai'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email nháº­n thÃ´ng bÃ¡o <span class="text-hvu-red">*</span></label>
                            <input type="email" name="email" required value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äá»‹a chá»‰ há»™ kháº©u thÆ°á»ng trÃº</label>
                        <input type="text" name="ho_khau_thuong_tru" value="<?= htmlspecialchars($hoSo['ho_khau_thuong_tru'] ?? ($user['dia_chi_thuong_tru'] ?? '')) ?>"
                               placeholder="Sá»‘ nhÃ , thÃ´n/Ä‘Æ°á»ng, xÃ£/phÆ°á»ng, quáº­n/huyá»‡n, tá»‰nh/thÃ nh phá»‘"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                    </div>

                    <div class="mt-6">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äá»‹a chá»‰ nháº­n giáº¥y bÃ¡o trÃºng tuyá»ƒn <span class="text-hvu-red">*</span></label>
                        <input type="text" name="dia_chi_lien_he" required value="<?= htmlspecialchars($hoSo['dia_chi_lien_he'] ?? ($user['dia_chi_nhan_giay_bao'] ?? '')) ?>"
                               placeholder="Äá»‹a chá»‰ chi tiáº¿t Ä‘á»ƒ chuyá»ƒn phÃ¡t nhanh giáº¥y bÃ¡o nháº­p há»c"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 3: ÄÆ¡n vá»‹ cÃ´ng tÃ¡c (náº¿u cÃ³) -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">3</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">CÆ¡ quan / ÄÆ¡n vá»‹ cÃ´ng tÃ¡c hiá»‡n táº¡i</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">TÃªn cÆ¡ quan / ÄÆ¡n vá»‹ cÃ´ng tÃ¡c</label>
                            <input type="text" name="co_quan_cong_tac" value="<?= htmlspecialchars($hoSo['co_quan_cong_tac'] ?? '') ?>"
                                   placeholder="Doanh nghiá»‡p, trÆ°á»ng há»c, bá»‡nh viá»‡n, cÆ¡ quan nhÃ  nÆ°á»›c..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äá»‹a chá»‰ cÆ¡ quan</label>
                            <input type="text" name="dia_chi_co_quan" value="<?= htmlspecialchars($hoSo['dia_chi_co_quan'] ?? '') ?>"
                                   placeholder="Äá»‹a chá»‰ cÆ¡ quan nÆ¡i Ä‘ang lÃ m viá»‡c"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/select-program') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Chá»n báº­c há»c khÃ¡c
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        LÆ°u vÃ  tiáº¿p tá»¥c BÆ°á»›c 2 <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
