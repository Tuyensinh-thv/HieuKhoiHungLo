<!DOCTYPE html>

<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <meta name="theme-color" content="#BE1E2D">

    <!-- SEO & Social Media Metadata (Open Graph / Zalo / Facebook) -->
    <?php
    $pageTitle = isset($title) ? $title : 'Tuyển sinh Đại học Hùng Vương 2027 - Khởi đầu vững chắc';
    $pageDesc = $description ?? 'Cổng thông tin tuyển sinh chính thức của Trường Đại học Hùng Vương năm 2027. Đăng ký xét tuyển trực tuyến nhanh chóng, chính xác.';
    $pageUrl = url($_SERVER['REQUEST_URI']);
    $pageImage = url('/assets/img/Logo.png'); // Official Logo
    ?>
    <title><?= $pageTitle ?></title>
    <meta name="description" content="<?= $pageDesc ?>">
    <link rel="canonical" href="<?= $pageUrl ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= $pageUrl ?>">
    <meta property="og:title" content="<?= $pageTitle ?>">
    <meta property="og:description" content="<?= $pageDesc ?>">
    <meta property="og:image" content="<?= $pageImage ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= $pageUrl ?>">
    <meta property="twitter:title" content="<?= $pageTitle ?>">
    <meta property="twitter:description" content="<?= $pageDesc ?>">
    <meta property="twitter:image" content="<?= $pageImage ?>">

    <!-- Favicon & PWA Icons -->
    <link rel="icon" type="image/png" href="<?= url('/assets/img/Logo.png') ?>">
    <link rel="apple-touch-icon" href="<?= url('/assets/img/Logo.png') ?>">
    <link rel="manifest" href="<?= url('/manifest.json') ?>">

    <!-- Critical CSS (Local) -->
    <?php $tailwindPath = __DIR__ . '/../../../public/assets/css/tailwind.min.css'; ?>
    <link rel="stylesheet" href="<?= url('/assets/css/tailwind.min.css' . (file_exists($tailwindPath) ? '?v=' . filemtime($tailwindPath) : '')) ?>">

    <!-- HVU Components CSS (extracted from inline for browser caching) -->
    <?php $hvuCssPath = __DIR__ . '/../../../public/assets/css/hvu-components.css'; ?>
    <link rel="stylesheet" href="<?= url('/assets/css/hvu-components.css' . (file_exists($hvuCssPath) ? '?v=' . filemtime($hvuCssPath) : '')) ?>">

    <!-- DNS Prefetch + Preconnect for external resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <!-- Google Fonts (non-render-blocking with media swap) -->
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&family=Inter:wght@400;600&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    <!-- Font Awesome (preloaded for faster icon rendering) -->
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" integrity="sha384-iw3OoTErCYJJB9mCa8LNS2hbsQ7M3C0EpIsO/H5+EGAkPGc6rk+V8i04oW/K5xq0" crossorigin="anonymous" referrerpolicy="no-referrer" media="print" onload="this.media='all'">

    <!-- Alpine.js (for interactive components) — self-hosted v3.14.9 for reliability & speed -->
    <script defer src="<?= url('/assets/js/alpine-collapse.min.js') ?>"></script>
    <script defer src="<?= url('/assets/js/alpine.min.js') ?>"></script>

    <!-- Fallback for browsers with JS disabled -->
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha384-iw3OoTErCYJJB9mCa8LNS2hbsQ7M3C0EpIsO/H5+EGAkPGc6rk+V8i04oW/K5xq0" crossorigin="anonymous" referrerpolicy="no-referrer">
    </noscript>
</head>

