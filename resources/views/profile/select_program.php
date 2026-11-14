<?php
$title = "Chọn bậc đào tạo tuyển sinh - Trường Đại học Hùng Vương";
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-screen bg-gray-50 py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header banner -->
        <div class="text-center mb-10">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-3">
                <i class="fas fa-university mr-1.5"></i> Cổng thông tin tuyển sinh trực tuyến
            </span>
            <h1 class="text-2xl sm:text-3xl font-semibold text-gray-900 tracking-tight">
                Lựa chọn bậc đào tạo đăng ký xét tuyển
            </h1>
            <p class="mt-2 text-sm text-gray-600 max-w-xl mx-auto">
                Vui lòng chọn bậc đào tạo phù hợp với văn bằng và nguyện vọng học tập của bạn tại Trường Đại học Hùng Vương.
            </p>
        </div>

        <!-- 3 Cards for 3 Admission Tiers -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Card 1: Đại học chính quy -->
            <div class="bg-white rounded-lg border border-gray-200 hover:border-blue-500 transition-all shadow-sm hover:shadow-md p-6 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-xl mb-4 border border-blue-100">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Đại học chính quy</h3>
                    <p class="text-xs text-blue-700 font-medium mb-3">Dành cho học sinh tốt nghiệp THPT</p>
                    <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                        Xét tuyển dựa trên học bạ THPT (lớp 10, 11, 12), điểm thi tốt nghiệp THPT hoặc điểm thi năng khiếu.
                    </p>
                    <ul class="text-xs text-gray-500 space-y-1.5 mb-6">
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Xét tuyển theo tổ hợp môn</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Đăng ký nhiều nguyện vọng</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Tự động tính điểm tối ưu</li>
                    </ul>
                </div>
                <a href="<?= url('/profile/step1') ?>" 
                   class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-blue-700 hover:border-blue-300 transition">
                    Tiếp tục hồ sơ ĐH <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>

            <!-- Card 2: Đại học Liên thông / VLVH -->
            <div class="bg-white rounded-lg border-2 border-emerald-500 hover:border-emerald-600 transition-all shadow-sm hover:shadow-md p-6 flex flex-col justify-between relative">
                <span class="absolute -top-3 right-4 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-emerald-600 text-white shadow-sm">
                    Đang mở đăng ký
                </span>
                <div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl mb-4 border border-emerald-100">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Đại học Liên thông</h3>
                    <p class="text-xs text-emerald-700 font-medium mb-3">Trung cấp, Cao đẳng lên Đại học</p>
                    <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                        Xét tuyển dựa trên bảng điểm tốt nghiệp toàn khóa (TBCHT) kết hợp điểm ưu tiên đối tượng.
                    </p>
                    <ul class="text-xs text-gray-500 space-y-1.5 mb-6">
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Điểm XT = TBCHT + Điểm ƯT</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Hệ Vừa làm vừa học linh hoạt</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Áp dụng cho liên kết đào tạo</li>
                    </ul>
                </div>
                <a href="<?= url('/profile/lien-thong/step1') ?>" 
                   class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-emerald-600 text-white rounded-md text-sm font-medium hover:bg-emerald-700 transition shadow-sm">
                    Đăng ký Liên thông <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>

            <!-- Card 3: Thạc sĩ (Sau đại học) -->
            <div class="bg-white rounded-lg border-2 border-indigo-500 hover:border-indigo-600 transition-all shadow-sm hover:shadow-md p-6 flex flex-col justify-between relative">
                <span class="absolute -top-3 right-4 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-indigo-600 text-white shadow-sm">
                    Xét hồ sơ & Ngoại ngữ
                </span>
                <div>
                    <div class="w-12 h-12 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center text-xl mb-4 border border-indigo-100">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Tuyển sinh Thạc sĩ</h3>
                    <p class="text-xs text-indigo-700 font-medium mb-3">Trình độ Sau đại học</p>
                    <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                        Xét tuyển hồ sơ kết hợp chuẩn ngoại ngữ đầu vào (B1/VSTEP/IELTS) và đối tượng công tác.
                    </p>
                    <ul class="text-xs text-gray-500 space-y-1.5 mb-6">
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Xét tuyển hồ sơ (không thi tuyển)</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> ĐK Bổ sung kiến thức nếu ngành gần</li>
                        <li class="flex items-center"><i class="fas fa-check text-emerald-600 mr-2 text-[10px]"></i> Xuất mẫu Sơ yếu lý lịch chuẩn HVU</li>
                    </ul>
                </div>
                <a href="<?= url('/profile/thac-si/step1') ?>" 
                   class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 transition shadow-sm">
                    Đăng ký Thạc sĩ <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </a>
            </div>

        </div>

        <!-- Support footer note -->
        <div class="mt-10 bg-white border border-gray-200 rounded-lg p-4 text-xs text-gray-600 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                <span>Bạn có thể quay lại trang này bất kỳ lúc nào để chuyển đổi hoặc bổ sung hồ sơ các hệ đào tạo khác.</span>
            </div>
            <a href="<?= url('/profile/step1') ?>" class="text-blue-600 hover:underline font-medium ml-4 shrink-0">Về hồ sơ chính</a>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
