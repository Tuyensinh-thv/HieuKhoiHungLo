<?php ob_start(); ?>

<div class="max-w-4xl mx-auto p-4 md:p-6">
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
            <h2 class="text-lg font-medium text-gray-900">Cài đặt trang chủ</h2>
        </div>

        <div class="p-6">
            <?php if (isset($success) && $success): ?>
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md mb-6 text-sm flex items-center">
                    <i class="fas fa-check-circle mr-2 text-green-600"></i> Đã lưu cài đặt thành công!
                </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-md mb-6 text-sm flex items-center">
                    <i class="fas fa-exclamation-circle mr-2 text-red-600"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="<?= url('/admin/settings/home') ?>">
                <?= csrf_field() ?>
                
                <!-- Video Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <h3 class="text-base font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-video text-blue-700 mr-2"></i> Video YouTube
                    </h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">URL hoặc Video ID</label>
                        <input 
                            type="text" 
                            name="video_url" 
                            value="<?= htmlspecialchars($settings['video_url']) ?>"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="https://www.youtube.com/watch?v=czCebfco6_g hoặc czCebfco6_g"
                        >
                        <p class="text-xs text-gray-500 mt-1">
                            Nhập URL đầy đủ hoặc chỉ Video ID (11 ký tự). Hệ thống sẽ tự động phát hiện.
                        </p>
                    </div>
                    
                    <div class="border border-gray-200 rounded-md p-4 bg-gray-50">
                        <p class="text-sm font-medium text-gray-700 mb-2">Xem trước:</p>
                        <div class="aspect-video bg-black rounded overflow-hidden">
                            <iframe 
                                id="preview-iframe"
                                class="w-full h-full"
                                src="https://www.youtube.com/embed/<?= htmlspecialchars($settings['video_url']) ?>?autoplay=0&mute=1&modestbranding=1"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                </div>
                
                <!-- Marquee Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <h3 class="text-base font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-bullhorn text-blue-700 mr-2"></i> Thông báo chạy (Marquee)
                    </h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nội dung thông báo</label>
                        <textarea 
                            name="announcement" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                            rows="2"
                            placeholder="Ví dụ: Chào mừng bạn đến với Cổng thông tin Tuyển sinh Đại học Hùng Vương 2026..."
                        ><?= htmlspecialchars($settings['announcement']) ?></textarea>
                        <p class="text-xs text-gray-500 mt-1">
                            Dòng này sẽ hiện ngay dưới header và chạy từ phải qua trái.
                        </p>
                    </div>
                </div>

                <!-- Stats Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <h3 class="text-base font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-bar text-blue-700 mr-2"></i> Thống kê hiển thị
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Số ngành</label>
                            <input 
                                type="text" 
                                name="stats_majors" 
                                value="<?= htmlspecialchars($settings['stats_majors']) ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="27"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Chỉ tiêu</label>
                            <input 
                                type="text" 
                                name="stats_quota" 
                                value="<?= htmlspecialchars($settings['stats_quota']) ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="3070"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tỷ lệ có việc</label>
                            <input 
                                type="text" 
                                name="stats_employ" 
                                value="<?= htmlspecialchars($settings['stats_employ']) ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="98%"
                            >
                        </div>
                    </div>
                </div>

                <!-- Countdown Section -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <h3 class="text-base font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-hourglass-half text-blue-700 mr-2"></i> Đồng hồ đếm ngược
                    </h3>
                    
                    <div class="mb-5">
                        <label class="flex items-center cursor-pointer">
                            <div class="relative">
                                <input type="hidden" name="countdown_enabled" value="0">
                                <input 
                                    type="checkbox" 
                                    name="countdown_enabled" 
                                    value="1" 
                                    class="sr-only" 
                                    id="countdown-toggle"
                                    <?= ($settings['countdown_enabled'] ?? '0') == '1' ? 'checked' : '' ?>
                                >
                                <div class="block bg-gray-200 w-11 h-6 rounded-full shadow-inner transition"></div>
                                <div class="dot absolute left-0.5 top-0.5 bg-white w-5 h-5 rounded-full transition shadow"></div>
                            </div>
                            <span class="ml-3 text-sm text-gray-700">
                                Hiển thị đồng hồ đếm ngược trên trang chủ
                            </span>
                        </label>
                    </div>

                    <div id="countdown-fields" class="<?= ($settings['countdown_enabled'] ?? '0') == '1' ? '' : 'hidden' ?> space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tiêu đề countdown</label>
                            <input 
                                type="text" 
                                name="countdown_title" 
                                value="<?= htmlspecialchars($settings['countdown_title'] ?? '') ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Ví dụ: Thời hạn đăng ký hồ sơ ghi danh sớm"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Thời hạn (Deadline)</label>
                            <input 
                                type="datetime-local" 
                                name="countdown_deadline" 
                                value="<?= htmlspecialchars($settings['countdown_deadline'] ?? '') ?>"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"
                            >
                            <p class="text-xs text-gray-500 mt-1">Chọn mốc thời gian sẽ kết thúc việc đếm ngược.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="flex gap-3">
                    <button 
                        type="submit"
                        class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition"
                    >
                        <i class="fas fa-save mr-1.5"></i> Lưu cài đặt
                    </button>
                    <a 
                        href="<?= url('/admin/dashboard') ?>"
                        class="px-5 py-2.5 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition"
                    >
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #countdown-toggle:checked ~ .block {
        background-color: #1d4ed8;
    }
    #countdown-toggle:checked ~ .dot {
        transform: translateX(100%);
    }
</style>

<script>
// Live preview update
document.querySelector('input[name="video_url"]').addEventListener('input', function(e) {
    let input = e.target.value.trim();
    let videoId = input;
    
    const patterns = [
        /youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)/,
        /youtu\.be\/([a-zA-Z0-9_-]+)/,
        /youtube\.com\/embed\/([a-zA-Z0-9_-]+)/
    ];
    
    for (let pattern of patterns) {
        let match = input.match(pattern);
        if (match) {
            videoId = match[1];
            break;
        }
    }
    
    if (videoId.length === 11) {
        document.getElementById('preview-iframe').src = 
            `https://www.youtube.com/embed/${videoId}?autoplay=0&mute=1&modestbranding=1`;
    }
});

// Toggle countdown fields
document.getElementById('countdown-toggle').addEventListener('change', function(e) {
    const fields = document.getElementById('countdown-fields');
    if (e.target.checked) {
        fields.classList.remove('hidden');
    } else {
        fields.classList.add('hidden');
    }
});
</script>

<?php 
$content = ob_get_clean();
$title = 'Cài đặt trang chủ';
include __DIR__ . '/../layouts/admin.php'; 
?>
