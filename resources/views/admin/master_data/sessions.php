<?php $title = 'Quản lý Đợt Tuyển sinh - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Cấu hình tuyển sinh</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Đợt tuyển sinh</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Quản lý Đợt Tuyển sinh</h1>
                <p class="text-sm text-gray-500 mt-0.5">Khai báo danh mục đợt xét tuyển, thời gian thu nhận hồ sơ và chế độ vận hành dữ liệu.</p>
            </div>
            <button onclick="openModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Thêm đợt mới</span>
            </button>
        </div>
    </div>

    <!-- Alert Message -->
    <?php if (!empty($_GET['success'])): ?>
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-md text-emerald-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span><?= htmlspecialchars($_GET['success']) ?></span>
            </div>
        </div>
    <?php elseif (!empty($_GET['error'])): ?>
        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-md text-rose-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-exclamation-circle text-rose-600"></i>
                <span><?= htmlspecialchars($_GET['error']) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Data Table Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <span class="text-xs font-medium text-gray-700 uppercase tracking-wider">Danh sách các đợt tuyển sinh (<?= count($sessions ?? []) ?>)</span>
            <span class="text-xs text-gray-500">Cập nhật theo thời gian thực</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm text-gray-900">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-200 text-xs font-medium text-gray-700">
                        <th class="py-3 px-4 w-12 text-center">STT</th>
                        <th class="py-3 px-4">Tên đợt tuyển sinh</th>
                        <th class="py-3 px-4">Phương thức</th>
                        <th class="py-3 px-4 text-center">Năm</th>
                        <th class="py-3 px-4">Thời gian nhận hồ sơ</th>
                        <th class="py-3 px-4">Trạng thái vận hành</th>
                        <th class="py-3 px-4 text-center w-28">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($sessions)): ?>
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-gray-500">
                                <i class="fas fa-calendar-times text-3xl text-gray-300 mb-2 block"></i>
                                <span>Chưa có đợt tuyển sinh nào trong hệ thống.</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sessions as $idx => $session): ?>
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3 px-4 text-center text-gray-500 text-xs font-normal">
                                    <?= $idx + 1 ?>
                                </td>
                                <td class="py-3 px-4 font-normal text-gray-900">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($session['ten_dot']) ?></div>
                                    <div class="text-xs text-gray-500">ID: #<?= $session['id'] ?></div>
                                </td>
                                <td class="py-3 px-4">
                                    <?php if (($session['loai_xet_tuyen'] ?? 'chinh_thuc') === 'hoc_ba'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-teal-50 text-teal-800 border border-teal-200">
                                            Xét tuyển sớm (Học bạ)
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-blue-50 text-blue-800 border border-blue-200">
                                            Chính thức (Điểm thi THPT)
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-center font-normal text-gray-800">
                                    <?= htmlspecialchars((string)$session['nam_tuyen_sinh']) ?>
                                </td>
                                <td class="py-3 px-4 font-normal text-gray-700 text-xs">
                                    <div class="flex items-center gap-1.5">
                                        <i class="far fa-calendar-alt text-gray-400"></i>
                                        <span><?= date('d/m/Y', strtotime($session['ngay_bat_dau'])) ?></span>
                                        <span class="text-gray-400">→</span>
                                        <span><?= date('d/m/Y', strtotime($session['ngay_ket_thuc'])) ?></span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex flex-wrap gap-1.5 items-center">
                                        <?php if ($session['kich_hoat']): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-normal bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                Kích hoạt
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-gray-100 text-gray-600 border border-gray-200">
                                                Tắt
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($session['la_du_lieu_bo'])): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-normal bg-blue-50 text-blue-700 border border-blue-200" title="Đợt sử dụng dữ liệu chính thức từ Bộ GD&ĐT">
                                                <i class="fas fa-university text-[10px]"></i>
                                                Dữ liệu Bộ
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($session['khoa_chinh_sua_diem'])): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-normal bg-purple-50 text-purple-700 border border-purple-200" title="Khóa sửa điểm">
                                                <i class="fas fa-lock text-[10px]"></i>
                                                Khóa điểm
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($session['is_locked'])): ?>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-normal bg-rose-50 text-rose-700 border border-rose-200" title="Đã khóa xét tuyển lọc ảo">
                                                <i class="fas fa-lock text-[10px]"></i>
                                                Khóa xét tuyển
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick='editSession(<?= json_encode($session) ?>)' class="px-2.5 py-1 text-xs font-medium text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition" title="Chỉnh sửa đợt">
                                            Sửa
                                        </button>
                                        <button type="button" onclick="deleteSession(<?= (int)$session['id'] ?>)" class="px-2.5 py-1 text-xs font-medium text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded border border-rose-200 transition" title="Xóa đợt">
                                            Xóa
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Thêm/Sửa Đợt Tuyển Sinh - Chuẩn Hành chính Nhà Nước -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-[100]">
    <div class="bg-white rounded-lg w-full max-w-lg shadow-xl border border-gray-200 overflow-hidden flex flex-col max-h-[92vh] animate-in fade-in zoom-in-95 duration-150">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="far fa-calendar-check"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-base font-medium text-gray-900">Thêm đợt tuyển sinh mới</h3>
                    <p class="text-xs text-gray-500">Cập nhật thông tin cấu hình thời gian và chế độ khóa</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>
        
        <!-- Modal Body -->
        <form action="<?= url('/admin/master-data/sessions') ?>" method="POST" id="sessionForm" class="flex flex-col flex-grow overflow-hidden">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="id" id="session_id">
            
            <div class="p-6 overflow-y-auto space-y-4 text-sm text-gray-900 flex-grow">
                <div>
                    <label for="ten_dot" class="block text-sm font-medium text-gray-900 mb-1">
                        Tên đợt tuyển sinh <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="ten_dot" id="ten_dot" required 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition"
                           placeholder="Ví dụ: Đợt 1 - Tuyển sinh chính quy">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="loai_xet_tuyen" class="block text-sm font-medium text-gray-900 mb-1">
                            Loại xét tuyển <span class="text-rose-500">*</span>
                        </label>
                        <select name="loai_xet_tuyen" id="loai_xet_tuyen" required
                                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <option value="chinh_thuc">Chính thức (Điểm thi THPT)</option>
                            <option value="hoc_ba">Xét tuyển sớm (Học bạ)</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="nam_tuyen_sinh" class="block text-sm font-medium text-gray-900 mb-1">
                            Năm tuyển sinh <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="nam_tuyen_sinh" id="nam_tuyen_sinh" required value="<?= date('Y') ?>" 
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="ngay_bat_dau" class="block text-sm font-medium text-gray-900 mb-1">
                            Ngày bắt đầu <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="ngay_bat_dau" id="ngay_bat_dau" required 
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                    <div>
                        <label for="ngay_ket_thuc" class="block text-sm font-medium text-gray-900 mb-1">
                            Ngày kết thúc <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="ngay_ket_thuc" id="ngay_ket_thuc" required 
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                </div>

                <!-- Thiết lập trạng thái vận hành -->
                <div class="pt-2">
                    <label class="block text-sm font-medium text-gray-900 mb-2">Chế độ vận hành & Bảo vệ dữ liệu</label>
                    <div class="border border-gray-200 rounded-md divide-y divide-gray-200 bg-gray-50/50">
                        <!-- Kích hoạt -->
                        <label class="flex items-start gap-3 p-3 hover:bg-gray-100/60 cursor-pointer transition">
                            <input type="checkbox" name="kich_hoat" id="kich_hoat" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                            <div>
                                <span class="text-sm font-medium text-gray-900 block leading-tight">Kích hoạt đợt này</span>
                                <span class="text-xs text-gray-500 block mt-0.5">Cho phép thí sinh và cán bộ thao tác với đợt tuyển sinh</span>
                            </div>
                        </label>

                        <!-- Dữ liệu từ Bộ -->
                        <label class="flex items-start gap-3 p-3 hover:bg-gray-100/60 cursor-pointer transition">
                            <input type="checkbox" name="la_du_lieu_bo" id="la_du_lieu_bo" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                            <div>
                                <span class="text-sm font-medium text-gray-900 block leading-tight">Đợt dữ liệu từ Bộ GD&ĐT</span>
                                <span class="text-xs text-gray-500 block mt-0.5">Đánh dấu đợt này sử dụng danh sách điểm thi chính thức từ cơ sở dữ liệu của Bộ</span>
                            </div>
                        </label>

                        <!-- Khóa sửa điểm -->
                        <label class="flex items-start gap-3 p-3 hover:bg-gray-100/60 cursor-pointer transition">
                            <input type="checkbox" name="khoa_chinh_sua_diem" id="khoa_chinh_sua_diem" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                            <div>
                                <span class="text-sm font-medium text-gray-900 block leading-tight">Khóa chỉnh sửa điểm</span>
                                <span class="text-xs text-gray-500 block mt-0.5">Không cho phép thí sinh và cán bộ sửa đổi điểm học bạ, THPT trong đợt này</span>
                            </div>
                        </label>

                        <!-- Khóa dữ liệu xét tuyển -->
                        <label class="flex items-start gap-3 p-3 hover:bg-gray-100/60 cursor-pointer transition">
                            <input type="checkbox" name="is_locked" id="is_locked" class="mt-0.5 rounded border-gray-300 text-rose-600 focus:ring-rose-500 w-4 h-4">
                            <div>
                                <span class="text-sm font-medium text-rose-900 block leading-tight">Khóa dữ liệu xét tuyển đợt này</span>
                                <span class="text-xs text-rose-600 block mt-0.5">Đóng băng dữ liệu hồ sơ để thực hiện quy trình lọc ảo và công bố kết quả</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex items-center justify-end gap-3 flex-shrink-0">
                <button type="button" onclick="closeModal()" 
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    Lưu dữ liệu
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Form xóa ẩn -->
<form id="deleteForm" action="<?= url('/admin/master-data/sessions/delete') ?>" method="POST" class="hidden">
    <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
    <input type="hidden" name="id" id="delete_id">
