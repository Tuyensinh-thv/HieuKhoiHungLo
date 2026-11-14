<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\HoSoThacSi;
use App\Models\ChuyenNganhThacSi;
use App\Core\Database;

class ThacSiController extends Controller
{
    protected HoSoThacSi $model;
    protected ChuyenNganhThacSi $chuyenNganhModel;

    public function __construct()
    {
        if (empty($_SESSION['admin_id'])) {
            $this->redirect(url('/admin/login'));
        }
        $this->model = new HoSoThacSi();
        $this->chuyenNganhModel = new ChuyenNganhThacSi();
    }

    /**
     * Danh sách hồ sơ tuyển sinh Thạc sĩ
     */
    public function index()
    {
        $db = Database::getInstance()->getConnection();
        $sessions = $db->query("SELECT * FROM dot_tuyen_sinh WHERE (he_dao_tao = 'thac_si' OR he_dao_tao = 'dai_hoc') ORDER BY id DESC")->fetchAll();
        $chuyenNganhs = $this->chuyenNganhModel->getAllActive();

        $filters = [
            'dot_id' => $_GET['dot_id'] ?? null,
            'chuyen_nganh' => $_GET['chuyen_nganh'] ?? null,
            'status' => $_GET['status'] ?? null,
            'keyword' => trim($_GET['keyword'] ?? ''),
        ];

        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = 25;
        $offset = ($page - 1) * $limit;

        $candidates = $this->model->getList($filters, $limit, $offset);
        $total = $this->model->count($filters);
        $totalPages = ceil($total / $limit);

        $this->view('admin/thac_si/index', [
            'candidates' => $candidates,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'filters' => $filters,
            'sessions' => $sessions,
            'chuyenNganhs' => $chuyenNganhs,
        ]);
    }

    /**
     * Thẩm định chi tiết hồ sơ Thạc sĩ
     */
    public function review()
    {
        $id = intval($_GET['id'] ?? 0);
        $hoSo = $this->model->findById($id);

        if (!$hoSo) {
            $this->redirect(url('/admin/thac-si'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'] ?? 'DaDuyet';
            $note = trim($_POST['note'] ?? '');
            $adminId = $_SESSION['admin_id'];

            $this->model->updateStatus($id, $status, $note, $adminId);

            $_SESSION['flash_message'] = 'Đã cập nhật trạng thái hồ sơ Thạc sĩ thành công!';
            $this->redirect(url('/admin/thac-si/review?id=' . $id));
            return;
        }

        $this->view('admin/thac_si/review', [
            'hoSo' => $hoSo,
        ]);
    }
}
