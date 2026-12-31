<?php
$title = 'Kết quả xét tuyển Thạc sĩ (Sau đại học) - Trường Đại học Hùng Vương';
include __DIR__ . '/../layouts/header.php';

$statusRaw = $hoSo['trang_thai'] ?? '';
$statusMap = [
    'ChoDuyet' => ['label' => 'Chờ xét duyệt', 'cls' => 'bg-blue-100 text-blue-800 border-blue-200'],
    'DaDuyet' => ['label' => 'Hồ sơ hợp lệ (Đã duyệt)', 'cls' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
    'TrungTuyen' => ['label' => 'CHÚC MỪNG TRÚNG TUYỂN', 'cls' => 'bg-emerald-600 text-white border-emerald-600'],
    'TuChoi' => ['label' => 'Hồ sơ chưa đạt / Cần bổ sung', 'cls' => 'bg-red-100 text-red-800 border-red-200'],
];
$statusMeta = $statusMap[$statusRaw] ?? ['label' => $statusRaw ?: 'Chờ xét duyệt', 'cls' => 'bg-slate-100 text-slate-800 border-slate-200'];
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 pb-20 space-y-6">
    <!-- Top Banner -->
    <div class="bg-white rounded-3xl border border-blue-100 shadow-sm overflow-hidden">
        <div style="background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%); color: #ffffff;" class="px-6 py-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span style="background-color: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.3); color: #ffffff;" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border mb-2">
                    <i class="fas fa-user-graduate mr-1.5"></i> Sau đại học • Tuyển sinh Thạc sĩ
                </span>
                <h1 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-white">Tra cứu kết quả xét tuyển Thạc sĩ</h1>
            </div>
            <a href="<?= url('/application/index?tier=thac_si') ?>" style="background-color: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.35); color: #ffffff;" class="inline-flex items-center justify-center px-4 py-2 border rounded-xl text-xs font-bold transition shrink-0 hover:opacity-90">
                <i class="fas fa-arrow-left mr-2"></i> Về hồ sơ Thạc sĩ
            </a>
        </div>

        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-black text-gray-900 uppercase"><?= htmlspecialchars($user['ho_va_ten'] ?? 'Ứng viên') ?></h2>
                <p class="text-xs text-gray-500 mt-1">
                    Số CCCD: <strong class="font-mono text-gray-800"><?= htmlspecialchars($user['so_cccd'] ?? '') ?></strong>
                    &bull; Đợt TS: <strong class="text-blue-700"><?= htmlspecialchars($hoSo['ten_dot'] ?? ($activeSession['ten_dot'] ?? 'Thạc sĩ năm 2027')) ?></strong>
                </p>
            </div>
            <span class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-black border <?= $statusMeta['cls'] ?>">
                <?= htmlspecialchars($statusMeta['label']) ?>
            </span>
        </div>

        <?php if (empty($hoSo)): ?>
            <div class="p-8 sm:p-12 text-center">
                <div class="w-16 h-16 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Bạn chưa tạo hồ sơ dự tuyển Thạc sĩ</h3>
                <p class="text-xs sm:text-sm text-gray-500 mb-5">Vui lòng hoàn thiện các bước khai báo hồ sơ Thạc sĩ để Hội đồng tuyển sinh tiếp nhận xét duyệt.</p>
                <a href="<?= url('/profile/thac-si/step1') ?>" class="inline-flex items-center px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition">
                    Đăng ký hồ sơ Thạc sĩ ngay
                </a>
            </div>
        <?php else: ?>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] font-bold text-gray-500 uppercase">Chuyên ngành dự tuyển</span>
                        <p class="text-sm font-black text-gray-900 mt-1">
                            <?= htmlspecialchars($hoSo['ten_chuyen_nganh'] ?? ($hoSo['chuyen_nganh_dang_ky'] ?: 'Chưa chọn')) ?>
                        </p>
                        <?php if (!empty($hoSo['chuyen_nganh_dang_ky'])): ?>
                            <span class="text-[11px] font-mono text-gray-500">Mã: <?= htmlspecialchars($hoSo['chuyen_nganh_dang_ky']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] font-bold text-gray-500 uppercase">Văn bằng ĐH</span>
                        <p class="text-sm font-bold text-gray-900 mt-1"><?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?: 'Chưa cập nhật') ?></p>
                        <span class="text-[11px] text-gray-500">Điểm TBC: <?= number_format((float)($hoSo['diem_tb_toan_khoa'] ?? 0), 2) ?></span>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <span class="text-[11px] font-bold text-gray-500 uppercase">Ngoại ngữ</span>
                        <p class="text-sm font-bold text-gray-900 mt-1">
                            <?= !empty($hoSo['dien_mien_ngoai_ngu']) ? 'Miễn ngoại ngữ' : htmlspecialchars($hoSo['loai_chung_chi_nn'] ?: 'Chưa cập nhật') ?>
                        </p>
                        <span class="text-[11px] text-gray-500">Quy đổi: <?= number_format((float)($hoSo['diem_nn_quy_doi'] ?? 0), 2) ?></span>
                    </div>
                    <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200">
                        <span class="text-[11px] font-bold text-blue-700 uppercase">Điểm xét tuyển hồ sơ</span>
                        <p class="text-2xl font-black text-blue-700 mt-1"><?= number_format((float)($hoSo['diem_xet_tuyen'] ?? 0), 2) ?></p>
                        <span class="text-[11px] text-blue-600">Ưu tiên: +<?= number_format((float)($hoSo['diem_uu_tien'] ?? 0), 2) ?></span>
                    </div>
                </div>

                <?php if (!empty($hoSo['ghi_chu_duyet'])): ?>
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm">
                        <p class="font-bold mb-1"><i class="fas fa-comment-alt mr-1.5"></i> Ghi chú từ Hội đồng Tuyển sinh Sau đại học:</p>
                        <p><?= nl2br(htmlspecialchars($hoSo['ghi_chu_duyet'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($statusRaw === 'TrungTuyen'): ?>
                    <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                        <p class="font-black uppercase text-emerald-800 mb-1"><i class="fas fa-award mr-1.5"></i> Chúc mừng bạn đã trúng tuyển trình độ Thạc sĩ!</p>
                        <p class="text-xs sm:text-sm text-emerald-700">Vui lòng theo dõi thông báo nhập học từ Phòng Đào tạo Sau đại học hoặc liên hệ Hotline <strong>0866 993 468</strong>.</p>
                    </div>
                <?php elseif (empty($isPublished)): ?>
                    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 text-gray-600 text-xs sm:text-sm">
                        <i class="fas fa-info-circle text-blue-600 mr-1.5"></i>
                        Hội đồng Tuyển sinh Sau đại học sẽ công bố kết quả xét tuyển chính thức sau khi kết thúc đợt tiếp nhận và rà soát minh chứng.
                    </div>
                <?php endif; ?>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="<?= url('/profile/thac-si/step5') ?>" class="inline-flex items-center px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold rounded-xl transition">
                        <i class="fas fa-edit mr-1.5"></i> Cập nhật / Xem hồ sơ Thạc sĩ
                    </a>
                    <a href="<?= url('/profile/thac-si/print-don') ?>" target="_blank" class="inline-flex items-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold rounded-xl transition">
                        <i class="fas fa-print mr-1.5"></i> In Đơn ĐK
                    </a>
                    <a href="<?= url('/profile/thac-si/print-ly-lich') ?>" target="_blank" class="inline-flex items-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold rounded-xl transition">
                        <i class="fas fa-file-alt mr-1.5"></i> In Sơ yếu lý lịch
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
