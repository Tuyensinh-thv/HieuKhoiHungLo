<?php
$title = 'Kết quả xét tuyển Đại học Liên thông (VLVH) - Trường Đại học Hùng Vương';
include __DIR__ . '/../layouts/header.php';

$statusRaw = $hoSo['trang_thai'] ?? '';
$statusLabel = match ($statusRaw) {
    'ChoDuyet' => 'Chờ xét duyệt',
    'DaDuyet' => 'Đã duyệt',
    'TrungTuyen' => 'TRÚNG TUYỂN',
    'TuChoi' => 'Chưa đạt / Cần sửa',
    default => $statusRaw ?: 'Chờ xét duyệt',
};
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 pb-20 space-y-6">
    <div class="bg-white rounded-3xl border border-emerald-100 shadow-sm overflow-hidden">
        <div style="background: linear-gradient(135deg, #047857 0%, #065f46 100%); color: #ffffff;" class="px-6 py-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span style="background-color: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.3); color: #ffffff;" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border mb-2">
                    <i class="fas fa-layer-group mr-1.5"></i> Hệ vừa làm vừa học • Liên thông
                </span>
                <h1 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white">Tra cứu kết quả xét tuyển Liên thông</h1>
            </div>
            <a href="<?= url('/application/index?tier=lien_thong') ?>" style="background-color: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.35); color: #ffffff;" class="inline-flex items-center justify-center px-4 py-2 border rounded-xl text-xs font-bold transition shrink-0 hover:opacity-90">
                <i class="fas fa-arrow-left mr-2"></i> Về hồ sơ Liên thông
            </a>
        </div>

        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-black text-gray-900 uppercase"><?= htmlspecialchars($user['ho_va_ten'] ?? 'Thí sinh') ?></h2>
                <p class="text-xs text-gray-500 mt-1">
                    Số CCCD: <strong class="font-mono text-gray-800"><?= htmlspecialchars($user['so_cccd'] ?? '') ?></strong>
                    &bull; Đợt TS: <strong class="text-emerald-700"><?= htmlspecialchars($hoSo['ten_dot'] ?? ($activeSession['ten_dot'] ?? 'Liên thông VLVH')) ?></strong>
                </p>
            </div>
            <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                <?= htmlspecialchars($statusLabel) ?>
            </span>
        </div>

        <?php if (empty($hoSo)): ?>
            <div class="p-8 text-center">
                <h3 class="text-base font-bold text-gray-900 mb-2">Bạn chưa nộp hồ sơ Đại học Liên thông</h3>
                <a href="<?= url('/profile/select-program') ?>" class="inline-flex items-center px-5 py-2.5 bg-emerald-700 text-white rounded-xl text-xs font-bold uppercase tracking-wider">
                    Chọn bậc đào tạo
                </a>
            </div>
        <?php else: ?>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] font-bold text-gray-500 uppercase">Ngành đăng ký</span>
                    <p class="text-sm font-black text-gray-900 mt-1"><?= htmlspecialchars($hoSo['ten_nganh'] ?? ($hoSo['ma_nganh_dang_ky'] ?: 'Chưa chọn')) ?></p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-[11px] font-bold text-gray-500 uppercase">Trường đã tốt nghiệp</span>
                    <p class="text-sm font-bold text-gray-900 mt-1"><?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?: 'Chưa cập nhật') ?></p>
                </div>
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
                    <span class="text-[11px] font-bold text-emerald-700 uppercase">Điểm xét tuyển</span>
                    <p class="text-2xl font-black text-emerald-700 mt-1"><?= number_format((float)($hoSo['diem_xet_tuyen'] ?? 0), 2) ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
