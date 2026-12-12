<?php
$title = "Chọn bậc đào tạo tuyển sinh - Trường Đại học Hùng Vương";
$mainClass = 'flex-grow w-full bg-gray-50';
include __DIR__ . '/../layouts/header.php';
?>

<div class="bg-gray-50 pt-3 pb-4 sm:pt-4 sm:pb-5">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header banner -->
        <div class="text-center mb-4 sm:mb-5">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-hvu-red mb-1.5 sm:mb-2">
                <i class="fas fa-university mr-1.5"></i> CỔNG TUYỂN SINH TRỰC TUYẾN TRƯỜNG ĐẠI HỌC HÙNG VƯƠNG
            </span>
            <h1 class="text-xl sm:text-2xl md:text-3xl font-black text-gray-900 tracking-tight uppercase">
                Lựa chọn bậc đào tạo đăng ký
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-gray-600 max-w-xl mx-auto">
                Chọn chương trình đào tạo phù hợp để tiếp tục hoàn thiện hồ sơ xét tuyển trực tuyến.
            </p>
        </div>

        <!-- 3 Cards for 3 Admission Tiers -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">

            <!-- Card 1: Đại học chính quy -->
            <div class="bg-white rounded-2xl border border-gray-200 hover:border-hvu-red transition-all shadow-sm p-4 sm:p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-2.5 sm:mb-3">
                        <div class="w-10 h-10 rounded-xl bg-red-50 text-hvu-red flex items-center justify-center text-lg border border-red-100 flex-shrink-0">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-hvu-red bg-red-50 px-2 py-0.5 rounded">Hệ Chính quy</span>
                            <h3 class="text-sm sm:text-base font-black text-gray-900 leading-tight md:whitespace-nowrap">Đại học chính quy</h3>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mb-2.5 sm:mb-3 leading-relaxed">
                        Dành cho học sinh tốt nghiệp THPT. Xét tuyển theo Học bạ, Điểm thi tốt nghiệp THPT hoặc Chứng chỉ quốc tế.
                    </p>
                    <ul class="text-xs text-gray-600 space-y-1 mb-3.5 sm:mb-4">
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Xét tuyển theo tổ hợp môn</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Tự động tính điểm tối ưu nhất</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Đăng ký nhiều nguyện vọng</li>
                    </ul>
                </div>
                <a href="<?= url('/profile/step1') ?>" 
                   class="inline-flex items-center justify-center w-full px-3 py-2.5 bg-hvu-red text-white rounded-xl text-xs sm:text-[13px] font-bold uppercase tracking-wide md:whitespace-nowrap hover:bg-red-700 shadow-md shadow-red-200 transition">
                    Tiếp tục hồ sơ ĐH <i class="fas fa-arrow-right ml-1.5 text-xs"></i>
                </a>
            </div>

            <!-- Card 2: Đại học Liên thông / VLVH -->
            <div class="bg-white rounded-2xl border-2 border-emerald-500 hover:border-emerald-600 transition-all shadow-sm p-4 sm:p-5 flex flex-col justify-between relative">
                <span class="absolute -top-2.5 right-4 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white shadow-sm">
                    Đang mở đợt
                </span>
                <div>
                    <div class="flex items-center gap-2.5 mb-2.5 sm:mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-lg border border-emerald-100 flex-shrink-0">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Hệ VLVH</span>
                            <h3 class="text-sm sm:text-base font-black text-gray-900 leading-tight md:whitespace-nowrap">Đại học Liên thông</h3>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mb-2.5 sm:mb-3 leading-relaxed">
                        Từ Trung cấp, Cao đẳng lên Đại học. Xét tuyển theo điểm TBCHT toàn khóa kết hợp ưu tiên.
                    </p>
                    <ul class="text-xs text-gray-600 space-y-1 mb-3.5 sm:mb-4">
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Xét tuyển hồ sơ (không thi)</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Lịch học linh hoạt cuối tuần</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Bằng ĐH chuẩn quốc gia</li>
                    </ul>
                </div>
                <a href="<?= url('/profile/lien-thong/step1') ?>" 
                   class="inline-flex items-center justify-center w-full px-3 py-2.5 bg-emerald-600 text-white rounded-xl text-xs sm:text-[13px] font-bold uppercase tracking-wide md:whitespace-nowrap hover:bg-emerald-700 shadow-md shadow-emerald-200 transition">
                    Đăng ký Liên thông <i class="fas fa-arrow-right ml-1.5 text-xs"></i>
                </a>
            </div>

            <!-- Card 3: Thạc sĩ (Sau đại học) -->
            <div class="bg-white rounded-2xl border-2 border-blue-600 hover:border-blue-700 transition-all shadow-sm p-4 sm:p-5 flex flex-col justify-between relative">
                <span class="absolute -top-2.5 right-4 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-600 text-white shadow-sm">
                    Xét hồ sơ & Ngoại ngữ
                </span>
                <div>
                    <div class="flex items-center gap-2.5 mb-2.5 sm:mb-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-lg border border-blue-100 flex-shrink-0">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2 py-0.5 rounded">Sau đại học</span>
                            <h3 class="text-sm sm:text-base font-black text-gray-900 leading-tight md:whitespace-nowrap">Tuyển sinh Thạc sĩ</h3>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mb-2.5 sm:mb-3 leading-relaxed">
                        Dành cho người có bằng Đại học. Xét kết quả tốt nghiệp ĐH kết hợp chuẩn ngoại ngữ B1/VSTEP.
                    </p>
                    <ul class="text-xs text-gray-600 space-y-1 mb-3.5 sm:mb-4">
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Xét tuyển hồ sơ (không thi tuyển)</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> ĐK Bổ sung kiến thức nếu ngành gần</li>
                        <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> Xuất mẫu Sơ yếu lý lịch chuẩn HVU</li>
                    </ul>
                </div>
                <a href="<?= url('/profile/thac-si/step1') ?>" 
                   class="inline-flex items-center justify-center w-full px-3 py-2.5 bg-blue-600 text-white rounded-xl text-xs sm:text-[13px] font-bold uppercase tracking-wide md:whitespace-nowrap hover:bg-blue-700 shadow-md shadow-blue-200 transition">
                    Đăng ký Thạc sĩ <i class="fas fa-arrow-right ml-1.5 text-xs"></i>
                </a>
            </div>

        </div>

        <!-- Support footer note -->
        <div class="mt-4 sm:mt-5 bg-white border border-gray-200 rounded-xl p-2.5 sm:p-3 text-xs text-gray-600 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <div class="flex items-center space-x-2">
                <i class="fas fa-info-circle text-hvu-red text-sm flex-shrink-0"></i>
                <span>Bạn có thể quay lại trang này bất kỳ lúc nào để chuyển đổi hoặc bổ sung hồ sơ các hệ đào tạo khác.</span>
            </div>
            <a href="<?= url('/profile/step1') ?>" class="text-hvu-red font-bold hover:underline shrink-0">Về hồ sơ chính</a>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
