<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\HoSoLienThong;
use App\Models\AdmissionSession;
use App\Core\Database;

class LienThongController extends Controller
{
    protected HoSoLienThong $model;

    public function __construct()
    {
        if (empty($_SESSION['admin_id'])) {
            $this->redirect(url('/admin/login'));
        }
        $this->model = new HoSoLienThong();
    }

    /**
     * Danh sách hồ sơ Đại học Liên thông
     */
    public function index()
    {
        $db = Database::getInstance()->getConnection();
        $sessions = $db->query("SELECT * FROM dot_tuyen_sinh WHERE (he_dao_tao = 'lien_thong' OR he_dao_tao = 'dai_hoc') ORDER BY id DESC")->fetchAll();

        $filters = [
            'dot_id' => $_GET['dot_id'] ?? null,
            'status' => $_GET['status'] ?? null,
            'bac_tot_nghiep' => $_GET['bac_tot_nghiep'] ?? null,
            'keyword' => trim($_GET['keyword'] ?? ''),
        ];

        $page = max(1, intval($_GET['page'] ?? 1));
        $limit = 25;
        $offset = ($page - 1) * $limit;

        $candidates = $this->model->getList($filters, $limit, $offset);
        $total = $this->model->count($filters);
        $totalPages = ceil($total / $limit);

        $this->view('admin/lien_thong/index', [
            'candidates' => $candidates,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
            'filters' => $filters,
            'sessions' => $sessions,
        ]);
    }

    /**
     * Chi tiết duyệt hồ sơ Liên thông
     */
    public function review()
    {
        $id = intval($_GET['id'] ?? 0);
        $hoSo = $this->model->findById($id);

        if (!$hoSo) {
            $this->redirect(url('/admin/lien-thong'));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = $_POST['status'] ?? 'DaDuyet';
            $note = trim($_POST['note'] ?? '');
            $adminId = $_SESSION['admin_id'];

            $this->model->updateStatus($id, $status, $note, $adminId);

            $_SESSION['flash_message'] = 'Đã cập nhật trạng thái hồ sơ thành công!';
            $this->redirect(url('/admin/lien-thong/review?id=' . $id));
            return;
        }

        $this->view('admin/lien_thong/review', [
            'hoSo' => $hoSo,
        ]);
    }
}
