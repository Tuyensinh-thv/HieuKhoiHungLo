<?php
/**
 * Shared Wizard Step Bar Component for Multi-Tier Admissions
 * Usage:
 * $tier = 'thac_si' | 'lien_thong' | 'chinh_quy';
 * $currentStep = 1..5;
 * $steps = [
 *     1 => ['title' => 'Cá nhân', 'url' => url('/profile/thac-si/step1')],
 *     ...
 * ];
 */
?>
<div class="bg-gray-100 px-3 sm:px-6 py-3 sm:py-4 border-b flex justify-between items-center text-[10px] sm:text-sm font-semibold overflow-x-auto">
    <?php 
    $totalSteps = count($steps);
    $idx = 0;
    foreach ($steps as $stepNum => $stepInfo): 
        $idx++;
        $isCompleted = ($stepNum < $currentStep);
        $isCurrent = ($stepNum == $currentStep);
        $stepUrl = $stepInfo['url'] ?? '#';
        $stepLabel = $stepInfo['title'] ?? "Bước $stepNum";
    ?>
        <?php if ($idx > 1): ?>
            <div class="text-gray-300 mx-2 flex-1 border-t-2 <?= $isCompleted ? 'border-green-300' : 'border-gray-200' ?>"></div>
        <?php endif; ?>

        <?php if ($isCompleted): ?>
            <a href="<?= $stepUrl ?>" class="text-green-600 flex flex-col items-center min-w-fit px-2 hover:text-green-700 transition-colors">
                <span class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mb-1 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
                <span class="hidden sm:block"><?= htmlspecialchars($stepLabel) ?></span>
            </a>
        <?php elseif ($isCurrent): ?>
            <div class="text-hvu-red flex flex-col items-center min-w-fit px-2">
                <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mb-1 border-2 border-hvu-red shadow-sm">
                    <?= $stepNum ?>
                </span>
                <span class="hidden sm:block font-bold"><?= htmlspecialchars($stepLabel) ?></span>
            </div>
        <?php else: ?>
            <a href="<?= $stepUrl ?>" class="text-gray-400 flex flex-col items-center min-w-fit px-2 hover:text-hvu-red transition-colors">
                <span class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center mb-1">
                    <?= $stepNum ?>
                </span>
                <span class="hidden sm:block"><?= htmlspecialchars($stepLabel) ?></span>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
