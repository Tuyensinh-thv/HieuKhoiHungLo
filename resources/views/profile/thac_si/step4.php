<?php
$title = "Há»“ sÆ¡ Tháº¡c sÄ© - BÆ°á»›c 4: ÄÃ­nh kÃ¨m há»“ sÆ¡ minh chá»©ng";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'CÃ¡ nhÃ¢n & CÃ´ng tÃ¡c', 'url' => url('/profile/thac-si/step1')],
    2 => ['title' => 'VÄƒn báº±ng ÄH', 'url' => url('/profile/thac-si/step2')],
    3 => ['title' => 'Ngoáº¡i ngá»¯ & Æ¯u tiÃªn', 'url' => url('/profile/thac-si/step3')],
    4 => ['title' => 'ÄÃ­nh kÃ¨m há»“ sÆ¡', 'url' => url('/profile/thac-si/step4')],
    5 => ['title' => 'ChuyÃªn ngÃ nh & HoÃ n táº¥t', 'url' => url('/profile/thac-si/step5')]
];
$currentStep = 4;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuáº©n ÄH chÃ­nh quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-folder-open"></i> Báº¬C ÄÃ€O Táº O THáº C SÄ¨ (SAU Äáº I Há»ŒC)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Táº£i lÃªn há»“ sÆ¡ dá»± tuyá»ƒn Tháº¡c sÄ©</h2>
            <p class="text-white/80 text-sm mt-1">BÆ°á»›c 4/5: ÄÃ­nh kÃ¨m báº£n chá»¥p/scan minh chá»©ng há»“ sÆ¡ (Äá»‹nh dáº¡ng JPG, PNG, PDF)</p>
        </div>

        <!-- Wizard Navigation chuáº©n giao diá»‡n ÄH chÃ­nh quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/thac-si/step4') ?>" enctype="multipart/form-data" class="space-y-10">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <!-- File 1: SÆ¡ yáº¿u lÃ½ lá»‹ch -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center font-bold text-base">1</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">SÆ¡ yáº¿u lÃ½ lá»‹ch (máº«u HVU cÃ³ xÃ¡c nháº­n) <span class="text-hvu-red">*</span></h4>
                                <p class="text-xs text-gray-500">ÄÃ£ kÃ½ vÃ  cÃ³ Ä‘Ã³ng dáº¥u cá»§a cÆ¡ quan hoáº·c UBND phÆ°á»ng/xÃ£</p>
                            </div>
                        </div>
                        <input type="file" name="file_so_yeu_ly_lich" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                        <?php if (!empty($hoSo['file_so_yeu_ly_lich'])): ?>
                            <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> ÄÃ£ táº£i lÃªn: 
                                <a href="<?= url('/' . $hoSo['file_so_yeu_ly_lich']) ?>" target="_blank" class="ml-1 underline text-hvu-red">Xem tá»‡p</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 2: Báº±ng tá»‘t nghiá»‡p ÄH -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center font-bold text-base">2</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Báº±ng tá»‘t nghiá»‡p Ä‘áº¡i há»c <span class="text-hvu-red">*</span></h4>
                                <p class="text-xs text-gray-500">Báº£n sao cÃ´ng chá»©ng hoáº·c báº£n gá»‘c chá»¥p rÃµ sá»‘ hiá»‡u báº±ng</p>
                            </div>
                        </div>
                        <input type="file" name="file_bang_dai_hoc" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                        <?php if (!empty($hoSo['file_bang_dai_hoc'])): ?>
                            <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> ÄÃ£ táº£i lÃªn: 
                                <a href="<?= url('/' . $hoSo['file_bang_dai_hoc']) ?>" target="_blank" class="ml-1 underline text-hvu-red">Xem tá»‡p</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 3: Báº£ng Ä‘iá»ƒm ÄH -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center font-bold text-base">3</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Báº£ng Ä‘iá»ƒm Ä‘áº¡i há»c toÃ n khÃ³a <span class="text-hvu-red">*</span></h4>
                                <p class="text-xs text-gray-500">Thá»ƒ hiá»‡n Ä‘iá»ƒm trung bÃ¬nh tá»‘t nghiá»‡p toÃ n khÃ³a</p>
                            </div>
                        </div>
                        <input type="file" name="file_bang_diem_dh" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                        <?php if (!empty($hoSo['file_bang_diem_dh'])): ?>
                            <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> ÄÃ£ táº£i lÃªn: 
                                <a href="<?= url('/' . $hoSo['file_bang_diem_dh']) ?>" target="_blank" class="ml-1 underline text-hvu-red">Xem tá»‡p</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 4: Chá»©ng chá»‰ ngoáº¡i ngá»¯ -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center font-bold text-base">4</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Chá»©ng chá»‰ / Minh chá»©ng Ngoáº¡i ngá»¯</h4>
                                <p class="text-xs text-gray-500">VSTEP B1, IELTS, TOEFL hoáº·c vÄƒn báº±ng Ä‘Æ°á»£c miá»…n ngoáº¡i ngá»¯</p>
                            </div>
                        </div>
                        <input type="file" name="file_chung_chi_nn" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                        <?php if (!empty($hoSo['file_chung_chi_nn'])): ?>
                            <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> ÄÃ£ táº£i lÃªn: 
                                <a href="<?= url('/' . $hoSo['file_chung_chi_nn']) ?>" target="_blank" class="ml-1 underline text-hvu-red">Xem tá»‡p</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 5: CCCD & áº¢nh 3x4 -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition space-y-4">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm mb-1">5. Báº£n chá»¥p CCCD (2 máº·t)</h4>
                            <input type="file" name="file_cccd" accept="image/*,application/pdf"
                                   class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                            <?php if (!empty($hoSo['file_cccd'])): ?>
                                <div class="mt-1.5 text-xs text-emerald-700 font-medium"><a href="<?= url('/' . $hoSo['file_cccd']) ?>" target="_blank" class="underline text-hvu-red">Xem CCCD Ä‘Ã£ táº£i</a></div>
                            <?php endif; ?>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <h4 class="font-bold text-gray-900 text-sm mb-1">áº¢nh tháº» 3x4</h4>
                            <input type="file" name="file_anh_3x4" accept="image/*"
                                   class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                            <?php if (!empty($hoSo['file_anh_3x4'])): ?>
                                <div class="mt-1.5 text-xs text-emerald-700 font-medium"><a href="<?= url('/' . $hoSo['file_anh_3x4']) ?>" target="_blank" class="underline text-hvu-red">Xem áº£nh 3x4 Ä‘Ã£ táº£i</a></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- File 6: Minh chá»©ng Æ°u tiÃªn & QÄ cá»­ Ä‘i há»c / ÄÆ¡n BSKT -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition space-y-4">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm mb-1">6. Minh chá»©ng Æ°u tiÃªn / QÄ cá»­ Ä‘i há»c</h4>
                            <input type="file" name="file_giay_uu_tien" accept="image/*,application/pdf"
                                   class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                            <?php if (!empty($hoSo['file_giay_uu_tien'])): ?>
                                <div class="mt-1.5 text-xs text-emerald-700 font-medium"><a href="<?= url('/' . $hoSo['file_giay_uu_tien']) ?>" target="_blank" class="underline text-hvu-red">Xem giáº¥y Æ°u tiÃªn</a></div>
                            <?php endif; ?>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <h4 class="font-bold text-gray-900 text-sm mb-1">ÄÆ¡n há»c BSKT / QÄ cá»­ Ä‘i há»c (náº¿u cÃ³)</h4>
                            <input type="file" name="file_don_bskt" accept="image/*,application/pdf"
                                   class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                            <?php if (!empty($hoSo['file_don_bskt'])): ?>
                                <div class="mt-1.5 text-xs text-emerald-700 font-medium"><a href="<?= url('/' . $hoSo['file_don_bskt']) ?>" target="_blank" class="underline text-hvu-red">Xem tá»‡p BSKT</a></div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/thac-si/step3') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Quay láº¡i BÆ°á»›c 3
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        LÆ°u vÃ  tiáº¿p tá»¥c BÆ°á»›c 5 <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
