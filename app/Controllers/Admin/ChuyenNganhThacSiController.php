<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\ChuyenNganhThacSi;

class ChuyenNganhThacSiController extends Controller
{
    protected ChuyenNganhThacSi $model;

    public function __construct()
    {
        if (empty($_SESSION['admin_id'])) {
            $this->redirect(url('/admin/login'));
        }
        $adminModel = new \App\Models\QuanTriVien();
        $currentUser = $adminModel->find($_SESSION['admin_id']);
        if (!$currentUser || !$currentUser['is_active']) {
            session_destroy();
            $this->redirect(url('/admin/login'));
        }
        if (!\App\Models\QuanTriVien::hasPermission($currentUser, 'master_data')) {
            echo "Bạn không có quyền truy cập chức năng này.";
            exit;
        }
        $this->model = new ChuyenNganhThacSi();
    }

    public function index()
    {
        $majors = $this->model->getAllActive();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $data = [
                'id' => !empty($_POST['id']) ? intval($_POST['id']) : null,
                'ma_chuyen_nganh' => trim($_POST['ma_chuyen_nganh'] ?? ''),
                'ten_chuyen_nganh' => trim($_POST['ten_chuyen_nganh'] ?? ''),
                'khoa_quan_ly' => trim($_POST['khoa_quan_ly'] ?? ''),
                'chi_tieu' => intval($_POST['chi_tieu'] ?? 0),
                'diem_chuan' => floatval($_POST['diem_chuan'] ?? 0),
                'yeu_cau_nn_toi_thieu' => trim($_POST['yeu_cau_nn_toi_thieu'] ?? 'B1'),
                'kich_hoat' => isset($_POST['kich_hoat']),
                'ghi_chu' => trim($_POST['ghi_chu'] ?? ''),
            ];

            $this->model->save($data);
            $_SESSION['flash_message'] = 'Đã lưu thông tin chuyên ngành Thạc sĩ thành công!';
            $this->redirect(url('/admin/master-data/chuyen-nganh-thac-si'));
            return;
        }

        $this->view('admin/master_data/chuyen_nganh_thac_si', [
            'majors' => $majors,
        ]);
    }
}
