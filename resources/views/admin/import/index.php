<?php
ob_start();
?>

<div class="p-6" x-data="importApp()">
    <!-- Loading Modal -->
    <div x-cloak x-show="isLoading" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
        
        <div class="bg-white rounded-lg shadow-xl border border-gray-200 w-full max-w-md p-6 text-center relative overflow-hidden">
            <!-- Animated Logo Container -->
            <div class="relative w-20 h-20 mx-auto mb-4">
                <div class="absolute inset-0 bg-blue-100 rounded-full animate-pulsing-slow"></div>
                <div class="absolute inset-0.5 border-2 border-blue-200 border-dashed rounded-full animate-spin-slow"></div>
                <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 overflow-hidden">
                    <img src="<?= url('/assets/img/Logo.png') ?>" 
                         alt="Logo" 
                         class="w-full h-full object-contain p-2 relative z-10">
                </div>
            </div>

            <h3 class="text-base font-medium text-gray-900 mb-1">Hệ thống đang xử lý</h3>
            <p class="text-gray-500 text-xs mb-4 px-2" x-text="currentLoadingMessage"></p>
            
            <!-- Progress container -->
            <div class="relative h-2 bg-gray-100 rounded-full overflow-hidden mb-2">
                <div class="absolute top-0 left-0 h-full bg-blue-700 rounded-full transition-all duration-500" 
                     :style="`width: ${progress}%`"
                     id="loadingProgress">
                </div>
                <div class="shimmer-glare absolute inset-0"></div>
            </div>
            <div class="flex justify-between text-xs text-gray-500 px-1">
                <span x-text="progress + '%'"></span>
                <span x-text="progress < 100 ? 'Vui lòng không đóng trang' : 'Hoàn thành!'"></span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <div class="mb-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h2 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                <i class="fas fa-cloud-upload-alt text-blue-700"></i> Import Dữ liệu Bộ GD&ĐT
            </h2>
            <p class="text-sm text-gray-500 mt-0.5">Nạp dữ liệu file Excel (.xlsx) hoặc CSV trích xuất từ Hệ thống chung của Bộ Giáo dục & Đào tạo.</p>
        </div>
        <button @click="openBatchModal = true" class="px-4 py-2 bg-blue-700 text-white text-sm font-medium rounded-md hover:bg-blue-800 transition flex items-center shadow-sm">
            <i class="fas fa-plus mr-1.5"></i> Tạo đợt mới
        </button>
    </div>

    <!-- Active Batch Banner -->
    <?php if ($activeBatch): ?>
        <div class="mb-5 bg-blue-50 border border-blue-200 rounded-lg p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-2.5 text-base flex-shrink-0"></i>
                <p class="text-sm text-blue-900">
                    <span class="font-medium">Đợt đang hoạt động:</span> <?= htmlspecialchars($activeBatch['ten_dot']) ?> (Năm <?= $activeBatch['nam_tuyen_sinh'] ?>)
                </p>
            </div>
            <button @click="confirmClearBatch" class="px-3 py-1.5 bg-white text-red-600 text-xs font-medium rounded-md border border-red-200 hover:bg-red-50 transition flex items-center shadow-sm">
                <i class="fas fa-trash-alt mr-1.5"></i> Xóa trắng dữ liệu đợt
            </button>
        </div>
    <?php else: ?>
        <div class="mb-5 bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-center shadow-sm text-sm text-yellow-800">
            <i class="fas fa-exclamation-triangle text-yellow-600 mr-2.5 text-base flex-shrink-0"></i>
            <p>Chưa có đợt tuyển sinh nào được kích hoạt. Vui lòng tạo hoặc kích hoạt đợt trước khi import.</p>
        </div>
    <?php endif; ?>

    <!-- 3 Upload Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <!-- File 1: Candidates -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col">
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-medium text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    1. File Thí sinh & Điểm (Bảng 1)
                </h3>
            </div>
            <div class="p-4 flex-grow flex flex-col justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-4 leading-relaxed">Import thông tin cá nhân và Điểm bài thi THPT Quốc gia của thí sinh.</p>
                    <form @submit.prevent="upload('candidates', $event)" class="mb-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="batch_id" value="<?= $activeBatch['id'] ?? '' ?>">
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Chọn file Excel/CSV (Bảng 1)</label>
                        <input type="file" name="file" accept=".xlsx, .xls, .csv" required class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 border border-gray-300 rounded-md p-1 mb-4">
                        <button type="submit" :disabled="!hasBatch || loading.candidates" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:bg-gray-300 disabled:cursor-not-allowed transition">
                            <i class="fas fa-upload mr-1.5" x-show="!loading.candidates"></i>
                            <i class="fas fa-spinner fa-spin mr-1.5" x-show="loading.candidates" x-cloak></i>
                            <span x-text="loading.candidates ? 'Đang tải lên...' : 'Nạp dữ liệu'"></span>
                        </button>
                    </form>
                </div>
                <div x-show="msg.candidates" x-html="msg.candidates" class="mt-2 text-xs" x-cloak></div>
            </div>
        </div>

        <!-- File 3: Applications -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col">
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-medium text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-600"></span>
                    2. File Nguyện vọng (Bảng 3)
                </h3>
            </div>
            <div class="p-4 flex-grow flex flex-col justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-4 leading-relaxed">Import danh sách nguyện vọng kèm Thứ tự nguyện vọng trên hệ thống của Bộ GD&ĐT.</p>
                    <form @submit.prevent="upload('applications', $event)" class="mb-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="batch_id" value="<?= $activeBatch['id'] ?? '' ?>">
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Chọn file Excel/CSV (Bảng 3)</label>
                        <input type="file" name="file" accept=".xlsx, .xls, .csv" required class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 border border-gray-300 rounded-md p-1 mb-4">
                        <button type="submit" :disabled="!hasBatch || loading.applications" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:bg-gray-300 disabled:cursor-not-allowed transition">
                            <i class="fas fa-upload mr-1.5" x-show="!loading.applications"></i>
                            <i class="fas fa-spinner fa-spin mr-1.5" x-show="loading.applications" x-cloak></i>
                            <span x-text="loading.applications ? 'Đang tải lên...' : 'Nạp dữ liệu'"></span>
                        </button>
                    </form>
                </div>
                <div x-show="msg.applications" x-html="msg.applications" class="mt-2 text-xs" x-cloak></div>
            </div>
        </div>

        <!-- File 9: Transcripts -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden flex flex-col">
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-medium text-gray-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                    3. File Học Bạ (Bảng 9)
                </h3>
            </div>
            <div class="p-4 flex-grow flex flex-col justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-4 leading-relaxed">Import điểm tổng kết cả năm lớp 10, 11 và 12 tất cả các môn trong học bạ của thí sinh.</p>
                    <form @submit.prevent="upload('transcripts', $event)" class="mb-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="batch_id" value="<?= $activeBatch['id'] ?? '' ?>">
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Chọn file Excel/CSV (Bảng 9)</label>
                        <input type="file" name="file" accept=".xlsx, .xls, .csv" required class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 border border-gray-300 rounded-md p-1 mb-4">
                        <button type="submit" :disabled="!hasBatch || loading.transcripts" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:bg-gray-300 disabled:cursor-not-allowed transition">
                            <i class="fas fa-upload mr-1.5" x-show="!loading.transcripts"></i>
                            <i class="fas fa-spinner fa-spin mr-1.5" x-show="loading.transcripts" x-cloak></i>
                            <span x-text="loading.transcripts ? 'Đang tải lên...' : 'Nạp dữ liệu'"></span>
                        </button>
                    </form>
                </div>
                <div x-show="msg.transcripts" x-html="msg.transcripts" class="mt-2 text-xs" x-cloak></div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h3 class="text-sm font-medium text-gray-900">Lịch sử Import gần đây</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Thời gian nạp</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Tên File</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Loại (Bảng)</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Kết quả (Dòng)</th>
                        <th scope="col" class="px-5 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Xử lý</th>
                        <th scope="col" class="px-5 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider w-20">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    <?php if(empty($history)): ?>
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-gray-400 text-sm">Chưa có lịch sử import nào.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($history as $log): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 whitespace-nowrap text-xs text-gray-500">
                            <?= date('d/m/Y H:i', strtotime($log['created_at'])) ?>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-900 max-w-xs truncate" title="<?= htmlspecialchars($log['file_name']) ?>">
                            <?= htmlspecialchars($log['file_name']) ?>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <span class="px-2 py-0.5 inline-flex text-xs font-medium rounded border
                                <?= $log['loai_file'] == 'candidates' ? 'bg-blue-50 text-blue-700 border-blue-200' : 
                                   ($log['loai_file'] == 'applications' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-amber-50 text-amber-700 border-amber-200') ?>">
                                <?= ucfirst($log['loai_file']) ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-900 font-medium"><?= number_format($log['record_count'] ?? 0) ?> dòng</td>
                        <td class="px-5 py-3 whitespace-nowrap text-xs text-gray-500"><?= $log['duration'] ?? 0 ?>s</td>
                        <td class="px-5 py-3 whitespace-nowrap text-center">
                            <button @click="deleteLog(<?= $log['id'] ?>)" class="text-gray-400 hover:text-red-600 transition" title="Xóa bản ghi">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Create Batch -->
    <div x-show="openBatchModal" class="fixed z-50 inset-0 overflow-y-auto" role="dialog" aria-modal="true" x-cloak>
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="openBatchModal" @click="openBatchModal = false" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="openBatchModal" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-gray-200">
                <form action="<?= url('/admin/import/batch/create') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                        <h3 class="text-base font-medium text-gray-900">Tạo đợt Tuyển sinh & Import mới</h3>
                        <button type="button" @click="openBatchModal = false" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tên đợt tuyển</label>
                            <input type="text" name="name" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500" placeholder="VD: Xét tuyển Đợt 1 / 2026">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Năm tuyển sinh</label>
                            <input type="number" name="year" value="<?= date('Y') ?>" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3.5 border-t border-gray-200 flex justify-end gap-2">
                        <button type="button" @click="openBatchModal = false" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-white transition">Hủy bỏ</button>
                        <button type="submit" class="px-4 py-2 bg-blue-700 text-white text-sm font-medium rounded-md hover:bg-blue-800 transition shadow-sm">Tạo mới Đợt</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function importApp() {
    return {
        hasBatch: <?= $activeBatch ? 'true' : 'false' ?>,
        openBatchModal: false,
        isLoading: false,
        progress: 0,
        currentLoadingMessage: '',
        loading: {
            candidates: false,
            applications: false,
            transcripts: false
        },
        msg: {
            candidates: '',
            applications: '',
            transcripts: ''
        },
        
        startLoading(msg) {
            this.isLoading = true;
            this.progress = 0;
            this.currentLoadingMessage = msg;
        },

        stopLoading() {
            this.progress = 100;
            setTimeout(() => {
                this.isLoading = false;
            }, 600);
        },

        async upload(type, event) {
            const form = event.target;
            const importToken = 'imp_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
            const formData = new FormData(form);
            formData.append('type', type);
            formData.append('import_token', importToken);
            
            this.loading[type] = true;
            this.msg[type] = '';
            
            this.startLoading('Đang tải file lên máy chủ...');

            try {
                const result = await new Promise((resolve, reject) => {
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '<?= url("/admin/import/upload") ?>', true);

                    xhr.upload.onprogress = (e) => {
                        if (e.lengthComputable) {
                            const percentComplete = Math.round((e.loaded / e.total) * 100);
                            
                            if (percentComplete < 100) {
                                this.progress = Math.round(percentComplete * 0.1);
                                this.currentLoadingMessage = `Đang tải file lên máy chủ: ${percentComplete}%`;
                            } else {
                                this.currentLoadingMessage = 'Đang nạp file Excel vào bộ nhớ...';
                                this.progress = 10; 
                            }
                            
                            if (percentComplete === 100) {
                                xhr.isPolling = true;
                                
                                const pollProgress = async () => {
                                    if (!xhr.isPolling) return;
                                    
                                    try {
                                        const res = await fetch('<?= url("/admin/import/progress") ?>?token=' + importToken + '&t=' + Date.now());
                                        if (res.ok) {
                                            const data = await res.json();
                                            if (data.percent !== undefined) {
                                                const currentPercent = parseInt(data.percent);
                                                const scaledPercent = 10 + Math.round(currentPercent * 0.9);
                                                
                                                if (scaledPercent > this.progress || currentPercent === 0) {
                                                    this.progress = scaledPercent;
                                                    if (data.message) this.currentLoadingMessage = data.message;
                                                }
                                            }
                                        }
                                    } catch (err) {
                                        console.error('Progress polling error:', err);
                                    }
                                    
                                    if (xhr.isPolling) {
                                        setTimeout(pollProgress, 1000);
                                    }
                                };
                                
                                pollProgress();
                            }
                        }
                    };

                    xhr.onload = () => {
                        xhr.isPolling = false;
                        if (xhr.status >= 200 && xhr.status < 300) {
                            try {
                                resolve(JSON.parse(xhr.responseText));
                            } catch (e) {
                                reject(new Error('Dữ kết quả không hợp lệ.'));
                            }
                        } else {
                            reject(new Error('Lỗi máy chủ (HTTP ' + xhr.status + ')'));
                        }
                    };

                    xhr.onerror = () => {
                        reject(new Error('Lỗi kết nối mạng'));
                    };
                    xhr.send(formData);
                });
                
                if (result.status) {
                    this.stopLoading();
                    setTimeout(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Hoàn tất nạp dữ liệu!',
                            html: `<div class="text-sm mt-2 text-gray-600">Đã cập nhật thành công <b>${result.success || 0}</b>${result.count ? ` / ${result.count}` : ''} dòng.${result.skipped ? `<br><span class="text-xs text-amber-600">(Đã bỏ qua ${result.skipped} dòng chưa có thông tin ở File 1)</span>` : ''}</div>`,
                            showConfirmButton: false,
                            timer: 2000
                        }).then(() => {
                            location.reload();
                        });
                    }, 700);
                } else {
                    this.isLoading = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Có lỗi xảy ra',
                        text: result.message,
                        confirmButtonColor: '#1d4ed8'
                    });
                }
            } catch (error) {
                this.isLoading = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi Kết Nối',
                    text: error.message,
                    confirmButtonColor: '#1d4ed8'
                });
            } finally {
                this.loading[type] = false;
                form.reset();
            }
        },
        async confirmClearBatch() {
            const { value: password } = await Swal.fire({
                title: 'XÁC NHẬN XÓA DỮ LIỆU',
                input: 'password',
                inputPlaceholder: 'Nhập mật khẩu Admin...',
                showCancelButton: true,
                confirmButtonText: 'XÁC NHẬN XÓA',
                confirmButtonColor: '#dc2626',
                preConfirm: async (pass) => {
                    if (!pass) return Swal.showValidationMessage('Vui lòng nhập mật khẩu');
                    try {
                        const formData = new FormData();
                        formData.append('batch_id', '<?= $activeBatch['id'] ?? '' ?>');
                        formData.append('password', pass);
                        
                        const csrfToken = document.querySelector('input[name="_csrf_token"]');
                        if (csrfToken) formData.append('_csrf_token', csrfToken.value);

                        const response = await fetch('<?= url("/admin/import/clear-batch") ?>', { 
                            method: 'POST', 
                            body: formData,
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const result = await response.json();
                        if (!result.status) throw new Error(result.message);
                        return result;
                    } catch (error) {
                        Swal.showValidationMessage(`Lỗi: ${error.message}`);
                    }
                }
            });
            if (password) {
                Swal.fire({ icon: 'success', title: 'Đã xóa trắng dữ liệu!' }).then(() => location.reload());
            }
        },
        async deleteLog(id) {
            const result = await Swal.fire({
                title: 'Xóa nhật ký?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1d4ed8',
                confirmButtonText: 'Đồng ý'
            });
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('id', id);
                
                const csrfToken = document.querySelector('input[name="_csrf_token"]');
                if (csrfToken) formData.append('_csrf_token', csrfToken.value);

                await fetch('<?= url("/admin/import/delete-log") ?>', { 
                    method: 'POST', 
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                location.reload();
            }
        }
    };
}
</script>

<style>
.shimmer-glare {
    background: linear-gradient(
        to right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.4) 50%,
        rgba(255, 255, 255, 0) 100%
    );
    animation: loading-shimmer 2s infinite linear;
}

@keyframes loading-shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

@keyframes pulsing-slow {
    0%, 100% { opacity: 0.5; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.05); }
}

.animate-pulsing-slow {
    animation: pulsing-slow 3s infinite ease-in-out;
}

@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.animate-spin-slow {
    animation: spin-slow 6s infinite linear;
}

[x-cloak] { display: none !important; }
</style>

<?php
$content = ob_get_clean();
$title = 'Import dữ liệu Bộ GD&ĐT';
include __DIR__ . '/../../layouts/admin.php';
?>