<body class="text-gray-800 min-h-screen min-h-screen-dvh flex flex-col relative bg-slate-50">

    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-3 sm:px-4 py-2 sm:py-3">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="<?= url('/') ?>" class="flex items-center space-x-2.5 sm:space-x-3 min-w-0">
                    <img loading="lazy" src="<?= url('/assets/img/Logo.png') ?>" alt="Logo HVU" class="h-9 sm:h-10 md:h-12 flex-shrink-0">
                    <div class="md:hidden min-w-0">
                        <p class="text-xs font-bold text-hvu-red uppercase leading-tight truncate">Đại học Hùng Vương</p>
                        <p class="text-[10px] text-gray-500 leading-tight truncate">Cổng Tuyển sinh THV</p>
                    </div>
                    <div class="hidden md:block">
                        <h1 class="text-lg md:text-xl font-bold text-hvu-red uppercase leading-tight">Trường Đại học Hùng Vương - Mã trường THV</h1>
                        <p class="text-xs md:text-sm text-gray-600">Cổng Thông tin tuyển sinh</p>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center space-x-1 ml-auto">
                    <?php 
                    $headerMenus = (new \App\Models\Menu())->getActiveMenus('header_public');
                    $isLoggedIn = isset($_SESSION['user_id']);
                    
                    foreach ($headerMenus as $idx => $menu):
                        // Check visibility
                        if ($menu['visibility'] == 'guest_only' && $isLoggedIn) continue;
                        if ($menu['visibility'] == 'auth_only' && !$isLoggedIn) continue;
                        if ($menu['visibility'] == 'admin_only') continue; // Only for admin sidebar

                        $cssClass = $menu['css_class'] ?: 'text-gray-700 hover:text-hvu-red font-medium px-4 py-2';
                        $iconHtml = $menu['icon'] ? "<i class='fas {$menu['icon']} mr-1.5 opacity-80'></i> " : '';
                    ?>
                        <a href="<?= url($menu['url']) ?>" class="<?= htmlspecialchars($cssClass) ?>">
                            <?= $iconHtml ?><?= htmlspecialchars($menu['title']) ?>
                        </a>
                        
                        <?php if ($idx == 0 && !$isLoggedIn): // Optional separator logic if needed, or remove completely ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>

                <!-- Action Icons (Notification & Mobile Menu) -->
                <div class="flex items-center space-x-2 md:ml-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Notification Bell (Visible on All Devices) -->
                        <div class="relative" id="notification-container">
                            <button id="notification-bell" class="relative text-gray-500 hover:text-hvu-red px-2 py-2 rounded-md hover:bg-gray-50 transition text-xl">
                                <i class="fas fa-bell"></i>
                                <span id="notification-badge" class="hidden absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">0</span>
                            </button>
                            <!-- Dropdown -->
                            <div id="notification-dropdown" class="hidden absolute right-0 mt-2 w-[calc(100vw-2rem)] sm:w-80 max-w-sm bg-white rounded-xl shadow-xl border border-gray-100 z-50 max-h-96 overflow-hidden">
                                <div class="px-4 py-3 bg-white border-b">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-xl font-bold text-gray-900 tracking-tight">Thông báo</span>
                                        <button id="mark-all-read" class="text-xs text-blue-600 hover:text-blue-800 font-semibold transition">Đánh dấu tất cả đã đọc</button>
                                    </div>
                                    <!-- Tabs Facebook-style -->
                                    <div class="flex space-x-2">
                                        <button id="tab-all" onclick="switchNotifTab('all')" class="notif-tab active px-3 py-1.5 text-sm font-semibold rounded-full transition-all">
                                            Tất cả
                                        </button>
                                        <button id="tab-unread" onclick="switchNotifTab('unread')" class="notif-tab px-3 py-1.5 text-sm font-semibold rounded-full transition-all">
                                            Chưa đọc
                                        </button>
                                    </div>
                                </div>
                                <style>
                                    .notif-tab {
                                        color: #65676B;
                                    }

                                    .notif-tab:hover {
                                        background-color: #F2F3F5;
                                    }

                                    .notif-tab.active {
                                        background-color: #E7F3FF;
                                        color: #1877F2;
                                    }

                                    #notification-list { scrollbar-width: thin; scrollbar-color: #cbd5e1 #f8fafc; }
                                    #notification-list::-webkit-scrollbar {
                                        width: 6px;
                                    }

                                    #notification-list::-webkit-scrollbar-track {
                                        background: transparent;
                                    }

                                    #notification-list::-webkit-scrollbar-thumb {
                                        background: #d1d5db;
                                        border-radius: 10px;
                                    }
                                </style>
                                <div id="notification-list" class="overflow-y-auto max-h-72">
                                    <div class="p-4 text-center text-gray-400 text-sm">
                                        <i class="fas fa-spinner fa-spin mr-2"></i> Đang tải...
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- User Avatar Menu (Desktop Only) -->
                        <div class="relative hidden md:block ml-2" id="user-menu-container">
                            <?php
                            // Lấy avatar từ session cache — tránh DB query mỗi page load
                            $currentAvatar = '';
                            if (isset($_SESSION['user_id'])) {
                                // Nếu user_cached chứa avatar, dùng luôn; không cần query DB
                                if (isset($_SESSION['user_cached']['anh_dai_dien'])) {
                                    $currentAvatar = $_SESSION['user_cached']['anh_dai_dien'] ?? '';
                                } elseif (!isset($_SESSION['user_avatar_cached'])) {
                                    // Lần đầu tiên chưa có cache — query 1 lần duy nhất rồi lưu session
                                    try {
                                        $__db = \App\Core\Database::getInstance()->getConnection();
                                        $__stmt = $__db->prepare("SELECT anh_dai_dien FROM thi_sinh WHERE id = ?");
                                        $__stmt->execute([$_SESSION['user_id']]);
                                        $currentAvatar = $__stmt->fetchColumn() ?: '';
                                        $_SESSION['user_avatar_cached'] = $currentAvatar;
                                    } catch (\Exception $e) {
                                        $_SESSION['user_avatar_cached'] = '';
                                    }
                                } else {
                                    $currentAvatar = $_SESSION['user_avatar_cached'];
                                }
                            }
                            // If avatar is a full URL (Google Drive), use directly; otherwise prepend base URL
                            if ($currentAvatar) {
                                $avatarUrl = (strpos($currentAvatar, 'http') === 0) ? $currentAvatar : url('/' . $currentAvatar);
                            } else {
                                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['user_name'] ?? 'User') . '&background=E5E7EB&color=374151&bold=true';
                            }
                            // Đối với Admin
                            if (isset($_SESSION['admin_id'])) {
                                $avatarUrl = !empty($_SESSION['admin_avatar']) && file_exists($_SESSION['admin_avatar']) ? url('/' . $_SESSION['admin_avatar']) : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['admin_name'] ?? 'Admin') . '&background=4f46e5&color=fff';
                            }
                            ?>
                            <!-- Trigger Button -->
                            <button id="user-avatar-btn" class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 transition focus:outline-none focus:ring-2 focus:ring-hvu-red/30 relative">
                                <img src="<?= $avatarUrl ?>" alt="Avatar" class="w-10 h-10 rounded-full object-cover border border-gray-200" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name'] ?? $_SESSION['admin_name'] ?? 'User') ?>&background=E5E7EB&color=374151&bold=true'">
                                <!-- Small arrow at bottom right -->
                                <div class="absolute -bottom-1 -right-1 bg-gray-200 rounded-full w-4 h-4 flex items-center justify-center shadow-sm border-2 border-white">
                                    <i class="fas fa-chevron-down text-[8px] text-gray-700"></i>
                                </div>
                            </button>

                            <!-- Dropdown Menu -->
                            <?php
                            $headerSelectedTier = $_SESSION['selected_tier'] ?? '';
                            $headerProfileUrl = match ($headerSelectedTier) {
                                'thac_si' => url('/profile/thac-si/step1'),
                                'lien_thong' => url('/profile/lien-thong/step1'),
                                'dai_hoc' => url('/profile/step1'),
                                default => url('/profile/select-program'),
                            };
                            ?>
                            <div id="user-menu-dropdown" class="hidden absolute right-0 mt-3 w-[350px] bg-white rounded-xl shadow-[0_4px_25px_rgba(0,0,0,0.15)] border border-gray-100 z-50 overflow-hidden p-3" style="font-family: 'Inter', sans-serif;">
                                <!-- User Header Card -->
                                <div class="bg-white rounded-xl shadow-[0_2px_12px_rgba(0,0,0,0.06)] border border-gray-100 mb-2 p-1.5 relative">
                                    <div class="flex items-center space-x-3 p-2.5 rounded-lg hover:bg-gray-50 transition cursor-pointer" onclick="window.location.href='<?= $headerProfileUrl ?>'">
                                        <div class="w-10 h-10 rounded-full flex-shrink-0 border border-gray-200 overflow-hidden shadow-sm">
                                            <img src="<?= $avatarUrl ?>" alt="Avatar" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name'] ?? $_SESSION['admin_name'] ?? 'User') ?>&background=E5E7EB&color=374151&bold=true'">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-bold text-gray-900 text-[16px] truncate leading-tight"><?= htmlspecialchars($_SESSION['user_name']) ?></h3>
                                        </div>
                                    </div>
                                    <div class="px-2 pb-2 mt-1">
                                        <hr class="border-gray-200 mb-3">
                                        <a href="<?= $headerProfileUrl ?>" class="block w-full py-1.5 text-center bg-gray-100 hover:bg-gray-200 text-blue-600 font-semibold text-[14px] rounded-lg transition duration-200">
                                            Xem hồ sơ cá nhân
                                        </a>
                                    </div>
                                </div>

                                <!-- Menu Items -->
                                <div class="space-y-1 mt-3">
                                    <a href="<?= $headerProfileUrl ?>" class="flex items-center px-2 py-2 rounded-lg hover:bg-gray-100 transition duration-200 text-gray-900 font-medium text-[15px] group">
                                        <div class="w-9 h-9 rounded-full bg-gray-200 group-hover:bg-gray-300 flex items-center justify-center mr-3 transition duration-200">
                                            <i class="fas fa-cog text-[16px]"></i>
                                        </div>
                                        <span class="flex-1">Thông tin cá nhân</span>
                                        <i class="fas fa-chevron-right text-gray-400 text-[13px]"></i>
                                    </a>

                                    <a href="<?= url('/profile/select-program') ?>" class="flex items-center px-2 py-2 rounded-lg hover:bg-gray-100 transition duration-200 text-gray-900 font-medium text-[15px] group">
                                        <div class="w-9 h-9 rounded-full bg-gray-200 group-hover:bg-gray-300 flex items-center justify-center mr-3 transition duration-200">
                                            <i class="fas fa-layer-group text-[16px]"></i>
                                        </div>
                                        <span class="flex-1">Chuyển đổi bậc tuyển sinh</span>
                                        <i class="fas fa-chevron-right text-gray-400 text-[13px]"></i>
                                    </a>

                                    <a href="<?= url('/profile/change-password') ?>" class="flex items-center px-2 py-2 rounded-lg hover:bg-gray-100 transition duration-200 text-gray-900 font-medium text-[15px] group">
                                        <div class="w-9 h-9 rounded-full bg-gray-200 group-hover:bg-gray-300 flex items-center justify-center mr-3 transition duration-200">
                                            <i class="fas fa-shield-alt text-[16px]"></i>
                                        </div>
                                        <span class="flex-1">Đổi mật khẩu</span>
                                        <i class="fas fa-chevron-right text-gray-400 text-[13px]"></i>
                                    </a>

                                    <a href="<?= url('/logout') ?>" class="flex items-center px-2 py-2 rounded-lg hover:bg-gray-100 transition duration-200 text-gray-900 font-medium text-[15px] group">
                                        <div class="w-9 h-9 rounded-full bg-gray-200 group-hover:bg-gray-300 flex items-center justify-center mr-3 transition duration-200">
                                            <i class="fas fa-sign-out-alt text-[16px]"></i>
                                        </div>
                                        <span class="flex-1">Đăng xuất</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" type="button" aria-label="Mở menu" aria-expanded="false" aria-controls="mobile-menu" class="md:hidden touch-target p-2 rounded-lg text-gray-700 hover:text-hvu-red hover:bg-gray-100 transition focus:outline-none focus:ring-2 focus:ring-hvu-red/20 ml-1">
                        <svg id="mobile-menu-icon-open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                        <svg id="mobile-menu-icon-close" class="hidden w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay Panel (absolute so it never pushes main content down) -->
        <div id="mobile-menu" style="max-height: calc(100dvh - 60px);" class="hidden md:hidden absolute left-0 right-0 top-full bg-white border-t border-gray-100 border-b border-gray-200 rounded-b-2xl shadow-2xl z-50 overflow-y-auto px-3.5 py-3 flex flex-col space-y-1.5">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="py-2 px-2.5 text-gray-500 text-xs sm:text-sm border-b border-gray-100 mb-1 flex items-center justify-between">
                    <span>Xin chào, <b class="text-gray-800"><?= htmlspecialchars($_SESSION['user_name']) ?></b></span>
                </div>
            <?php endif; ?>

            <?php 
            foreach ($headerMenus as $menu):
                // Check visibility
                if ($menu['visibility'] == 'guest_only' && $isLoggedIn) continue;
                if ($menu['visibility'] == 'auth_only' && !$isLoggedIn) continue;
                if ($menu['visibility'] == 'admin_only') continue; 
                
                // Simplify classes for mobile view
                $mobileClass = 'block px-3.5 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg text-center font-medium';
                $menuClass = (string)($menu['css_class'] ?? '');
                if (strpos($menuClass, 'bg-hvu-red') !== false) {
                    $mobileClass = 'block px-3.5 py-2.5 text-sm bg-hvu-red text-white font-bold rounded-lg text-center shadow-sm';
                } elseif (strpos($menuClass, 'hvu-btn-primary') !== false) {
                    $mobileClass = 'block px-3.5 py-2.5 text-sm bg-blue-50 text-blue-700 font-bold rounded-lg';
                }

                $iconHtml = $menu['icon'] ? "<i class='fas {$menu['icon']} mr-1.5 opacity-80'></i> " : '';
            ?>
                <a href="<?= url($menu['url']) ?>" class="<?= $mobileClass ?>">
                    <?= $iconHtml ?><?= htmlspecialchars($menu['title']) ?>
                </a>
            <?php endforeach; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="border-t border-gray-100 mt-1.5 pt-1.5 space-y-0.5">
                    <a href="<?= $headerProfileUrl ?? url('/profile/select-program') ?>" class="block px-3.5 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium"><i class="fas fa-user-circle mr-2 text-gray-400"></i> Thông tin cá nhân</a>
                    <a href="<?= url('/profile/select-program') ?>" class="block px-3.5 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium"><i class="fas fa-layer-group mr-2 text-gray-400"></i> Chuyển đổi bậc tuyển sinh</a>
                    <a href="<?= url('/profile/change-password') ?>" class="block px-3.5 py-2.5 text-sm text-gray-700 hover:bg-gray-50 rounded-lg font-medium"><i class="fas fa-key mr-2 text-gray-400"></i> Đổi mật khẩu</a>
                    <a href="<?= url('/logout') ?>" class="block px-3.5 py-2.5 text-sm text-red-600 hover:bg-red-50 rounded-lg font-medium"><i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất</a>
                </div>
            <?php endif; ?>
        </div>
    </header>
    <div id="mobile-menu-backdrop" style="background-color: rgba(15, 23, 42, 0.35);" class="hidden md:hidden fixed inset-0 z-40" aria-hidden="true"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle Dropdown Menu Avatar
            const userBtn = document.getElementById('user-avatar-btn');
            const userDropdown = document.getElementById('user-menu-dropdown');
            const notifDropdown = document.getElementById('notification-dropdown');

            if (userBtn && userDropdown) {
                userBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    // Close notification if it's open
                    if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
                        notifDropdown.classList.add('hidden');
                    }
                    userDropdown.classList.toggle('hidden');
                });

                // Close dropdowns on outside click
                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target) && e.target !== userBtn) {
                        userDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>

    <?php $mainClass = $mainClass ?? 'flex-grow container mx-auto px-4 py-6 md:py-8'; ?>
    <main class="<?= $mainClass ?>">