<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\HoSoThacSi;
use App\Models\ChuyenNganhThacSi;
use App\Repositories\ThiSinhRepository;
use App\Core\FileUploader;
use App\Services\NgoaiNguConverterService;
use App\Services\ThacSiScoreService;

class ProfileThacSiController extends Controller
{
    protected ThiSinhRepository $thiSinhRepo;
    protected HoSoThacSi $hoSoThacSiModel;
    protected ChuyenNganhThacSi $chuyenNganhModel;
    protected $user;

    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect(url('/login'));
        }
        $_SESSION['selected_tier'] = 'thac_si';

        $this->thiSinhRepo = new ThiSinhRepository();
        $this->hoSoThacSiModel = new HoSoThacSi();
        $this->chuyenNganhModel = new ChuyenNganhThacSi();

        if (!isset($_SESSION['user_cached']) || $_SESSION['user_cached_cccd'] !== $_SESSION['cccd']) {
            $this->user = $this->thiSinhRepo->findByCCCD($_SESSION['cccd']);
            $_SESSION['user_cached'] = $this->user;
            $_SESSION['user_cached_cccd'] = $_SESSION['cccd'];
        } else {
            $this->user = $_SESSION['user_cached'];
        }
    }

    public function index()
    {
        $this->guardTierRegistration('thac_si');
        $this->redirect(url('/profile/thac-si/step1'));
    }

    /**
     * Step 1: Thông tin cá nhân, công tác & lý lịch gia đình
     */
    public function step1()
    {
        $this->guardTierRegistration('thac_si');
        $_SESSION['selected_tier'] = 'thac_si';
        $masterData = new \App\Models\MasterData();
        $provinces = $masterData->getProvinces();
        $hoSo = $this->hoSoThacSiModel->findByCccd($this->user['so_cccd']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $maTinhHoKhau = trim($_POST['ma_tinh_ho_khau'] ?? '');
            $maTinhThuongTru = trim($_POST['ma_tinh_thuong_tru'] ?? '');
            $maXaThuongTru = trim($_POST['ma_xa_thuong_tru'] ?? '');
            $diaChiChiTiet = trim($_POST['address'] ?? '');

            // Resolve full contact address string for legacy print/export columns
            $tenTinhContact = '';
            foreach ($provinces as $p) {
                if ((string)$p['ma_tinh'] === $maTinhThuongTru) {
                    $tenTinhContact = $p['ten_tinh'];
                    break;
                }
            }
            $tenXaContact = '';
            if ($maTinhThuongTru !== '' && $maXaThuongTru !== '') {
                foreach ($masterData->getWards($maTinhThuongTru) as $w) {
                    if ((string)$w['ma_xa'] === $maXaThuongTru) {
                        $tenXaContact = $w['ten_xa'];
                        break;
                    }
                }
            }
            $fullContactAddress = implode(', ', array_filter([$diaChiChiTiet, $tenXaContact, $tenTinhContact], fn($v) => $v !== ''));

            // Update shared candidate profile (thi_sinh)
            $updateUser = [
                'ho_va_ten' => trim($_POST['fullname'] ?? ''),
                'ngay_sinh' => $_POST['ngay_sinh'] ?? $_POST['dob'] ?? null,
                'gioi_tinh' => $_POST['gioi_tinh'] ?? $_POST['gender'] ?? 'Nam',
                'dien_thoai' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'dan_toc' => trim($_POST['dan_toc'] ?? 'Kinh'),
                'ma_tinh_ho_khau' => $maTinhHoKhau ?: null,
                'ma_tinh_thuong_tru' => $maTinhThuongTru ?: null,
                'ma_xa_thuong_tru' => $maXaThuongTru ?: null,
                'dia_chi_chi_tiet' => $diaChiChiTiet ?: null,
            ];
            $this->thiSinhRepo->updateFullProfile($this->user['so_cccd'], $updateUser);
            unset($_SESSION['user_cached'], $_SESSION['user_cached_cccd']);

            $saveData = array_merge($hoSo ?: ['so_cccd' => $this->user['so_cccd']], [
                'noi_sinh' => trim($_POST['noi_sinh'] ?? '') ?: null,
                'ngay_cap_cccd' => !empty($_POST['ngay_cap_cccd']) ? $_POST['ngay_cap_cccd'] : null,
                'noi_cap_cccd' => trim($_POST['noi_cap_cccd'] ?? '') ?: null,
                'cho_o_hien_nay' => $fullContactAddress ?: ($hoSo['cho_o_hien_nay'] ?? null),
                'dia_chi_lien_he' => $fullContactAddress ?: ($hoSo['dia_chi_lien_he'] ?? null),
                'ton_giao' => trim($_POST['ton_giao'] ?? 'Không'),
                'thanh_phan_gia_dinh' => trim($_POST['thanh_phan_gia_dinh'] ?? ''),
                'trinh_do_van_hoa' => trim($_POST['trinh_do_van_hoa'] ?? '12/12'),
                'ngay_vao_dang' => !empty($_POST['ngay_vao_dang']) ? $_POST['ngay_vao_dang'] : null,
                'tinh_trang_suc_khoe' => trim($_POST['tinh_trang_suc_khoe'] ?? 'Tốt'),
                'doi_tuong_du_thi' => $_POST['doi_tuong_du_thi'] ?? 'tu_do',
                'co_quan_cong_tac' => trim($_POST['co_quan_cong_tac'] ?? '') ?: null,
                'nghe_nghiep' => trim($_POST['nghe_nghiep'] ?? '') ?: null,
                'phong_ban' => trim($_POST['phong_ban'] ?? '') ?: null,
                'chuc_vu' => trim($_POST['chuc_vu'] ?? '') ?: null,
                'dien_can_bo' => $_POST['dien_can_bo'] ?? null,
                'tham_nien_nam' => intval($_POST['tham_nien_nam'] ?? 0),
                'thoi_gian_bat_dau_cong_tac' => trim($_POST['thoi_gian_bat_dau_cong_tac'] ?? '') ?: null,
                'dien_thoai_co_quan' => trim($_POST['dien_thoai_co_quan'] ?? '') ?: null,
                'ho_ten_bo' => trim($_POST['ho_ten_bo'] ?? '') ?: null,
                'nam_sinh_bo' => !empty($_POST['nam_sinh_bo']) ? intval($_POST['nam_sinh_bo']) : null,
                'nghe_nghiep_bo' => trim($_POST['nghe_nghiep_bo'] ?? '') ?: null,
                'cho_o_bo' => trim($_POST['cho_o_bo'] ?? '') ?: null,
                'ho_ten_me' => trim($_POST['ho_ten_me'] ?? '') ?: null,
                'nam_sinh_me' => !empty($_POST['nam_sinh_me']) ? intval($_POST['nam_sinh_me']) : null,
                'nghe_nghiep_me' => trim($_POST['nghe_nghiep_me'] ?? '') ?: null,
                'cho_o_me' => trim($_POST['cho_o_me'] ?? '') ?: null,
                'ho_ten_vo_chong' => trim($_POST['ho_ten_vo_chong'] ?? '') ?: null,
                'nam_sinh_vo_chong' => !empty($_POST['nam_sinh_vo_chong']) ? intval($_POST['nam_sinh_vo_chong']) : null,
                'nghe_nghiep_vo_chong' => trim($_POST['nghe_nghiep_vo_chong'] ?? '') ?: null,
                'cho_o_vo_chong' => trim($_POST['cho_o_vo_chong'] ?? '') ?: null,
            ]);

            $this->hoSoThacSiModel->save($saveData);
            $this->redirect(url('/profile/thac-si/step2'));
            return;
        }

        $this->view('profile/thac_si/step1', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'provinces' => $provinces,
            'activeStep' => 1
        ]);
    }

    /**
     * Step 2: Văn bằng Đại học & Điểm tốt nghiệp
     */
    public function step2()
    {
        $this->guardTierRegistration('thac_si');
        $hoSo = $this->hoSoThacSiModel->findByCccd($this->user['so_cccd']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $loaiNganh = $_POST['loai_nganh_tot_nghiep'] ?? 'nganh_dung';
            if (!in_array($loaiNganh, ['nganh_dung', 'nganh_gan', 'nganh_khac'])) {
                $loaiNganh = 'nganh_dung';
            }
            $diemThang4 = isset($_POST['diem_tb_thang_4']) && $_POST['diem_tb_thang_4'] !== '' ? floatval($_POST['diem_tb_thang_4']) : null;
            $diemThang10 = floatval($_POST['diem_tb_toan_khoa'] ?? 0);
            if ($diemThang10 <= 0 && $diemThang4 !== null && $diemThang4 > 0) {
                $diemThang10 = ThacSiScoreService::convertGpa4To10($diemThang4);
            }

            $saveData = array_merge($hoSo ?: ['so_cccd' => $this->user['so_cccd']], [
                'truong_tot_nghiep' => trim($_POST['truong_tot_nghiep'] ?? ''),
                'nganh_tot_nghiep' => trim($_POST['nganh_tot_nghiep'] ?? ''),
                'he_dao_tao_dh' => trim($_POST['he_dao_tao_dh'] ?? 'Chính quy'),
                'nam_tot_nghiep' => intval($_POST['nam_tot_nghiep'] ?? date('Y')),
                'loai_tot_nghiep' => $_POST['loai_tot_nghiep'] ?? 'Khá',
                'diem_tb_toan_khoa' => $diemThang10,
                'diem_tb_thang_4' => $diemThang4,
                'loai_nganh_tot_nghiep' => $loaiNganh,
                'can_hoc_bo_sung' => ($loaiNganh !== 'nganh_dung') || ($hoSo['can_hoc_bo_sung'] ?? false),
            ]);

            $this->hoSoThacSiModel->save($saveData);
            $this->redirect(url('/profile/thac-si/step3'));
            return;
        }

        $this->view('profile/thac_si/step2', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'activeStep' => 2
        ]);
    }

    /**
     * Step 3: Ngoại ngữ & Đối tượng ưu tiên
     */
    public function step3()
    {
        $this->guardTierRegistration('thac_si');
        $hoSo = $this->hoSoThacSiModel->findByCccd($this->user['so_cccd']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $mienNn = isset($_POST['dien_mien_ngoai_ngu']) && $_POST['dien_mien_ngoai_ngu'] == '1';
            $loaiCc = trim($_POST['loai_chung_chi_nn'] ?? '');
            $diemCc = trim($_POST['diem_chung_chi_nn'] ?? '');

            $diemNnQuyDoi = 5.0;
            if ($mienNn) {
                $diemNnQuyDoi = 8.5;
            } elseif (!empty($loaiCc) && !empty($diemCc)) {
                $diemNnQuyDoi = NgoaiNguConverterService::convertToScore($loaiCc, $diemCc);
            }

            $uuTienData = [
                'uu_tien_kv1_2nam' => isset($_POST['uu_tien_kv1_2nam']),
                'uu_tien_thuong_binh' => isset($_POST['uu_tien_thuong_binh']),
                'uu_tien_con_liet_si' => isset($_POST['uu_tien_con_liet_si']),
                'uu_tien_anh_hung' => isset($_POST['uu_tien_anh_hung']),
                'uu_tien_dan_toc_kv1' => isset($_POST['uu_tien_dan_toc_kv1']),
                'uu_tien_chat_doc_da_cam' => isset($_POST['uu_tien_chat_doc_da_cam']),
            ];
            $diemUt = ThacSiScoreService::calculateDiemUuTien($uuTienData);

            $saveData = array_merge($hoSo ?: ['so_cccd' => $this->user['so_cccd']], $uuTienData, [
                'dien_mien_ngoai_ngu' => $mienNn,
                'ly_do_mien_ngoai_ngu' => $mienNn ? (trim($_POST['ly_do_mien_ngoai_ngu'] ?? '') ?: null) : null,
                'dang_ky_thi_b1' => !$mienNn && empty($loaiCc) && isset($_POST['dang_ky_thi_b1']),
                'loai_chung_chi_nn' => $loaiCc ?: null,
                'diem_chung_chi_nn' => $diemCc ?: null,
                'ngay_cap_chung_chi' => !empty($_POST['ngay_cap_chung_chi']) ? $_POST['ngay_cap_chung_chi'] : null,
                'diem_nn_quy_doi' => $diemNnQuyDoi,
                'diem_uu_tien' => $diemUt,
            ]);

            $this->hoSoThacSiModel->save($saveData);
            $this->redirect(url('/profile/thac-si/step4'));
            return;
        }

        $this->view('profile/thac_si/step3', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'activeStep' => 3
        ]);
    }

    /**
     * Step 4: Tải lên hồ sơ minh chứng
     */
    public function step4()
    {
        $this->guardTierRegistration('thac_si');
        $hoSo = $this->hoSoThacSiModel->findByCccd($this->user['so_cccd']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $uploadDir = dirname(__DIR__, 2) . '/public/uploads/thac_si/' . $this->user['so_cccd'];
            $uploader = new FileUploader($uploadDir);
            $uploader->setAllowedMimes([
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'pdf' => 'application/pdf',
            ]);
            $uploader->setMaxSize(10 * 1024 * 1024);

            $filesUpdate = [];
            $fileFields = [
                'file_so_yeu_ly_lich', 'file_bang_dai_hoc', 'file_bang_diem_dh',
                'file_chung_chi_nn', 'file_giay_uu_tien', 'file_quyet_dinh_cu_di_hoc',
                'file_cccd', 'file_anh_3x4', 'file_don_bskt'
            ];

            foreach ($fileFields as $field) {
                if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                    $uploadedName = $uploader->upload($_FILES[$field], $field . '_' . time());
                    if ($uploadedName !== false) {
                        $filesUpdate[$field] = '/uploads/thac_si/' . $this->user['so_cccd'] . '/' . $uploadedName;
                    }
                }
            }

            if (!empty($filesUpdate)) {
                $saveData = array_merge($hoSo ?: ['so_cccd' => $this->user['so_cccd']], $filesUpdate);
                $this->hoSoThacSiModel->save($saveData);
            }

            $this->redirect(url('/profile/thac-si/step5'));
            return;
        }

        $this->view('profile/thac_si/step4', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'activeStep' => 4
        ]);
    }

    /**
     * Step 5: Chọn chuyên ngành Thạc sĩ & Xác nhận nộp hồ sơ
     */
    public function step5()
    {
        $this->guardTierRegistration('thac_si');
        $hoSo = $this->hoSoThacSiModel->findByCccd($this->user['so_cccd']);
        $chuyenNganhList = $this->chuyenNganhModel->getAllActive();

        $db = \App\Core\Database::getInstance()->getConnection();
        $dotList = $db->query("
            SELECT id, ten_dot, COALESCE(nam_tuyen_sinh, dm_nam_tuyen_sinh_nam, 2027) AS nam_tuyen_sinh
            FROM dot_tuyen_sinh
            WHERE he_dao_tao = 'thac_si' AND kich_hoat IS TRUE
            ORDER BY nam_tuyen_sinh DESC, id DESC
        ")->fetchAll(\PDO::FETCH_ASSOC);

        if (empty($dotList)) {
            $dotList = $db->query("
                SELECT id, ten_dot, COALESCE(nam_tuyen_sinh, dm_nam_tuyen_sinh_nam, 2027) AS nam_tuyen_sinh
                FROM dot_tuyen_sinh
                WHERE kich_hoat IS TRUE
                ORDER BY nam_tuyen_sinh DESC, id DESC
            ")->fetchAll(\PDO::FETCH_ASSOC);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $maCn = trim($_POST['chuyen_nganh_dang_ky'] ?? '');
            $ctDaoTao = $_POST['chuong_trinh_dao_tao'] ?? ($hoSo['chuong_trinh_dao_tao'] ?? 'ung_dung');
            $heDaoTao = $_POST['he_dao_tao_dang_ky'] ?? ($hoSo['he_dao_tao_dang_ky'] ?? 'chinh_quy');

            $postedDotId = !empty($_POST['dot_tuyen_sinh_id']) ? intval($_POST['dot_tuyen_sinh_id']) : 0;
            $validDotIds = array_map(fn($d) => (int)$d['id'], $dotList);
            $dotId = in_array($postedDotId, $validDotIds, true) ? $postedDotId : ($dotList[0]['id'] ?? null);

            if (!empty($maCn)) {
                $saveData = array_merge($hoSo ?: ['so_cccd' => $this->user['so_cccd']], [
                    'dot_tuyen_sinh_id' => $dotId,
                    'chuyen_nganh_dang_ky' => $maCn,
                    'chuong_trinh_dao_tao' => $ctDaoTao,
                    'he_dao_tao_dang_ky' => $heDaoTao,
                    'can_hoc_bo_sung' => isset($_POST['can_hoc_bo_sung']),
                    'mon_hoc_bo_sung' => trim($_POST['mon_hoc_bo_sung'] ?? '') ?: null,
                ]);

                $this->hoSoThacSiModel->save($saveData);
            }

            $_SESSION['flash_success'] = 'Hồ sơ tuyển sinh trình độ Thạc sĩ của bạn đã được ghi nhận thành công!';
            $this->redirect(url('/application/index?tier=thac_si'));
            return;
        }

        $this->view('profile/thac_si/step5', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'dotList' => $dotList,
            'chuyenNganhList' => $chuyenNganhList,
            'chuyenNganhs' => $chuyenNganhList,
            'activeStep' => 5
        ]);
    }

    /**
     * In Đơn đăng ký dự tuyển Thạc sĩ
     */
    public function printDon()
    {
        $hoSo = $this->hoSoThacSiModel->findByCccd($this->user['so_cccd']);
        if (!$hoSo) {
            $this->redirect(url('/profile/thac-si/step1'));
            return;
        }

        // Lấy tên chuyên ngành nếu có
        if (!empty($hoSo['chuyen_nganh_dang_ky'])) {
            $cn = $this->chuyenNganhModel->findByCode($hoSo['chuyen_nganh_dang_ky']);
            $hoSo['ten_chuyen_nganh'] = $cn['ten_chuyen_nganh'] ?? $hoSo['chuyen_nganh_dang_ky'];
        }

        $userForPrint = $this->enrichPrintAddressFields($this->user, $hoSo);

        $this->view('profile/thac_si/print_don', [
            'user' => $userForPrint,
            'hoSo' => $hoSo,
        ]);
    }

    /**
     * In Sơ yếu lý lịch ứng viên Thạc sĩ
     */
    public function printLyLich()
    {
        $hoSo = $this->hoSoThacSiModel->findByCccd($this->user['so_cccd']);
        if (!$hoSo) {
            $this->redirect(url('/profile/thac-si/step1'));
            return;
        }

        $userForPrint = $this->enrichPrintAddressFields($this->user, $hoSo);

        $this->view('profile/thac_si/print_ly_lich', [
            'user' => $userForPrint,
            'hoSo' => $hoSo,
        ]);
    }

    /**
     * Populate province-based permanent residence label for A4 printed forms without duplicating inputs.
     */
    private function enrichPrintAddressFields(array $user, array $hoSo): array
    {
        if (empty($user['dia_chi_thuong_tru']) && !empty($user['ma_tinh_ho_khau'])) {
            $masterData = new \App\Models\MasterData();
            foreach ($masterData->getProvinces() as $p) {
                if ((string)$p['ma_tinh'] === (string)$user['ma_tinh_ho_khau']) {
                    $user['dia_chi_thuong_tru'] = $p['ten_tinh'];
                    break;
                }
            }
        }
        return $user;
    }
}
