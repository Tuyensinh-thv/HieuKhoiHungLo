<?php $title = 'Quản lý Vai trò - Admin'; ?>
<?php ob_start(); ?>

<div x-data="{
    selectedRoleId: <?= $roles[0]['id'] ?? 0 ?>,
    roles: <?= htmlspecialchars(json_encode($roles), ENT_QUOTES, 'UTF-8') ?>,
    allPermissions: <?= htmlspecialchars(json_encode($allPermissions), ENT_QUOTES, 'UTF-8') ?>,
    searchQuery: '',
    activeTab: '',
    showCreateModal: false,
    newRolePermissions: [],
    modalActiveTab: '',
    
    init() {
        const keys = Object.keys(this.allPermissions);
        if (keys.length > 0) {
            this.activeTab = keys[0];
            this.modalActiveTab = keys[0];
        }
    },
    get filteredRoles() {
        if (!this.searchQuery) return this.roles;
        const q = this.searchQuery.toLowerCase();
        return this.roles.filter(r => 
            r.display_name.toLowerCase().includes(q) || 
            r.name.toLowerCase().includes(q)
        );
    },
    get selectedRole() {
        return this.roles.find(r => r.id == this.selectedRoleId) || null;
    },
    get selectedPermissions() {
        if (!this.selectedRole) return [];
        try {
            return JSON.parse(this.selectedRole.permissions) || [];
        } catch(e) {
            return [];
        }
    },
    hasPermission(key) {
        return this.selectedPermissions.includes('all') || this.selectedPermissions.includes(key);
    },
    getPermissionCount(role) {
        try {
            const perms = JSON.parse(role.permissions) || [];
            if (perms.includes('all')) return 'Toàn quyền';
            return perms.length + ' quyền';
        } catch(e) {
            return '0 quyền';
        }
    },
    toggleModalGroup(keys, event) {
        const isChecked = event.target.checked;
        if (isChecked) {
            keys.forEach(k => {
                if (!this.newRolePermissions.includes(k)) {
                    this.newRolePermissions.push(k);
                }
            });
        } else {
            this.newRolePermissions = this.newRolePermissions.filter(k => !keys.includes(k));
        }
    },
    isModalGroupChecked(keys) {
        return keys.length > 0 && keys.every(k => this.newRolePermissions.includes(k));
    }
}" class="max-w-7xl mx-auto px-4 sm:px-6 py-6 flex flex-col min-h-0 w-full">

    <!-- Breadcrumb & Header -->
    <div class="mb-5 flex-shrink-0">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Quản lý Vai trò</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Quản lý Vai trò & Phân quyền</h1>
                <p class="text-sm text-gray-500 mt-0.5">Phân bổ vai trò nhiệm vụ và phân quyền truy cập chức năng cho từng nhóm cán bộ xử lý.</p>
            </div>
            <button @click="showCreateModal = true" 
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Thêm vai trò mới</span>
            </button>
        </div>
    </div>

    <!-- Message Banners -->
    <?php if (!empty($_GET['msg']) && $_GET['msg'] == 'created'): ?>
        <div class="mb-4 p-3.5 bg-emerald-50 text-emerald-800 rounded-md border border-emerald-200 flex items-center text-xs flex-shrink-0">
            <i class="fas fa-check-circle mr-2 text-sm text-emerald-600"></i> Đã tạo mới vai trò thành công!
        </div>
    <?php endif; ?>

    <?php if (!empty($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
        <div class="mb-4 p-3.5 bg-emerald-50 text-emerald-800 rounded-md border border-emerald-200 flex items-center text-xs flex-shrink-0">
            <i class="fas fa-check-circle mr-2 text-sm text-emerald-600"></i> Đã cập nhật vai trò và lưu thay đổi thành công!
        </div>
    <?php endif; ?>

    <?php if (!empty($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="mb-4 p-3.5 bg-amber-50 text-amber-800 rounded-md border border-amber-200 flex items-center text-xs flex-shrink-0">
            <i class="fas fa-trash-alt mr-2 text-sm text-amber-600"></i> Đã xóa vai trò thành công!
        </div>
    <?php endif; ?>

    <?php if (!empty($_GET['error'])): ?>
        <div class="mb-4 p-3.5 bg-rose-50 text-rose-800 rounded-md border border-rose-200 flex items-center text-xs flex-shrink-0">
            <i class="fas fa-exclamation-circle mr-2 text-sm text-rose-600"></i> <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <!-- Main Workspace Split Pane -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 min-h-[560px]">
        
        <!-- Left Side: Role Card List (4 cols) -->
        <div class="lg:col-span-4 flex flex-col bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center flex-shrink-0">
                <span class="text-xs font-medium text-gray-700 uppercase tracking-wider">Danh sách vai trò</span>
                <span class="text-xs text-gray-500 font-normal" x-text="roles.length + ' vai trò'"></span>
            </div>
            
            <div class="p-3 border-b border-gray-200 flex-shrink-0 bg-white">
                <!-- Search Box -->
                <div class="relative">
                    <input type="text" x-model="searchQuery" placeholder="Tìm kiếm vai trò..." 
                           class="w-full pl-8 pr-3 py-1.5 bg-white border border-gray-300 rounded-md text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    <i class="fas fa-search absolute left-2.5 top-2.5 text-gray-400 text-xs"></i>
                </div>
            </div>
            
            <!-- Roles Card List Scroll Container -->
            <div class="flex-grow overflow-y-auto p-3 space-y-2">
                <template x-for="role in filteredRoles" :key="role.id">
                    <div @click="selectedRoleId = role.id"
                         class="p-3 rounded-md border cursor-pointer transition select-none"
                         :class="selectedRoleId == role.id 
                            ? 'bg-blue-50 border-blue-600 text-blue-900' 
                            : 'bg-white border-gray-200 text-gray-700 hover:bg-gray-50 hover:border-gray-300'">
                        <div class="flex justify-between items-center">
                            <div class="min-w-0 flex-1">
                                <h4 class="font-medium text-xs flex items-center gap-1.5 text-gray-900">
                                    <i class="fas fa-shield-alt text-[11px] text-blue-700"></i>
                                    <span x-text="role.display_name"></span>
                                </h4>
                                <span class="text-[11px] text-gray-500 font-mono mt-0.5 block" x-text="role.name"></span>
                            </div>
                            <span class="text-[11px] px-2 py-0.5 rounded border text-gray-600 bg-white ml-2 flex-shrink-0 font-normal"
                                  x-text="getPermissionCount(role)"></span>
                        </div>
                    </div>
                </template>
                
                <template x-if="filteredRoles.length === 0">
                    <div class="py-12 text-center text-gray-400">
                        <i class="fas fa-user-shield text-2xl mb-2 text-gray-300"></i>
                        <p class="text-xs">Không tìm thấy vai trò phù hợp</p>
                    </div>
                </template>
            </div>
        </div>

        <!-- Right Side: Interactive Permissions Matrix (8 cols) -->
        <div class="lg:col-span-8 flex flex-col bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
            
            <template x-if="selectedRole">
                <div class="flex-grow flex flex-col min-h-0">
                    
                    <!-- Detail Header Section -->
                    <div class="p-4 border-b border-gray-200 flex justify-between items-center flex-shrink-0 bg-gray-50">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base font-medium text-gray-900" x-text="selectedRole.display_name"></h3>
                                <span class="text-xs bg-white text-gray-700 font-mono px-2 py-0.5 rounded border border-gray-200" x-text="selectedRole.name"></span>
                            </div>
                            <p class="text-xs text-gray-500 mt-0.5">Danh sách phân bổ quyền hạn của vai trò này</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a :href="'<?= url('/admin/roles/edit?id=') ?>' + selectedRoleId"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-md shadow-sm transition">
                                <i class="fas fa-edit text-[11px]"></i>
                                <span>Chỉnh sửa quyền</span>
                            </a>

                            <template x-if="selectedRole.id != 1">
                                <form action="<?= url('/admin/roles/delete') ?>" method="POST" @submit="if(!confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa vai trò này không?')) $event.preventDefault()">
                                    <input type="hidden" name="csrf_token" value="<?= (string) $_SESSION['csrf_token'] ?>">
                                    <input type="hidden" name="id" :value="selectedRole.id">
                                    <button type="submit" 
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium rounded-md border border-rose-200 transition">
                                        <i class="fas fa-trash-alt text-[11px]"></i>
                                        <span>Xóa</span>
                                    </button>
                                </form>
                            </template>
                        </div>
                    </div>

                    <!-- Scrollable Permissions Matrix Container -->
                    <div class="flex-grow flex flex-col min-h-0 overflow-hidden">
                        
                        <!-- Case: Super Admin (Has 'all' permission) -->
                        <template x-if="selectedPermissions.includes('all')">
                            <div class="flex-grow overflow-y-auto p-6">
                                <div class="p-5 rounded-md bg-emerald-50 border border-emerald-200 flex items-start max-w-xl mx-auto mt-6">
                                    <div class="w-8 h-8 rounded bg-emerald-100 flex items-center justify-center flex-shrink-0 text-emerald-700 text-sm">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div class="ml-3.5">
                                        <h4 class="font-medium text-sm text-emerald-900">Toàn quyền hệ thống (Super Admin)</h4>
                                        <p class="text-xs text-emerald-800 mt-1 leading-relaxed">
                                            Tài khoản sở hữu vai trò này có đặc quyền tối cao trên toàn hệ thống, cho phép thực hiện mọi thao tác cấu hình, quản trị người dùng và xét duyệt hồ sơ mà không bị hạn chế.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Case: Regular Role (Tabbed display of permissions) -->
                        <template x-if="!selectedPermissions.includes('all')">
                            <div class="flex-grow flex flex-col min-h-0">
                                
                                <!-- Permission Tabs Navigation bar -->
                                <div class="px-4 py-2.5 border-b border-gray-200 bg-gray-50/70 flex-shrink-0">
                                    <div class="flex gap-2 overflow-x-auto py-0.5">
                                        <template x-for="[groupName, perms] in Object.entries(allPermissions)" :key="groupName">
                                            <button type="button" @click="activeTab = groupName"
                                                    class="px-3 py-1 text-xs font-medium rounded transition flex-shrink-0"
                                                    :class="activeTab === groupName 
                                                        ? 'bg-blue-700 text-white shadow-sm' 
                                                        : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'">
                                                <span x-text="groupName"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <!-- Current Tab Permissions Grid -->
                                <div class="flex-grow overflow-y-auto p-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <template x-for="[groupName, perms] in Object.entries(allPermissions)" :key="groupName">
                                            <template x-if="activeTab === groupName">
                                                <template x-for="[key, label] in Object.entries(perms)" :key="key">
                                                    <div class="flex items-center p-2.5 rounded-md border text-xs transition"
                                                         :class="hasPermission(key) 
                                                            ? 'bg-emerald-50/50 border-emerald-200 text-gray-900' 
                                                            : 'bg-gray-50/50 border-gray-200 text-gray-400'">
                                                        <template x-if="hasPermission(key)">
                                                            <div class="flex items-center gap-2 w-full">
                                                                <span class="w-4 h-4 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 flex-shrink-0 text-[10px]">
                                                                    <i class="fas fa-check"></i>
                                                                </span>
                                                                <span class="font-normal text-gray-900 truncate" x-text="label"></span>
                                                            </div>
                                                        </template>
                                                        <template x-if="!hasPermission(key)">
                                                            <div class="flex items-center gap-2 w-full">
                                                                <span class="w-4 h-4 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 flex-shrink-0 text-[10px]">
                                                                    <i class="fas fa-times"></i>
                                                                </span>
                                                                <span class="line-through text-gray-400 truncate" x-text="label"></span>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                            </template>
                                        </template>
                                    </div>
                                </div>
                                
                            </div>
                        </template>

                    </div>
                </div>
            </template>
            
            <template x-if="!selectedRole">
                <div class="flex-grow flex flex-col justify-center items-center text-gray-400 py-20">
                    <i class="fas fa-shield-alt text-3xl mb-2 text-gray-300"></i>
                    <p class="text-xs">Vui lòng chọn một vai trò ở danh sách bên trái</p>
                </div>
            </template>
        </div>
    </div>

    <!-- Modal: Create New Role -->
    <div x-show="showCreateModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4" x-cloak>
        
        <div @click.away="showCreateModal = false"
             class="bg-white rounded-lg border border-gray-200 shadow-xl max-w-2xl w-full flex flex-col max-h-[90vh] overflow-hidden">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-medium text-gray-900">Thêm vai trò mới</h3>
                        <p class="text-xs text-gray-500">Khai báo vai trò và chọn danh mục quyền hạn</p>
                    </div>
                </div>
                <button type="button" @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition">
                    <i class="fas fa-times text-base"></i>
                </button>
            </div>

            <!-- Modal Form -->
            <form action="<?= url('/admin/roles/store') ?>" method="POST" class="flex flex-col flex-grow min-h-0">
                <input type="hidden" name="csrf_token" value="<?= (string) $_SESSION['csrf_token'] ?>">

                <!-- Modal Body Scrollable -->
                <div class="p-6 space-y-4 flex-grow overflow-y-auto text-sm text-gray-900">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Tên Vai trò hiển thị <span class="text-rose-500">*</span></label>
                            <input type="text" name="display_name" placeholder="VD: Cán bộ Nhập học..." required
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Mã hệ thống (Key tiếng Anh)</label>
                            <input type="text" name="name" placeholder="VD: enrollment_officer..." 
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md font-mono text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <span class="text-[11px] text-gray-400 mt-1 block">Tùy chọn. Để trống hệ thống sẽ tự sinh.</span>
                        </div>
                    </div>

                    <!-- Permission Selection Section -->
                    <div class="pt-2">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-medium text-gray-700">Chọn quyền hạn cấp cho vai trò này</span>
                            <button type="button" @click="newRolePermissions = []" class="text-xs text-rose-600 hover:underline">Bỏ chọn tất cả</button>
                        </div>

                        <!-- Permission Tabs Navigation -->
                        <div class="p-2 border border-gray-200 bg-gray-50 rounded-md mb-3">
                            <div class="flex gap-2 overflow-x-auto py-0.5">
                                <template x-for="[groupName, perms] in Object.entries(allPermissions)" :key="groupName">
                                    <button type="button" @click="modalActiveTab = groupName"
                                            class="px-2.5 py-1 text-xs font-medium rounded transition flex-shrink-0"
                                            :class="modalActiveTab === groupName 
                                                ? 'bg-blue-700 text-white' 
                                                : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'">
                                        <span x-text="groupName"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Permission Grid Checklist -->
                        <template x-for="[groupName, perms] in Object.entries(allPermissions)" :key="groupName">
                            <template x-if="modalActiveTab === groupName">
                                <div>
                                    <div class="flex justify-between items-center mb-2 px-1">
                                        <span class="text-xs font-medium text-gray-800" x-text="groupName"></span>
                                        <label class="flex items-center gap-1.5 cursor-pointer text-xs font-medium text-blue-700">
                                            <input type="checkbox" 
                                                   :checked="isModalGroupChecked(Object.keys(perms))"
                                                   @change="toggleModalGroup(Object.keys(perms), $event)"
                                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-3.5 h-3.5">
                                            <span>Chọn tất cả quyền nhóm này</span>
                                        </label>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-56 overflow-y-auto p-1">
                                        <template x-for="[key, label] in Object.entries(perms)" :key="key">
                                            <label class="flex items-center p-2.5 rounded-md border cursor-pointer select-none transition"
                                                   :class="newRolePermissions.includes(key) 
                                                      ? 'bg-blue-50/70 border-blue-300' 
                                                      : 'bg-white border-gray-200 hover:bg-gray-50'">
                                                <input type="checkbox" name="permissions[]" :value="key"
                                                       x-model="newRolePermissions"
                                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                                <span class="ml-2 text-xs font-normal text-gray-800" x-text="label"></span>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </template>
                    </div>
                </div>

                <!-- Modal Footer Actions -->
                <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex justify-end gap-3 flex-shrink-0">
                    <button type="button" @click="showCreateModal = false"
                            class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                        Hủy
                    </button>
                    <button type="submit" 
                            class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                        Tạo vai trò
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
