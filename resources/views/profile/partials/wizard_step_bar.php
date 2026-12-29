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
$totalSteps = count($steps);
$currentStepInfo = $steps[$currentStep] ?? null;
$progressPercent = $totalSteps > 0 ? round(($currentStep / $totalSteps) * 100) : 0;
?>

<!-- Mobile View: Government-style Minimal Progress Card -->
<div class="sm:hidden bg-gray-50/80 px-4 py-3 border-b border-gray-100">
    <div class="flex items-center justify-between gap-2 mb-2">
        <div class="flex items-center gap-2 min-w-0 flex-1">
            <span class="shrink-0 inline-flex items-center justify-center w-6 h-6 rounded-full bg-hvu-red text-white text-xs font-black shadow-sm">
                <?= $currentStep ?>
            </span>
            <span class="text-xs font-bold text-gray-900 truncate">
                <?= htmlspecialchars($currentStepInfo['title'] ?? "Bước $currentStep") ?>
            </span>
        </div>
        <span class="shrink-0 whitespace-nowrap text-[11px] font-mono font-bold text-gray-500">
            <?= $currentStep ?>/<?= $totalSteps ?> (<?= $progressPercent ?>%)
        </span>
    </div>
    <!-- Clean Minimal Progress Track -->
    <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-hvu-red h-1.5 rounded-full transition-all duration-300" style="width: <?= $progressPercent ?>%"></div>
    </div>
</div>

<!-- Desktop/Tablet View: Stepper with Circles & Connector Lines -->
<div class="hidden sm:flex bg-gray-100 px-6 py-4 border-b justify-between items-center text-xs sm:text-sm font-semibold overflow-x-auto">
    <?php 
    $idx = 0;
    foreach ($steps as $stepNum => $stepInfo): 
        $idx++;
        $isCompleted = ($stepNum < $currentStep);
        $isCurrent = ($stepNum == $currentStep);
        $stepUrl = $stepInfo['url'] ?? '#';
        $stepLabel = $stepInfo['title'] ?? "Bước $stepNum";
    ?>
        <?php if ($idx > 1): ?>
            <div class="text-gray-300 mx-2 flex-1 border-t-2 <?= $isCompleted ? 'border-green-400' : 'border-gray-200' ?>"></div>
        <?php endif; ?>

        <?php if ($isCompleted): ?>
            <a href="<?= $stepUrl ?>" class="text-green-600 flex flex-col items-center min-w-fit px-2 hover:text-green-700 transition-colors group">
                <span class="w-8 h-8 rounded-full bg-green-100 group-hover:bg-green-200 flex items-center justify-center mb-1 shadow-sm transition">
                    <svg class="w-4 h-4 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </span>
                <span class="block text-xs"><?= htmlspecialchars($stepLabel) ?></span>
            </a>
        <?php elseif ($isCurrent): ?>
            <div class="text-hvu-red flex flex-col items-center min-w-fit px-2">
                <span class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mb-1 border-2 border-hvu-red shadow-sm text-xs font-bold">
                    <?= $stepNum ?>
                </span>
                <span class="block font-bold text-xs"><?= htmlspecialchars($stepLabel) ?></span>
            </div>
        <?php else: ?>
            <a href="<?= $stepUrl ?>" class="text-gray-400 flex flex-col items-center min-w-fit px-2 hover:text-hvu-red transition-colors">
                <span class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center mb-1 text-xs">
                    <?= $stepNum ?>
                </span>
                <span class="block text-xs"><?= htmlspecialchars($stepLabel) ?></span>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</div>
