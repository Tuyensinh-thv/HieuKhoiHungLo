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
            $this->validateCsrf();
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

    /**
     * In Phiếu đăng ký dự tuyển Đại học Liên thông (Admin view)
     */
    public function printPhieu()
    {
        $id = intval($_GET['id'] ?? 0);
        $hoSo = $this->model->findById($id);
        if (!$hoSo) {
            $this->redirect(url('/admin/lien-thong'));
            return;
        }

        $user = [
            'ho_va_ten' => $hoSo['ho_va_ten'],
            'ngay_sinh' => $hoSo['ngay_sinh'],
            'gioi_tinh' => $hoSo['gioi_tinh'],
            'so_cccd' => $hoSo['so_cccd'],
            'dien_thoai' => $hoSo['dien_thoai'],
            'email' => $hoSo['email'],
            'dan_toc' => $hoSo['dan_toc'],
            'dia_chi_thuong_tru' => $hoSo['dia_chi_thuong_tru'],
        ];

        $this->view('profile/lien_thong/print_phieu', [
            'user' => $user,
            'hoSo' => $hoSo,
        ]);
    }

    /**
     * Chạy xét tuyển Đại học Liên thông theo ngành & chỉ tiêu
     */
    public function admissionRun()
    {
        $db = Database::getInstance()->getConnection();
        $majors = $db->query("SELECT ma_nganh, ten_nganh, chi_tieu FROM dm_nganh WHERE he_dao_tao = 'lien_thong' OR he_dao_tao = 'dai_hoc' ORDER BY ma_nganh ASC")->fetchAll();
        $selectedMajor = $_GET['ma_nganh'] ?? ($majors[0]['ma_nganh'] ?? '');

        // Lấy ngành đã chọn
        $targetMajor = null;
        foreach ($majors as $m) {
            if ($m['ma_nganh'] === $selectedMajor) {
                $targetMajor = $m;
                break;
            }
        }

        // Lấy danh sách thí sinh đăng ký ngành này, xếp điểm xét tuyển giảm dần
        $stmt = $db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.email,
                   ts.dan_toc, ts.dia_chi_thuong_tru, n.ten_nganh
            FROM ho_so_lien_thong hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_nganh n ON hs.ma_nganh_dang_ky = n.ma_nganh
            WHERE hs.ma_nganh_dang_ky = :ma
            ORDER BY hs.diem_xet_tuyen DESC, hs.diem_tbcht DESC, hs.id ASC
        ");
        $stmt->execute([':ma' => $selectedMajor]);
        $candidates = $stmt->fetchAll();

        $chiTieu = intval($targetMajor['chi_tieu'] ?? 30);
        $diemSan = 5.0; // Điểm sàn tốt nghiệp trung bình chung học tập

        // Xử lý POST chốt trúng tuyển
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['confirm_admission'])) {
            $this->validateCsrf();
            $selectedIds = array_values(array_filter(array_map('intval', $_POST['admitted_ids'] ?? []), fn($v) => $v > 0));
            if (!empty($selectedIds)) {
                $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
                $stmtAdmit = $db->prepare("UPDATE ho_so_lien_thong SET trang_thai = 'TrungTuyen', ngay_duyet = NOW(), nguoi_duyet_id = ? WHERE id IN ($placeholders)");
                $stmtAdmit->execute(array_merge([intval($_SESSION['admin_id'])], $selectedIds));

                $stmtReject = $db->prepare("UPDATE ho_so_lien_thong SET trang_thai = 'KhongTrungTuyen' WHERE ma_nganh_dang_ky = ? AND id NOT IN ($placeholders)");
                $stmtReject->execute(array_merge([$selectedMajor], $selectedIds));

                $_SESSION['flash_message'] = 'Đã phê duyệt công nhận trúng tuyển cho ' . count($selectedIds) . ' thí sinh Đại học Liên thông!';
                $this->redirect(url('/admin/lien-thong/admission-run?ma_nganh=' . urlencode($selectedMajor)));
                return;
            }
        }

        $this->view('admin/lien_thong/admission_run', [
            'majors' => $majors,
            'selectedMajor' => $selectedMajor,
            'targetMajor' => $targetMajor,
            'candidates' => $candidates,
            'chiTieu' => $chiTieu,
            'diemSan' => $diemSan,
        ]);
    }

    /**
     * Xuất Danh sách Trúng tuyển Đại học Liên thông A4 (chuẩn văn bản Lienthong.pdf)
     */
    public function exportDecision()
    {
        $selectedMajor = $_GET['ma_nganh'] ?? '';
        $db = Database::getInstance()->getConnection();

        $where = "hs.trang_thai = 'TrungTuyen'";
        $params = [];
        if (!empty($selectedMajor)) {
            $where .= " AND hs.ma_nganh_dang_ky = :ma";
            $params[':ma'] = $selectedMajor;
        }

        $stmt = $db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.dan_toc, ts.dia_chi_thuong_tru,
                   n.ten_nganh
            FROM ho_so_lien_thong hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_nganh n ON hs.ma_nganh_dang_ky = n.ma_nganh
            WHERE $where
            ORDER BY hs.ma_nganh_dang_ky ASC, hs.diem_xet_tuyen DESC
        ");
        $stmt->execute($params);
        $admitted = $stmt->fetchAll();

        $this->view('admin/lien_thong/export_decision', [
            'admitted' => $admitted,
            'selectedMajor' => $selectedMajor,
        ]);
    }
}
