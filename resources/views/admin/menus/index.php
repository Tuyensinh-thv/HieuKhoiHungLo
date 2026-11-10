<?php
$title = 'Quản lý Menu';
ob_start();
?>

<div class="mb-5 flex justify-between items-center">
    <div>
        <h2 class="text-lg font-medium text-gray-900 flex items-center">
            <i class="fas fa-list text-blue-700 mr-2"></i> Quản lý Menu
        </h2>
        <p class="text-sm text-gray-500 mt-0.5">Cấu hình các liên kết điều hướng trên hệ thống.</p>
    </div>
    <a href="<?= url('/admin/menus/create?position=' . $position) ?>" class="bg-blue-700 hover:bg-blue-800 text-white font-medium py-2 px-4 rounded-md shadow-sm transition text-sm flex items-center">
        <i class="fas fa-plus mr-2"></i> Thêm Menu
    </a>
</div>

<!-- Position Tabs -->
<div class="mb-5 bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden flex flex-wrap">
    <?php
    $positions = [
        'header_public' => ['label' => 'Thanh điều hướng Frontend', 'icon' => 'fa-laptop'],
        'admin_sidebar' => ['label' => 'Sidebar Quản trị', 'icon' => 'fa-columns'],
        'footer_quick' => ['label' => 'Footer (Liên kết nhanh)', 'icon' => 'fa-bolt'],
        'footer' => ['label' => 'Footer (Hỗ trợ thí sinh)', 'icon' => 'fa-life-ring']
    ];
    foreach ($positions as $posKey => $posData):
        $isActive = ($position === $posKey);
    ?>
        <a href="<?= url('/admin/menus?position=' . $posKey) ?>" class="flex-1 py-3 px-4 text-center text-sm transition-colors border-b-2 <?= $isActive ? 'border-blue-700 text-blue-700 font-medium bg-blue-50' : 'border-transparent text-gray-500 hover:text-gray-700 hover:bg-gray-50' ?>">
            <i class="fas <?= $posData['icon'] ?> mr-1.5"></i> <?= $posData['label'] ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Table -->
<div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider w-16">STT</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Tên hiển thị</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Đường dẫn</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Quy tắc / Phân quyền</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Trạng thái</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-700 uppercase tracking-wider w-32">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($menus)): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">
                            Chưa có menu nào được cấu hình cho khu vực này.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $index = 1;
                    function renderMenuRows($items, $level, &$index) {
                        $html = '';
                        foreach ($items as $item) {
                            $indent = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level);
                            $icon = $item['icon'] ? "<i class='fas {$item['icon']} w-5 text-center mr-1 text-gray-400'></i>" : "";
                            
                            $visibilityHtml = '';
                            if ($item['visibility'] == 'public') $visibilityHtml = '<span class="px-2 py-0.5 text-xs font-medium rounded bg-gray-100 text-gray-600">Tất cả</span>';
                            if ($item['visibility'] == 'guest_only') $visibilityHtml = '<span class="px-2 py-0.5 text-xs font-medium rounded bg-yellow-50 text-yellow-700 border border-yellow-200">Khách</span>';
                            if ($item['visibility'] == 'auth_only') $visibilityHtml = '<span class="px-2 py-0.5 text-xs font-medium rounded bg-blue-50 text-blue-700 border border-blue-200">Đã đăng nhập</span>';
                            if ($item['visibility'] == 'admin_only') $visibilityHtml = '<span class="px-2 py-0.5 text-xs font-medium rounded bg-purple-50 text-purple-700 border border-purple-200">Admin</span>';
                            
                            $permHtml = $item['permission_required'] ? "<div class='text-xs text-red-600 mt-1'><i class='fas fa-lock text-[10px]'></i> {$item['permission_required']}</div>" : '';
                            
                            $status = $item['is_active'] ? '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-50 text-green-700 border border-green-200"><i class="fas fa-check mr-1"></i>Hoạt động</span>' : '<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-500">Tạm ẩn</span>';

                            $html .= "
                            <tr class='hover:bg-gray-50 transition'>
                                <td class='px-6 py-3 whitespace-nowrap text-sm text-gray-500'>{$item['order_index']}</td>
                                <td class='px-6 py-3 whitespace-nowrap text-sm text-gray-900'>
                                    {$indent} {$icon} {$item['title']}
                                </td>
                                <td class='px-6 py-3 whitespace-nowrap text-sm text-blue-600 font-mono'>
                                    <a href='".url($item['url'])."' target='_blank' class='hover:underline'>{$item['url']}</a>
                                </td>
                                <td class='px-6 py-3 whitespace-nowrap'>
                                    {$visibilityHtml}
                                    {$permHtml}
                                </td>
                                <td class='px-6 py-3 whitespace-nowrap text-center'>
                                    {$status}
                                </td>
                                <td class='px-6 py-3 whitespace-nowrap text-right text-sm'>
                                    <a href='".url("/admin/menus/edit?id={$item['id']}")."' class='inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-blue-700 hover:bg-blue-50 rounded-md transition'>
                                        <i class='fas fa-edit'></i>
                                    </a>
                                    <a href='#' onclick=\"confirmDelete('".url("/admin/menus/delete?id={$item['id']}")."')\" class='inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition'>
                                        <i class='fas fa-trash'></i>
                                    </a>
                                </td>
                            </tr>
                            ";
                            $index++;
                            if (!empty($item['children'])) {
                                $html .= renderMenuRows($item['children'], $level + 1, $index);
                            }
                        }
                        return $html;
                    }
                    echo renderMenuRows($menus, 0, $index);
                    ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function confirmDelete(url) {
        if(confirm('Bạn có chắc chắn muốn xóa menu này? Tất cả menu con (nếu có) cũng sẽ bị xóa.')) {
            window.location.href = url;
        }
    }
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.php';
?>
