<?php $title = 'Chỉnh sửa Vai trò - Admin'; ?>
<?php ob_start(); ?>

<style>
    body > div.main-content > footer { display: none !important; }
    body > div.main-content > main {
        padding: 1.25rem !important;
        height: calc(100vh - 4rem) !important;
        overflow: hidden !important;
        display: flex;
        flex-direction: column;
    }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(156, 163, 175, 0.3); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(156, 163, 175, 0.5); }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<form action="<?= url('/admin/roles/edit') ?>" method="POST" style="display: contents;">
    <div x-data="{
        checkedPermissions: <?= htmlspecialchars(json_encode($rolePermissions), ENT_QUOTES, 'UTF-8') ?>,
        allPermissions: <?= htmlspecialchars(json_encode($allPermissions), ENT_QUOTES, 'UTF-8') ?>,
        activeTab: '',
        
        init() {
            const keys = Object.keys(this.allPermissions);
            if (keys.length > 0) {
                this.activeTab = keys[0];
            }
        },
        toggleGroup(keys, event) {
            const isChecked = event.target.checked;
            if (isChecked) {
                keys.forEach(k => {
                    if (!this.checkedPermissions.includes(k)) {
                        this.checkedPermissions.push(k);
                    }
                });
            } else {
                this.checkedPermissions = this.checkedPermissions.filter(k => !keys.includes(k));
            }
        },
        isGroupChecked(keys) {
            return keys.every(k => this.checkedPermissions.includes(k));
        }
    }" class="flex-grow flex flex-col min-h-0 w-full">
        
        <input type="hidden" name="csrf_token" value="<?= (string) $_SESSION['csrf_token'] ?>">
        <input type="hidden" name="id" value="<?= (string) $role['id'] ?>">

        <!-- Header -->
        <header class="mb-4 flex justify-between items-center flex-shrink-0">
            <div>
                <h2 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                    <i class="fas fa-edit text-blue-700"></i>
                    Chỉnh sửa Vai trò
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">Phân bổ chi tiết quyền hạn truy cập chức năng cho nhóm người dùng</p>
            </div>
            <a href="<?= url('/admin/roles') ?>" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-1.5"></i> Quay lại
            </a>
        </header>

        <!-- Error Alert -->
        <?php if (!empty($_GET['error'])): ?>
            <div class="mb-3 p-3 bg-red-50 border border-red-200 text-red-800 rounded-md flex items-center text-sm flex-shrink-0">
                <i class="fas fa-exclamation-circle mr-2 text-red-500"></i> <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <!-- Main Split Pane -->
        <div class="flex-grow grid grid-cols-1 lg:grid-cols-12 gap-4 min-h-0">

            <!-- Left: Role Info -->
            <div class="lg:col-span-4 flex flex-col min-h-0 bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="px-5 py-3.5 border-b border-gray-200 flex-shrink-0 bg-gray-50 rounded-t-lg">
                    <span class="text-sm font-medium text-gray-700">Thông tin Vai trò</span>
                </div>
                
                <div class="flex-grow p-5 space-y-4 overflow-y-auto custom-scrollbar">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tên hiển thị</label>
                        <input type="text" name="display_name" value="<?= htmlspecialchars($role['display_name']) ?>" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Mã Vai trò (System Key)</label>
                        <input type="text" value="<?= htmlspecialchars($role['name']) ?>" disabled
                               class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-md text-sm font-mono text-gray-500 cursor-not-allowed">
                    </div>

                    <?php if ($role['name'] === 'super_admin' || $role['id'] == 1): ?>
                        <div class="p-3 rounded-md bg-yellow-50 border border-yellow-200 text-sm text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-1 text-yellow-600"></i> Đây là vai trò quản trị tối cao. Tài khoản sở hữu vai trò này sẽ luôn thừa hưởng tất cả quyền hạn bất kể cấu hình bên phải.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Submit -->
                <div class="p-4 border-t border-gray-200 bg-gray-50 rounded-b-lg flex-shrink-0">
                    <button type="submit" class="w-full py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition text-sm flex items-center justify-center gap-1.5">
                        <i class="fas fa-save"></i> Lưu thay đổi
                    </button>
                </div>
            </div>

            <!-- Right: Permissions -->
            <div class="lg:col-span-8 flex flex-col min-h-0 bg-white border border-gray-200 rounded-lg shadow-sm">
                
                <div class="px-5 py-3.5 border-b border-gray-200 flex-shrink-0 bg-gray-50 rounded-t-lg flex justify-between items-center">
                    <span class="text-sm font-medium text-gray-700">Phân bổ đặc quyền</span>
                    <button type="button" @click="checkedPermissions = []" 
                            class="text-xs font-medium text-gray-500 hover:text-red-600 transition-colors flex items-center gap-1">
                        <i class="fas fa-trash-alt"></i> Xóa tất cả
                    </button>
                </div>

                <!-- Tabs -->
                <div class="px-4 py-2.5 border-b border-gray-200 bg-gray-50/50 flex-shrink-0">
                    <div class="flex gap-2 overflow-x-auto no-scrollbar py-0.5">
                        <template x-for="[groupName, perms] in Object.entries(allPermissions)" :key="groupName">
                            <button type="button" @click="activeTab = groupName"
                                    class="px-3 py-1.5 text-xs font-medium rounded-md transition flex-shrink-0 border"
                                    :class="activeTab === groupName 
                                        ? 'bg-blue-700 border-blue-700 text-white' 
                                        : 'bg-white border-gray-300 text-gray-600 hover:border-gray-400 hover:text-gray-800'">
                                <i class="fas fa-folder text-[10px] mr-1 opacity-70"></i>
                                <span x-text="groupName"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Permission Grid -->
                <div class="flex-grow flex flex-col min-h-0 overflow-hidden">
                    <template x-for="[groupName, perms] in Object.entries(allPermissions)" :key="groupName">
                        <template x-if="activeTab === groupName">
                            <div class="flex-grow flex flex-col min-h-0">
                                
                                <div class="px-5 py-2.5 bg-gray-50/50 border-b border-gray-200 flex justify-between items-center flex-shrink-0">
                                    <span class="text-xs font-medium text-gray-500 flex items-center">
                                        <i class="fas fa-chevron-right mr-1.5 text-[9px] text-blue-600"></i>
                                        Danh sách quyền nhóm <span class="text-gray-700 ml-1" x-text="groupName"></span>
                                    </span>
                                    <label class="flex items-center gap-1.5 cursor-pointer text-xs font-medium text-gray-500 hover:text-gray-700 transition">
                                        <input type="checkbox" 
                                               :checked="isGroupChecked(Object.keys(perms))"
                                               @change="toggleGroup(Object.keys(perms), $event)"
                                               class="w-3.5 h-3.5 text-blue-700 border-gray-300 rounded focus:ring-blue-500">
                                        <span>Chọn tất cả nhóm</span>
                                    </label>
                                </div>

                                <div class="flex-grow overflow-y-auto p-4 custom-scrollbar">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                                        <template x-for="[key, label] in Object.entries(perms)" :key="key">
                                            <label class="flex items-center p-3 rounded-md border cursor-pointer transition-all select-none"
                                                   :class="checkedPermissions.includes(key) 
                                                      ? 'bg-blue-50 border-blue-300' 
                                                      : 'bg-white border-gray-200 hover:bg-gray-50 hover:border-gray-300'">
                                                <input type="checkbox" name="permissions[]" :value="key"
                                                       x-model="checkedPermissions"
                                                       class="w-4 h-4 text-blue-700 border-gray-300 rounded focus:ring-blue-500">
                                                <span class="ml-3 text-sm text-gray-700" x-text="label"></span>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </div>
        </div>
    </div>
</form>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php';
?>
