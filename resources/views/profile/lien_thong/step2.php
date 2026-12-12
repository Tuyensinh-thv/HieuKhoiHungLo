<?php
$title = "Há»“ sÆ¡ Äáº¡i há»c LiÃªn thÃ´ng - BÆ°á»›c 2: VÄƒn báº±ng & Äiá»ƒm TBCHT";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'ThÃ´ng tin cÃ¡ nhÃ¢n', 'url' => url('/profile/lien-thong/step1')],
    2 => ['title' => 'VÄƒn báº±ng & Äiá»ƒm TBCHT', 'url' => url('/profile/lien-thong/step2')],
    3 => ['title' => 'ÄÃ­nh kÃ¨m minh chá»©ng', 'url' => url('/profile/lien-thong/step3')],
    4 => ['title' => 'NgÃ nh ÄK & HoÃ n táº¥t', 'url' => url('/profile/lien-thong/step4')]
];
$currentStep = 2;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuáº©n ÄH chÃ­nh quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-graduation-cap"></i> Báº¬C ÄÃ€O Táº O Äáº I Há»ŒC LIÃŠN THÃ”NG (VLVH)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">VÄƒn báº±ng tá»‘t nghiá»‡p & Äiá»ƒm káº¿t quáº£ há»c táº­p</h2>
            <p class="text-white/80 text-sm mt-1">BÆ°á»›c 2/4: Khai bÃ¡o báº±ng tá»‘t nghiá»‡p TC/CÄ vÃ  Ä‘iá»ƒm trung bÃ¬nh chung toÃ n khÃ³a (TBCHT)</p>
        </div>

        <!-- Wizard Navigation chuáº©n giao diá»‡n ÄH chÃ­nh quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/lien-thong/step2') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: ThÃ´ng tin vÄƒn báº±ng -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">ThÃ´ng tin vÄƒn báº±ng tá»‘t nghiá»‡p Ä‘Ã£ cÃ³</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Báº­c Ä‘Ã o táº¡o Ä‘Ã£ tá»‘t nghiá»‡p <span class="text-hvu-red">*</span></label>
                            <select name="bac_tot_nghiep" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="cao_dang" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'cao_dang' ? 'selected' : '' ?>>Cao Ä‘áº³ng (CÄ lÃªn ÄH)</option>
                                <option value="trung_cap" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'trung_cap' ? 'selected' : '' ?>>Trung cáº¥p (TC lÃªn ÄH)</option>
                                <option value="dai_hoc" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'dai_hoc' ? 'selected' : '' ?>>Äáº¡i há»c khÃ¡c (VÄƒn báº±ng 2)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">TrÆ°á»ng Ä‘Ã£ tá»‘t nghiá»‡p <span class="text-hvu-red">*</span></label>
                            <input type="text" name="truong_tot_nghiep" required value="<?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?>"
                                   placeholder="VD: TrÆ°á»ng CÄ Y táº¿ PhÃº Thá», CÄ Kinh táº¿..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">NgÃ nh Ä‘Ã£ tá»‘t nghiá»‡p <span class="text-hvu-red">*</span></label>
                            <input type="text" name="nganh_tot_nghiep" required value="<?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?>"
                                   placeholder="VD: Äiá»u dÆ°á»¡ng, Káº¿ toÃ¡n, Tin há»c..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">NÄƒm tá»‘t nghiá»‡p <span class="text-hvu-red">*</span></label>
                            <input type="number" name="nam_tot_nghiep" min="1980" max="<?= date('Y') ?>" required value="<?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? (date('Y') - 1)) ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Há»‡ Ä‘Ã o táº¡o</label>
                            <select name="he_dao_tao" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="ChÃ­nh quy" <?= ($hoSo['he_dao_tao'] ?? '') === 'ChÃ­nh quy' ? 'selected' : '' ?>>ChÃ­nh quy</option>
                                <option value="Vá»«a lÃ m vá»«a há»c" <?= ($hoSo['he_dao_tao'] ?? '') === 'Vá»«a lÃ m vá»«a há»c' ? 'selected' : '' ?>>Vá»«a lÃ m vá»«a há»c</option>
                                <option value="LiÃªn thÃ´ng" <?= ($hoSo['he_dao_tao'] ?? '') === 'LiÃªn thÃ´ng' ? 'selected' : '' ?>>LiÃªn thÃ´ng</option>
                                <option value="Tá»« xa" <?= ($hoSo['he_dao_tao'] ?? '') === 'Tá»« xa' ? 'selected' : '' ?>>Tá»« xa</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Xáº¿p loáº¡i tá»‘t nghiá»‡p</label>
                            <select name="xep_loai_tot_nghiep" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Xuáº¥t sáº¯c" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Xuáº¥t sáº¯c' ? 'selected' : '' ?>>Xuáº¥t sáº¯c</option>
                                <option value="Giá»i" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Giá»i' ? 'selected' : '' ?>>Giá»i</option>
                                <option value="KhÃ¡" <?= ($hoSo['xep_loai_tot_nghiep'] ?? 'KhÃ¡') === 'KhÃ¡' ? 'selected' : '' ?>>KhÃ¡</option>
                                <option value="Trung bÃ¬nh khÃ¡" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Trung bÃ¬nh khÃ¡' ? 'selected' : '' ?>>Trung bÃ¬nh khÃ¡</option>
                                <option value="Trung bÃ¬nh" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Trung bÃ¬nh' ? 'selected' : '' ?>>Trung bÃ¬nh</option>
                            </select>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Äiá»ƒm TBCHT & Æ¯u tiÃªn -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Äiá»ƒm trung bÃ¬nh chung toÃ n khÃ³a (TBCHT) & Æ¯u tiÃªn</h3>
                    </div>

                    <div class="bg-red-50/50 p-6 rounded-2xl border border-red-100 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Thang Ä‘iá»ƒm báº£ng Ä‘iá»ƒm <span class="text-hvu-red">*</span></label>
                                <select name="thang_diem" id="thang_diem_lt" onchange="updateLtScoreHelper()" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                    <option value="10" <?= ($hoSo['thang_diem'] ?? '10') == '10' ? 'selected' : '' ?>>Thang Ä‘iá»ƒm 10 (0.0 - 10.0)</option>
                                    <option value="4" <?= ($hoSo['thang_diem'] ?? '') == '4' ? 'selected' : '' ?>>Thang Ä‘iá»ƒm 4 (GPA 0.0 - 4.0)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äiá»ƒm TBCHT ghi trÃªn báº£ng Ä‘iá»ƒm <span class="text-hvu-red">*</span></label>
                                <input type="number" step="0.01" min="0" name="diem_tbcht" id="diem_tbcht" required value="<?= htmlspecialchars($hoSo['diem_tbcht'] ?? '') ?>"
                                       placeholder="VD: 7.65 (Thang 10) hoáº·c 3.12 (Thang 4)"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Khu vá»±c Æ°u tiÃªn</label>
                            <select name="khu_vuc" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="KV1" <?= ($hoSo['khu_vuc'] ?? 'KV1') === 'KV1' ? 'selected' : '' ?>>KV1 (+0.75 Ä‘iá»ƒm)</option>
                                <option value="KV2_NT" <?= ($hoSo['khu_vuc'] ?? '') === 'KV2_NT' ? 'selected' : '' ?>>KV2 NÃ´ng thÃ´n (+0.5 Ä‘iá»ƒm)</option>
                                <option value="KV2" <?= ($hoSo['khu_vuc'] ?? '') === 'KV2' ? 'selected' : '' ?>>KV2 (+0.25 Ä‘iá»ƒm)</option>
                                <option value="KV3" <?= ($hoSo['khu_vuc'] ?? '') === 'KV3' ? 'selected' : '' ?>>KV3 (0 Ä‘iá»ƒm)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äá»‘i tÆ°á»£ng Æ°u tiÃªn</label>
                            <select name="doi_tuong_uu_tien" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="0" <?= ($hoSo['doi_tuong_uu_tien'] ?? '0') === '0' ? 'selected' : '' ?>>KhÃ´ng thuá»™c Ä‘á»‘i tÆ°á»£ng Æ°u tiÃªn (0Ä‘)</option>
                                <option value="01" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '01' ? 'selected' : '' ?>>Äá»‘i tÆ°á»£ng 01 (+2.0 Ä‘iá»ƒm)</option>
                                <option value="02" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '02' ? 'selected' : '' ?>>Äá»‘i tÆ°á»£ng 02 (+2.0 Ä‘iá»ƒm)</option>
                                <option value="03" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '03' ? 'selected' : '' ?>>Äá»‘i tÆ°á»£ng 03 (+2.0 Ä‘iá»ƒm)</option>
                                <option value="04" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '04' ? 'selected' : '' ?>>Äá»‘i tÆ°á»£ng 04 (+2.0 Ä‘iá»ƒm)</option>
                                <option value="05" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '05' ? 'selected' : '' ?>>Äá»‘i tÆ°á»£ng 05 (+1.0 Ä‘iá»ƒm)</option>
                                <option value="06" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '06' ? 'selected' : '' ?>>Äá»‘i tÆ°á»£ng 06 (+1.0 Ä‘iá»ƒm)</option>
                            </select>
                        </div>
                    </div>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/lien-thong/step1') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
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
function updateLtScoreHelper() {
    const scale = document.getElementById('thang_diem_lt').value;
    const input = document.getElementById('diem_tbcht');
    if (scale === '4') {
        input.max = 4.0;
        input.placeholder = "VD: 3.15";
    } else {
        input.max = 10.0;
        input.placeholder = "VD: 7.65";
    }
}
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
