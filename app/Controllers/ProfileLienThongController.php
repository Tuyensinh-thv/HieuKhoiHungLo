<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\HoSoLienThong;
use App\Models\AdmissionSession;
use App\Repositories\ThiSinhRepository;
use App\Core\FileUploader;

class ProfileLienThongController extends Controller
{
    protected ThiSinhRepository $thiSinhRepo;
    protected HoSoLienThong $hoSoLienThongModel;
    protected $user;

    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect(url('/login'));
        }
        $_SESSION['selected_tier'] = 'lien_thong';

        $this->thiSinhRepo = new ThiSinhRepository();
        $this->hoSoLienThongModel = new HoSoLienThong();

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
        $this->guardTierRegistration('lien_thong');
        $this->redirect(url('/profile/lien-thong/step1'));
    }

    /**
     * Step 1: Thông tin cá nhân & Địa chỉ
     */
    public function step1()
    {
        $this->guardTierRegistration('lien_thong');
        $_SESSION['selected_tier'] = 'lien_thong';
        $masterData = new \App\Models\MasterData();
        $provinces = $masterData->getProvinces();
        $hoSo = $this->hoSoLienThongModel->findByCccd($this->user['so_cccd']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            // Cập nhật thông tin thí sinh
            $updateData = [
                'ho_va_ten' => trim($_POST['fullname'] ?? ''),
                'ngay_sinh' => $_POST['ngay_sinh'] ?? $_POST['dob'] ?? null,
                'gioi_tinh' => $_POST['gioi_tinh'] ?? $_POST['gender'] ?? 'Nam',
                'dien_thoai' => trim($_POST['phone'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'dan_toc' => trim($_POST['dan_toc'] ?? 'Kinh'),
                'dia_chi_thuong_tru' => trim($_POST['ho_khau_thuong_tru'] ?? $_POST['address'] ?? ''),
                'ma_tinh_thuong_tru' => $_POST['ma_tinh_thuong_tru'] ?? null,
            ];

            $this->thiSinhRepo->updateByCCCD($this->user['so_cccd'], $updateData);
            unset($_SESSION['user_cached']);

            $this->redirect(url('/profile/lien-thong/step2'));
            return;
        }

        $this->view('profile/lien_thong/step1', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'provinces' => $provinces,
            'activeStep' => 1
        ]);
    }

    /**
     * Step 2: Văn bằng trước & Điểm kết quả học tập
     */
    public function step2()
    {
        $this->guardTierRegistration('lien_thong');
        $hoSo = $this->hoSoLienThongModel->findByCccd($this->user['so_cccd']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $diemTbcht = floatval($_POST['diem_tbcht'] ?? 0);
            $doiTuong = !empty($_POST['doi_tuong_uu_tien']) ? trim($_POST['doi_tuong_uu_tien']) : null;
            $diemUt = \App\Services\LienThongScoreService::getDiemUuTien($doiTuong);

            // Tìm đợt tuyển sinh Liên thông đang hoạt động
            $db = \App\Core\Database::getInstance()->getConnection();
            $stmt = $db->query("SELECT id FROM dot_tuyen_sinh WHERE (he_dao_tao = 'lien_thong' OR he_dao_tao = 'dai_hoc') AND kich_hoat IS TRUE ORDER BY CASE WHEN he_dao_tao = 'lien_thong' THEN 0 ELSE 1 END, id DESC LIMIT 1");
            $dotId = $stmt->fetchColumn() ?: null;

            $saveData = [
                'so_cccd' => $this->user['so_cccd'],
                'dot_tuyen_sinh_id' => $dotId,
                'bac_tot_nghiep' => $_POST['bac_tot_nghiep'] ?? 'cao_dang',
                'truong_tot_nghiep' => trim($_POST['truong_tot_nghiep'] ?? ''),
                'nganh_tot_nghiep' => trim($_POST['nganh_tot_nghiep'] ?? ''),
                'he_dao_tao_cu' => trim($_POST['he_dao_tao_cu'] ?? $_POST['he_dao_tao'] ?? 'Chính quy'),
                'nam_tot_nghiep' => intval($_POST['nam_tot_nghiep'] ?? date('Y')),
                'loai_tot_nghiep' => $_POST['loai_tot_nghiep'] ?? $_POST['xep_loai_tot_nghiep'] ?? 'Khá',
                'diem_tbcht' => $diemTbcht,
                'doi_tuong_uu_tien' => $doiTuong,
                'diem_uu_tien' => $diemUt,
                'ma_nganh_dang_ky' => $hoSo['ma_nganh_dang_ky'] ?? '',
                'dia_diem_lien_ket' => trim($_POST['dia_diem_lien_ket'] ?? '') ?: null,
            ];

            $this->hoSoLienThongModel->save($saveData);

            $this->redirect(url('/profile/lien-thong/step3'));
            return;
        }

        $this->view('profile/lien_thong/step2', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'activeStep' => 2
        ]);
    }

    /**
     * Step 3: Đính kèm minh chứng (Bằng, Bảng điểm, CCCD, Giấy ưu tiên)
     */
    public function step3()
    {
        $this->guardTierRegistration('lien_thong');
        $hoSo = $this->hoSoLienThongModel->findByCccd($this->user['so_cccd']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $uploadDir = dirname(__DIR__, 2) . '/public/uploads/lien_thong/' . $this->user['so_cccd'];
            $uploader = new FileUploader($uploadDir);
            $uploader->setAllowedMimes([
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'pdf' => 'application/pdf'
            ]);
            $uploader->setMaxSize(10 * 1024 * 1024);

            $filesUpdate = [];

            $fileFields = ['file_bang_tot_nghiep', 'file_bang_diem', 'file_cccd', 'file_giay_uu_tien'];
            foreach ($fileFields as $field) {
                $fileInput = $_FILES[$field] ?? ($field === 'file_giay_uu_tien' ? ($_FILES['file_minh_chung_uu_tien'] ?? null) : null);
                if ($fileInput && $fileInput['error'] === UPLOAD_ERR_OK) {
                    $uploadedName = $uploader->upload($fileInput, $field . '_' . time());
                    if ($uploadedName !== false) {
                        $filesUpdate[$field] = '/uploads/lien_thong/' . $this->user['so_cccd'] . '/' . $uploadedName;
                    }
                }
            }

            if (!empty($filesUpdate)) {
                $saveData = array_merge($hoSo ?: ['so_cccd' => $this->user['so_cccd']], $filesUpdate);
                $this->hoSoLienThongModel->save($saveData);
            }

            $this->redirect(url('/profile/lien-thong/step4'));
            return;
        }

        $this->view('profile/lien_thong/step3', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'activeStep' => 3
        ]);
    }

    /**
     * Step 4: Chọn ngành đăng ký liên thông & Hoàn tất
     */
    public function step4()
    {
        $this->guardTierRegistration('lien_thong');
        $hoSo = $this->hoSoLienThongModel->findByCccd($this->user['so_cccd']);
        $db = \App\Core\Database::getInstance()->getConnection();

        // Lấy danh sách ngành đào tạo
        $stmt = $db->query("SELECT * FROM dm_nganh WHERE kich_hoat IS TRUE ORDER BY ten_nganh ASC");
        $majors = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $maNganh = trim($_POST['ma_nganh_dang_ky'] ?? $_POST['ma_nganh'] ?? '');

            if ($hoSo && !empty($maNganh)) {
                $hoSo['ma_nganh_dang_ky'] = $maNganh;
                $this->hoSoLienThongModel->save($hoSo);
            }

            $_SESSION['flash_success'] = 'Hồ sơ đăng ký Đại học Liên thông của bạn đã được cập nhật thành công!';
            $this->redirect(url('/application/index?tier=lien_thong'));
            return;
        }

        $this->view('profile/lien_thong/step4', [
            'user' => $this->user,
            'hoSo' => $hoSo,
            'majors' => $majors,
            'activeStep' => 4
        ]);
    }

    /**
     * In Phiếu đăng ký dự tuyển Đại học Liên thông
     */
    public function printPhieu()
    {
        $hoSo = $this->hoSoLienThongModel->findByCccd($this->user['so_cccd']);
        if (!$hoSo) {
            $this->redirect(url('/profile/lien-thong/step1'));
            return;
        }

        // Lấy tên ngành nếu có
        if (!empty($hoSo['ma_nganh_dang_ky'])) {
            $db = \App\Core\Database::getInstance()->getConnection();
            $stmt = $db->prepare("SELECT ten_nganh FROM dm_nganh WHERE ma_nganh = :ma LIMIT 1");
            $stmt->execute([':ma' => $hoSo['ma_nganh_dang_ky']]);
            $hoSo['ten_nganh'] = $stmt->fetchColumn() ?: $hoSo['ma_nganh_dang_ky'];
        }

        $this->view('profile/lien_thong/print_phieu', [
            'user' => $this->user,
            'hoSo' => $hoSo,
        ]);
    }
}
