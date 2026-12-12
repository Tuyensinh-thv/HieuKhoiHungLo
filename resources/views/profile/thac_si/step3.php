<?php
$title = "Há»“ sÆ¡ Tháº¡c sÄ© - BÆ°á»›c 3: Ngoáº¡i ngá»¯ & Äá»‘i tÆ°á»£ng Æ°u tiÃªn";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'CÃ¡ nhÃ¢n & CÃ´ng tÃ¡c', 'url' => url('/profile/thac-si/step1')],
    2 => ['title' => 'VÄƒn báº±ng ÄH', 'url' => url('/profile/thac-si/step2')],
    3 => ['title' => 'Ngoáº¡i ngá»¯ & Æ¯u tiÃªn', 'url' => url('/profile/thac-si/step3')],
    4 => ['title' => 'ÄÃ­nh kÃ¨m há»“ sÆ¡', 'url' => url('/profile/thac-si/step4')],
    5 => ['title' => 'ChuyÃªn ngÃ nh & HoÃ n táº¥t', 'url' => url('/profile/thac-si/step5')]
];
$currentStep = 3;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuáº©n ÄH chÃ­nh quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-language"></i> Báº¬C ÄÃ€O Táº O THáº C SÄ¨ (SAU Äáº I Há»ŒC)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">TrÃ¬nh Ä‘á»™ ngoáº¡i ngá»¯ & Cháº¿ Ä‘á»™ Æ°u tiÃªn xÃ©t tuyá»ƒn</h2>
            <p class="text-white/80 text-sm mt-1">BÆ°á»›c 3/5: Chuáº©n ngoáº¡i ngá»¯ Ä‘áº§u vÃ o B1/VSTEP (chiáº¿m 30% Ä‘iá»ƒm xÃ©t tuyá»ƒn) & Äá»‘i tÆ°á»£ng Æ°u tiÃªn</p>
        </div>

        <!-- Wizard Navigation chuáº©n giao diá»‡n ÄH chÃ­nh quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/thac-si/step3') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: NÄƒng lá»±c Ngoáº¡i ngá»¯ -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">NÄƒng lá»±c Ngoáº¡i ngá»¯ (Chiáº¿m 30% tá»•ng Ä‘iá»ƒm xÃ©t tuyá»ƒn)</h3>
                    </div>

                    <div class="bg-red-50/50 p-6 rounded-2xl border border-red-100 mb-6 space-y-4">
                        <label class="flex items-center text-sm text-gray-800 font-bold cursor-pointer">
                            <input type="checkbox" name="dien_mien_ngoai_ngu" value="1" id="dien_mien_ngoai_ngu"
                                   <?= !empty($hoSo['dien_mien_ngoai_ngu']) ? 'checked' : '' ?>
                                   onchange="toggleForeignLanguageSection()"
                                   class="w-5 h-5 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span>TÃ´i thuá»™c diá»‡n MIá»„N thi / MIá»„N xÃ©t ngoáº¡i ngá»¯ (CÃ³ báº±ng ÄH chuyÃªn ngÃ nh ngoáº¡i ngá»¯, báº±ng ÄH á»Ÿ nÆ°á»›c ngoÃ i...)</span>
                        </label>
                        <div id="exempt_reason_box" class="<?= !empty($hoSo['dien_mien_ngoai_ngu']) ? '' : 'hidden' ?>">
                            <input type="text" name="ly_do_mien_ngoai_ngu" value="<?= htmlspecialchars($hoSo['ly_do_mien_ngoai_ngu'] ?? '') ?>"
                                   placeholder="Ghi rÃµ lÃ½ do miá»…n (VD: Tá»‘t nghiá»‡p ÄH ngÃ nh NgÃ´n ngá»¯ Anh, Báº±ng ÄH há»c táº¡i nÆ°á»›c ngoÃ i...)"
                                   class="w-full px-4 py-2.5 bg-white border border-red-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div id="foreign_lang_details" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Loáº¡i chá»©ng chá»‰ / VÄƒn báº±ng ngoáº¡i ngá»¯</label>
                                <select name="loai_chung_chi_nn" id="loai_chung_chi_nn" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                    <option value="">-- ChÆ°a cÃ³ chá»©ng chá»‰ --</option>
                                    <option value="VSTEP" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'VSTEP' ? 'selected' : '' ?>>VSTEP (Khung 6 báº­c VN)</option>
                                    <option value="IELTS" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'IELTS' ? 'selected' : '' ?>>IELTS Academic</option>
                                    <option value="TOEFL iBT" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'TOEFL iBT' ? 'selected' : '' ?>>TOEFL iBT</option>
                                    <option value="TOEIC" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'TOEIC' ? 'selected' : '' ?>>TOEIC (4 ká»¹ nÄƒng / 2 ká»¹ nÄƒng)</option>
                                    <option value="B1 Khung ChÃ¢u Ã‚u" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'B1 Khung ChÃ¢u Ã‚u' ? 'selected' : '' ?>>B1 Khung ChÃ¢u Ã‚u (CEFR)</option>
                                    <option value="Báº±ng ÄH Ngoáº¡i ngá»¯" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'Báº±ng ÄH Ngoáº¡i ngá»¯' ? 'selected' : '' ?>>Báº±ng cá»­ nhÃ¢n ngÃ nh Ngoáº¡i ngá»¯</option>
                                    <option value="KhÃ¡c" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'KhÃ¡c' ? 'selected' : '' ?>>KhÃ¡c</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Äiá»ƒm / Báº­c Ä‘áº¡t Ä‘Æ°á»£c</label>
                                <input type="text" name="diem_chung_chi_nn" value="<?= htmlspecialchars($hoSo['diem_chung_chi_nn'] ?? '') ?>"
                                       placeholder="VD: 6.0, Báº­c 3 (B1), 550..."
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">NgÃ y cáº¥p chá»©ng chá»‰</label>
                                <input type="date" name="ngay_cap_chung_chi" value="<?= htmlspecialchars($hoSo['ngay_cap_chung_chi'] ?? '') ?>"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200">
                            <label class="flex items-center text-sm text-blue-900 font-semibold cursor-pointer">
                                <input type="checkbox" name="dang_ky_thi_b1" value="1"
                                       <?= !empty($hoSo['dang_ky_thi_b1']) ? 'checked' : '' ?>
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mr-3">
                                <span>ChÆ°a cÃ³ chá»©ng chá»‰ â€” ÄÄƒng kÃ½ dá»± thi ÄÃ¡nh giÃ¡ nÄƒng lá»±c Tiáº¿ng Anh báº­c B1 táº¡i TrÆ°á»ng Äáº¡i há»c HÃ¹ng VÆ°Æ¡ng</span>
                            </label>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Cháº¿ Ä‘á»™ Æ¯u tiÃªn -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Äá»‘i tÆ°á»£ng Æ°u tiÃªn xÃ©t tuyá»ƒn sau Ä‘áº¡i há»c</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_kv1_2nam" value="1" <?= !empty($hoSo['uu_tien_kv1_2nam']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">CÃ³ thá»i gian cÃ´ng tÃ¡c liÃªn tá»¥c tá»« 2 nÄƒm trá»Ÿ lÃªn táº¡i KV1</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_thuong_binh" value="1" <?= !empty($hoSo['uu_tien_thuong_binh']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">ThÆ°Æ¡ng binh, ngÆ°á»i hÆ°á»Ÿng chÃ­nh sÃ¡ch nhÆ° thÆ°Æ¡ng binh</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_con_liet_si" value="1" <?= !empty($hoSo['uu_tien_con_liet_si']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Con liá»‡t sÄ©</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_anh_hung" value="1" <?= !empty($hoSo['uu_tien_anh_hung']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Anh hÃ¹ng lá»±c lÆ°á»£ng vÅ© trang, Anh hÃ¹ng lao Ä‘á»™ng</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_dan_toc_kv1" value="1" <?= !empty($hoSo['uu_tien_dan_toc_kv1']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">NgÆ°á»i dÃ¢n tá»™c thiá»ƒu sá»‘ cÃ³ HKTT tá»« 2 nÄƒm trá»Ÿ lÃªn táº¡i KV1</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_chat_doc_da_cam" value="1" <?= !empty($hoSo['uu_tien_chat_doc_da_cam']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Con Ä‘áº» cá»§a ngÆ°á»i bá»‹ nhiá»…m cháº¥t Ä‘á»™c mÃ u da cam</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-3">
                        * LÆ°u Ã½: ThÃ­ sinh thuá»™c Ä‘á»‘i tÆ°á»£ng Æ°u tiÃªn cáº§n chuáº©n bá»‹ giáº¥y tá» minh chá»©ng Ä‘á»ƒ Ä‘Ã­nh kÃ¨m á»Ÿ BÆ°á»›c 4.
                    </p>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/thac-si/step2') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Quay láº¡i BÆ°á»›c 2
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        LÆ°u vÃ  tiáº¿p tá»¥c BÆ°á»›c 4 <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleForeignLanguageSection() {
    const isExempt = document.getElementById('dien_mien_ngoai_ngu').checked;
    const details = document.getElementById('foreign_lang_details');
    const reasonBox = document.getElementById('exempt_reason_box');
    if (reasonBox) reasonBox.classList.toggle('hidden', !isExempt);
    if (isExempt) {
        details.classList.add('opacity-40', 'pointer-events-none');
    } else {
        details.classList.remove('opacity-40', 'pointer-events-none');
    }
}
document.addEventListener('DOMContentLoaded', toggleForeignLanguageSection);
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
