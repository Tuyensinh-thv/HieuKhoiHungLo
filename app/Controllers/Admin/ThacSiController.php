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

            $loaiNganh = $_POST['loai_nganh_tot_nghiep'] ?? ($hoSo['loai_nganh_tot_nghiep'] ?? 'nganh_dung');
            if (!in_array($loaiNganh, ['nganh_dung', 'nganh_gan', 'nganh_khac'])) {
                $loaiNganh = 'nganh_dung';
            }
            $soTinChiBskt = max(0, intval($_POST['so_tin_chi_bo_sung'] ?? 0));
            $monHocBskt = trim($_POST['mon_hoc_bo_sung'] ?? '') ?: null;

            $checklistKeys = [
                'phieu_dkdt', 'so_yeu_ly_lich', 'bang_dh_cc', 'bang_diem_cc',
                'cccd', 'ngoai_ngu_cdv', 'don_bskt', 'phieu_dgnl_b1',
                'anh_3x4', 'qd_tuyen_dung', 'giay_uu_tien', 'du_ho_so'
            ];
            $postedChecklist = $_POST['checklist'] ?? [];
            $checklist = [];
            foreach ($checklistKeys as $k) {
                $checklist[$k] = !empty($postedChecklist[$k]);
            }
            $this->model->updateReviewMeta($id, $checklist, $loaiNganh, $soTinChiBskt, $monHocBskt);

            $_SESSION['flash_message'] = 'Đã cập nhật trạng thái & thẩm định hồ sơ Thạc sĩ thành công!';
            $this->redirect(url('/admin/thac-si/review?id=' . $id));
            return;
        }

        $this->view('admin/thac_si/review', [
            'hoSo' => $hoSo,
        ]);
    }

    /**
     * In Đơn đăng ký dự tuyển (Admin view)
     */
    public function printDon()
    {
        $id = intval($_GET['id'] ?? 0);
        $hoSo = $this->model->findById($id);
        if (!$hoSo) {
            $this->redirect(url('/admin/thac-si'));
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

        $this->view('profile/thac_si/print_don', [
            'user' => $user,
            'hoSo' => $hoSo,
        ]);
    }

    /**
     * In Sơ yếu lý lịch ứng viên (Admin view)
     */
    public function printLyLich()
    {
        $id = intval($_GET['id'] ?? 0);
        $hoSo = $this->model->findById($id);
        if (!$hoSo) {
            $this->redirect(url('/admin/thac-si'));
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

        $this->view('profile/thac_si/print_ly_lich', [
            'user' => $user,
            'hoSo' => $hoSo,
        ]);
    }

    /**
     * Chạy thuật toán xét tuyển Thạc sĩ theo chuyên ngành & chỉ tiêu
     */
    public function admissionRun()
    {
        $db = Database::getInstance()->getConnection();
        $chuyenNganhs = $this->chuyenNganhModel->getAllActive();
        $selectedCn = $_GET['chuyen_nganh'] ?? ($chuyenNganhs[0]['ma_chuyen_nganh'] ?? '');

        // Lấy thông tin chuyên ngành đã chọn
        $targetCn = null;
        foreach ($chuyenNganhs as $cn) {
            if ($cn['ma_chuyen_nganh'] === $selectedCn) {
                $targetCn = $cn;
                break;
            }
        }

        // Lấy danh sách hồ sơ đăng ký chuyên ngành này
        $stmt = $db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.email,
                   ts.dan_toc, ts.dia_chi_thuong_tru, cn.ten_chuyen_nganh
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
            WHERE hs.chuyen_nganh_dang_ky = :cn
            ORDER BY hs.diem_xet_tuyen DESC, hs.diem_tb_toan_khoa DESC, hs.id ASC
        ");
        $stmt->execute([':cn' => $selectedCn]);
        $candidates = $stmt->fetchAll();

        $chiTieu = intval($targetCn['chi_tieu'] ?? 20);
        $diemSan = floatval($targetCn['diem_san_xet_tuyen'] ?? 5.0);

        // Xử lý POST chốt trúng tuyển
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['confirm_admission'])) {
            $selectedIds = $_POST['admitted_ids'] ?? [];
            if (!empty($selectedIds)) {
                $inQuery = implode(',', array_map('intval', $selectedIds));
                $db->exec("UPDATE ho_so_thac_si SET trang_thai = 'TrungTuyen', ngay_duyet = NOW(), nguoi_duyet_id = " . intval($_SESSION['admin_id']) . " WHERE id IN ($inQuery)");
                
                // Những bạn còn lại trong chuyên ngành này đánh dấu KhongTrungTuyen nếu điểm dưới sàn
                $db->prepare("UPDATE ho_so_thac_si SET trang_thai = 'KhongTrungTuyen' WHERE chuyen_nganh_dang_ky = :cn AND id NOT IN ($inQuery)")->execute([':cn' => $selectedCn]);

                $_SESSION['flash_message'] = 'Đã phê duyệt công nhận trúng tuyển cho ' . count($selectedIds) . ' học viên Thạc sĩ!';
                $this->redirect(url('/admin/thac-si/admission-run?chuyen_nganh=' . urlencode($selectedCn)));
                return;
            }
        }

        $this->view('admin/thac_si/admission_run', [
            'chuyenNganhs' => $chuyenNganhs,
            'selectedCn' => $selectedCn,
            'targetCn' => $targetCn,
            'candidates' => $candidates,
            'chiTieu' => $chiTieu,
            'diemSan' => $diemSan,
        ]);
    }

    /**
     * Xuất Danh sách Trúng tuyển Thạc sĩ đính kèm Quyết định A4
     */
    public function exportDecision()
    {
        $selectedCn = $_GET['chuyen_nganh'] ?? '';
        $db = Database::getInstance()->getConnection();

        $where = "hs.trang_thai = 'TrungTuyen'";
        $params = [];
        if (!empty($selectedCn)) {
            $where .= " AND hs.chuyen_nganh_dang_ky = :cn";
            $params[':cn'] = $selectedCn;
        }

        $stmt = $db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.dan_toc, ts.dia_chi_thuong_tru,
                   cn.ten_chuyen_nganh
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
            WHERE $where
            ORDER BY hs.chuyen_nganh_dang_ky ASC, hs.diem_xet_tuyen DESC
        ");
        $stmt->execute($params);
        $admitted = $stmt->fetchAll();

        $this->view('admin/thac_si/export_decision', [
            'admitted' => $admitted,
            'selectedCn' => $selectedCn,
        ]);
    }
}