</form>

<script>
    function openModal() {
        const modal = document.getElementById('modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('modal-title').innerText = 'Thêm đợt tuyển sinh mới';
        document.getElementById('session_id').value = '';
        document.getElementById('ten_dot').value = '';
        document.getElementById('loai_xet_tuyen').value = 'chinh_thuc';
        document.getElementById('nam_tuyen_sinh').value = '<?= date('Y') ?>';
        document.getElementById('ngay_bat_dau').value = '';
        document.getElementById('ngay_ket_thuc').value = '';
        document.getElementById('kich_hoat').checked = true;
        document.getElementById('la_du_lieu_bo').checked = false;
        document.getElementById('khoa_chinh_sua_diem').checked = false;
        document.getElementById('is_locked').checked = false;
    }
    
    function closeModal() {
        const modal = document.getElementById('modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    
    function editSession(s) {
        openModal();
        document.getElementById('modal-title').innerText = 'Cập nhật đợt tuyển sinh';
        document.getElementById('session_id').value = s.id;
        document.getElementById('ten_dot').value = s.ten_dot || '';
        document.getElementById('loai_xet_tuyen').value = s.loai_xet_tuyen || 'chinh_thuc';
        document.getElementById('nam_tuyen_sinh').value = s.nam_tuyen_sinh || '<?= date('Y') ?>';
        document.getElementById('ngay_bat_dau').value = s.ngay_bat_dau || '';
        document.getElementById('ngay_ket_thuc').value = s.ngay_ket_thuc || '';
        document.getElementById('kich_hoat').checked = parseInt(s.kich_hoat) === 1 || s.kich_hoat === true || s.kich_hoat === 't';
        document.getElementById('la_du_lieu_bo').checked = parseInt(s.la_du_lieu_bo) === 1 || s.la_du_lieu_bo === true || s.la_du_lieu_bo === 't';
        document.getElementById('khoa_chinh_sua_diem').checked = parseInt(s.khoa_chinh_sua_diem) === 1 || s.khoa_chinh_sua_diem === true || s.khoa_chinh_sua_diem === 't';
        document.getElementById('is_locked').checked = parseInt(s.is_locked) === 1 || s.is_locked === true || s.is_locked === 't';
    }
    
    function deleteSession(id) {
        if(confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa đợt tuyển sinh này?\n\nLưu ý: Nếu đợt đã có dữ liệu hồ sơ hoặc kết quả xét tuyển, hệ thống sẽ tự động ngăn chặn xóa để đảm bảo toàn vẹn dữ liệu.')) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteForm').submit();
        }
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php';
?>
