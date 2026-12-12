<?php
$title = "Há»“ sÆ¡ Tháº¡c sÄ© - BÆ°á»›c 2: VÄƒn báº±ng Äáº¡i há»c";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'CÃ¡ nhÃ¢n & CÃ´ng tÃ¡c', 'url' => url('/profile/thac-si/step1')],
    2 => ['title' => 'VÄƒn báº±ng ÄH', 'url' => url('/profile/thac-si/step2')],
    3 => ['title' => 'Ngoáº¡i ngá»¯ & Æ¯u tiÃªn', 'url' => url('/profile/thac-si/step3')],
    4 => ['title' => 'ÄÃ­nh kÃ¨m há»“ sÆ¡', 'url' => url('/profile/thac-si/step4')],
    5 => ['title' => 'ChuyÃªn ngÃ nh & HoÃ n táº¥t', 'url' => url('/profile/thac-si/step5')]
];
$currentStep = 2;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuáº©n ÄH chÃ­nh quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-graduation-cap"></i> Báº¬C ÄÃ€O Táº O THáº C SÄ¨ (SAU Äáº I Há»ŒC)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">VÄƒn báº±ng & Káº¿t quáº£ tá»‘t nghiá»‡p Ä‘áº¡i há»c</h2>
            <p class="text-white/80 text-sm mt-1">BÆ°á»›c 2/5: Khai bÃ¡o báº±ng cá»­ nhÃ¢n/ká»¹ sÆ° vÃ  Ä‘iá»ƒm tá»‘t nghiá»‡p (chiáº¿m 70% Ä‘iá»ƒm xÃ©t tuyá»ƒn)</p>
        </div>

        <!-- Wizard Navigation chuáº©n giao diá»‡n ÄH chÃ­nh quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/thac-si/step2') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: ThÃ´ng tin vÄƒn báº±ng -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">ThÃ´ng tin vÄƒn báº±ng tá»‘t nghiá»‡p Ä‘áº¡i há»c</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="truong_tot_nghiep" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">TrÆ°á»ng tá»‘t nghiá»‡p Ä‘áº¡i há»c <span class="text-hvu-red" aria-hidden="true">*</span></label>
                            <input id="truong_tot_nghiep" type="text" name="truong_tot_nghiep" autocomplete="organization" enterkeyhint="next" required value="<?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?>"
                                   placeholder="Nháº­p tÃªn trÆ°á»ng Äáº¡i há»c tá»‘t nghiá»‡p (VD: TrÆ°á»ng Äáº¡i há»c HÃ¹ng VÆ°Æ¡ng...)"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label for="nganh_tot_nghiep" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">NgÃ nh tá»‘t nghiá»‡p Ä‘áº¡i há»c <span class="text-hvu-red" aria-hidden="true">*</span></label>
                            <input id="nganh_tot_nghiep" type="text" name="nganh_tot_nghiep" enterkeyhint="next" required value="<?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?>"
                                   placeholder="VD: CÃ´ng nghá»‡ thÃ´ng tin, SÆ° pháº¡m ToÃ¡n, Quáº£n trá»‹ kinh doanh..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">NÄƒm tá»‘t nghiá»‡p ÄH <span class="text-hvu-red">*</span></label>
                            <input type="number" name="nam_tot_nghiep" min="1970" max="<?= date('Y') ?>" required value="<?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? (date('Y') - 1)) ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Há»‡ Ä‘Ã o táº¡o ÄH <span class="text-hvu-red">*</span></label>
                            <select name="he_dao_tao_dh" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="ChÃ­nh quy" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'ChÃ­nh quy' ? 'selected' : '' ?>>ChÃ­nh quy</option>
                                <option value="Vá»«a lÃ m vá»«a há»c" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Vá»«a lÃ m vá»«a há»c' ? 'selected' : '' ?>>Vá»«a lÃ m vá»«a há»c</option>
                                <option value="LiÃªn thÃ´ng" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'LiÃªn thÃ´ng' ? 'selected' : '' ?>>LiÃªn thÃ´ng</option>
                                <option value="VÄƒn báº±ng 2" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'VÄƒn báº±ng 2' ? 'selected' : '' ?>>VÄƒn báº±ng 2</option>
                                <option value="Tá»« xa" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Tá»« xa' ? 'selected' : '' ?>>Tá»« xa / Trá»±c tuyáº¿n</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Xáº¿p loáº¡i tá»‘t nghiá»‡p ÄH <span class="text-hvu-red">*</span></label>
                            <select name="loai_tot_nghiep" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Xuáº¥t sáº¯c" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Xuáº¥t sáº¯c' ? 'selected' : '' ?>>Xuáº¥t sáº¯c</option>
                                <option value="Giá»i" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Giá»i' ? 'selected' : '' ?>>Giá»i</option>
                                <option value="KhÃ¡" <?= ($hoSo['loai_tot_nghiep'] ?? 'KhÃ¡') === 'KhÃ¡' ? 'selected' : '' ?>>KhÃ¡</option>
                                <option value="Trung bÃ¬nh khÃ¡" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bÃ¬nh khÃ¡' ? 'selected' : '' ?>>Trung bÃ¬nh khÃ¡</option>
                                <option value="Trung bÃ¬nh" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bÃ¬nh' ? 'selected' : '' ?>>Trung bÃ¬nh</option>
                            </select>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Äiá»ƒm tá»‘t nghiá»‡p (Thang 10 & Thang 4) -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Äiá»ƒm tá»‘t nghiá»‡p toÃ n khÃ³a</h3>
                    </div>

                    <div class="bg-red-50/50 p-6 rounded-2xl border border-red-100 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äiá»ƒm TBC toÃ n khÃ³a (Thang 10) <span class="text-hvu-red">*</span></label>
                                <input type="number" step="0.01" min="0" max="10" name="diem_tb_toan_khoa" id="diem_tb_toan_khoa" required value="<?= htmlspecialchars($hoSo['diem_tb_toan_khoa'] ?? '') ?>"
                                       placeholder="VD: 7.85"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äiá»ƒm TBC toÃ n khÃ³a (Thang 4 - náº¿u cÃ³)</label>
                                <input type="number" step="0.01" min="0" max="4" name="diem_tb_thang_4" id="diem_tb_thang_4" value="<?= htmlspecialchars($hoSo['diem_tb_thang_4'] ?? '') ?>"
                                       placeholder="VD: 3.25"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-3 flex items-center">
                            <i class="fas fa-info-circle text-hvu-red mr-1.5"></i> Äiá»ƒm TBC Thang 10 dÃ¹ng Ä‘á»ƒ tÃ­nh Ä‘iá»ƒm xÃ©t tuyá»ƒn (trá»ng sá»‘ 60%). Náº¿u báº£ng Ä‘iá»ƒm chá»‰ cÃ³ Thang 4, vui lÃ²ng nháº­p quy Ä‘á»•i tÆ°Æ¡ng á»©ng hoáº·c liÃªn há»‡ Há»™i Ä‘á»“ng tuyá»ƒn sinh.
                        </p>
                    </div>

                    <!-- PhÃ¢n loáº¡i ngÃ nh dá»± tuyá»ƒn so vá»›i ÄH -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Má»‘i quan há»‡ giá»¯a ngÃ nh tá»‘t nghiá»‡p ÄH vÃ  chuyÃªn ngÃ nh Tháº¡c sÄ© dá»± tuyá»ƒn</label>
                        <select name="loai_nganh_tot_nghiep" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            <option value="nganh_dung" <?= ($hoSo['loai_nganh_tot_nghiep'] ?? 'nganh_dung') === 'nganh_dung' ? 'selected' : '' ?>>ÄÃºng ngÃ nh / NgÃ nh phÃ¹ há»£p (KhÃ´ng cáº§n há»c bá»• sung kiáº¿n thá»©c)</option>
                            <option value="nganh_gan" <?= ($hoSo['loai_nganh_tot_nghiep'] ?? '') === 'nganh_gan' ? 'selected' : '' ?>>NgÃ nh gáº§n (Cáº§n há»c bá»• sung kiáº¿n thá»©c theo quy Ä‘á»‹nh)</option>
                            <option value="nganh_khac" <?= ($hoSo['loai_nganh_tot_nghiep'] ?? '') === 'nganh_khac' ? 'selected' : '' ?>>NgÃ nh khÃ¡c (Cáº§n há»c bá»• sung kiáº¿n thá»©c trÆ°á»›c khi dá»± tuyá»ƒn)</option>
                        </select>
                    </div>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/thac-si/step1') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Quay láº¡i BÆ°á»›c 1
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        LÆ°u vÃ  tiáº¿p tá»¥c BÆ°á»›c 3 <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateScoreHelper() {
    const scale = document.getElementById('thang_diem_dh').value;
    const input = document.getElementById('diem_tot_nghiep_dh');
    if (scale === '4') {
        input.max = 4.0;
        input.placeholder = "VD: 3.25";
    } else if (scale === '10') {
        input.max = 10.0;
        input.placeholder = "VD: 7.85";
    } else {
        input.max = 100.0;
        input.placeholder = "VD: 82.5";
    }
}
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
