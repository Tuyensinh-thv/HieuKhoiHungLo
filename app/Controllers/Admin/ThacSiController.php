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
            $this->validateCsrf();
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
            $this->validateCsrf();
            $selectedIds = array_values(array_filter(array_map('intval', $_POST['admitted_ids'] ?? []), fn($v) => $v > 0));
            if (!empty($selectedIds)) {
                $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
                $stmtAdmit = $db->prepare("UPDATE ho_so_thac_si SET trang_thai = 'TrungTuyen', ngay_duyet = NOW(), nguoi_duyet_id = ? WHERE id IN ($placeholders)");
                $stmtAdmit->execute(array_merge([intval($_SESSION['admin_id'])], $selectedIds));

                // Những bạn còn lại trong chuyên ngành này đánh dấu KhongTrungTuyen nếu điểm dưới sàn
                $stmtReject = $db->prepare("UPDATE ho_so_thac_si SET trang_thai = 'KhongTrungTuyen' WHERE chuyen_nganh_dang_ky = ? AND id NOT IN ($placeholders)");
                $stmtReject->execute(array_merge([$selectedCn], $selectedIds));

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

    /**
     * Xuất / In Danh sách thí sinh học Bổ sung kiến thức (BSKT) theo mẫu 111.jpg
     */
    public function exportBskt()
    {
        $selectedCn = $_GET['chuyen_nganh'] ?? '';
        $dotId = !empty($_GET['dot_id']) ? intval($_GET['dot_id']) : null;
        $db = Database::getInstance()->getConnection();

        $where = ["(hs.can_hoc_bo_sung IS TRUE OR hs.loai_nganh_tot_nghiep IN ('nganh_gan', 'nganh_khac'))"];
        $params = [];
        if (!empty($selectedCn)) {
            $where[] = "hs.chuyen_nganh_dang_ky = :cn";
            $params[':cn'] = $selectedCn;
        }
        if ($dotId) {
            $where[] = "hs.dot_tuyen_sinh_id = :dot_id";
            $params[':dot_id'] = $dotId;
        }

        $stmt = $db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai,
                   cn.ten_chuyen_nganh, dts.ten_dot
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
            LEFT JOIN dot_tuyen_sinh dts ON hs.dot_tuyen_sinh_id = dts.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY hs.chuyen_nganh_dang_ky ASC, ts.ho_va_ten ASC
        ");
        $stmt->execute($params);
        $list = $stmt->fetchAll();

        $tenChuyenNganh = 'TẤT CẢ CHUYÊN NGÀNH';
        if (!empty($selectedCn)) {
            $cn = (new ChuyenNganhThacSi())->findByMa($selectedCn);
            if ($cn) $tenChuyenNganh = mb_strtoupper($cn['ten_chuyen_nganh'], 'UTF-8');
        }

        $this->view('admin/thac_si/export_bskt', [
            'list' => $list,
            'selectedCn' => $selectedCn,
            'tenChuyenNganh' => $tenChuyenNganh,
        ]);
    }

    /**
     * Xuất Excel (CSV UTF-8 BOM) Bảng tổng hợp hồ sơ & Checklist 12 đầu mục (mẫu 1111.jpg)
     */
    public function exportSummary()
    {
        $selectedCn = $_GET['chuyen_nganh'] ?? '';
        $dotId = !empty($_GET['dot_id']) ? intval($_GET['dot_id']) : null;
        $status = $_GET['status'] ?? '';
        $db = Database::getInstance()->getConnection();

        $where = ["1=1"];
        $params = [];
        if (!empty($selectedCn)) {
            $where[] = "hs.chuyen_nganh_dang_ky = :cn";
            $params[':cn'] = $selectedCn;
        }
        if ($dotId) {
            $where[] = "hs.dot_tuyen_sinh_id = :dot_id";
            $params[':dot_id'] = $dotId;
        }
        if (!empty($status)) {
            $where[] = "hs.trang_thai = :status";
            $params[':status'] = $status;
        }

        $stmt = $db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dan_toc, ts.dien_thoai, ts.email, ts.dia_chi_thuong_tru,
                   cn.ten_chuyen_nganh
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
            WHERE " . implode(' AND ', $where) . "
            ORDER BY hs.chuyen_nganh_dang_ky ASC, hs.created_at DESC
        ");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="tong_hop_ho_so_thac_si_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");

        fputcsv($out, [
            'STT', 'Họ và tên', 'Giới tính', 'Dân tộc', 'Tôn giáo', 'Ngày sinh', 'Nơi sinh',
            'CCCD', 'Ngày cấp CCCD', 'Nơi cấp CCCD', 'Số ĐT', 'Email',
            'Đơn vị công tác', 'Phòng/ban', 'Chức vụ', 'Thời gian bắt đầu CT',
            'Hộ khẩu thường trú', 'Chỗ ở hiện nay', 'Địa chỉ liên hệ',
            'Tốt nghiệp ĐH ngành', 'Phân loại ngành', 'Xếp loại TN', 'Năm TN ĐH', 'Hệ ĐT ĐH', 'Trường cấp bằng',
            'TBC Thang 4', 'TBC Thang 10', 'Số TC BSKT',
            'Mã CN ĐK', 'Chuyên ngành ĐK', 'Hệ ĐK (CQ/VLVH)', 'Chương trình (UD/NC)',
            'Phiếu ĐKDT', 'SYLL', 'Bằng ĐH CC', 'Bảng điểm CC', 'CCCD (bản cứng)',
            'Ngoại ngữ CĐV', 'Đơn BSKT', 'Phiếu ĐGNL B1', 'Ảnh 3x4', 'QĐ TD', 'Giấy ƯT', 'Đủ hồ sơ',
            'Trạng thái', 'Ghi chú duyệt'
        ]);

        $checklistKeys = [
            'phieu_dkdt', 'so_yeu_ly_lich', 'bang_dh_cc', 'bang_diem_cc',
            'cccd', 'ngoai_ngu_cdv', 'don_bskt', 'phieu_dgnl_b1',
            'anh_3x4', 'qd_tuyen_dung', 'giay_uu_tien', 'du_ho_so'
        ];

        foreach ($rows as $idx => $r) {
            $cl = is_string($r['checklist_ho_so'] ?? null)
                ? (json_decode($r['checklist_ho_so'], true) ?: [])
                : ($r['checklist_ho_so'] ?? []);
            $clCols = array_map(fn($k) => !empty($cl[$k]) ? 'X' : '', $checklistKeys);

            fputcsv($out, array_merge([
                $idx + 1,
                $r['ho_va_ten'] ?? '',
                $r['gioi_tinh'] ?? '',
                $r['dan_toc'] ?? '',
                $r['ton_giao'] ?? '',
                !empty($r['ngay_sinh']) ? date('d/m/Y', strtotime($r['ngay_sinh'])) : '',
                $r['noi_sinh'] ?? '',
                "'" . ($r['so_cccd'] ?? ''),
                !empty($r['ngay_cap_cccd']) ? date('d/m/Y', strtotime($r['ngay_cap_cccd'])) : '',
                $r['noi_cap_cccd'] ?? '',
                "'" . ($r['dien_thoai'] ?? ''),
                $r['email'] ?? '',
                $r['co_quan_cong_tac'] ?? '',
                $r['phong_ban'] ?? '',
                $r['chuc_vu'] ?? '',
                $r['thoi_gian_bat_dau_cong_tac'] ?? '',
                $r['dia_chi_thuong_tru'] ?? '',
                $r['cho_o_hien_nay'] ?? '',
                $r['dia_chi_lien_he'] ?? '',
                $r['nganh_tot_nghiep'] ?? '',
                $r['loai_nganh_tot_nghiep'] ?? 'nganh_dung',
                $r['loai_tot_nghiep'] ?? '',
                $r['nam_tot_nghiep'] ?? '',
                $r['he_dao_tao_dh'] ?? '',
                $r['truong_tot_nghiep'] ?? '',
                $r['diem_tb_thang_4'] ?? '',
                $r['diem_tb_toan_khoa'] ?? '',
                $r['so_tin_chi_bo_sung'] ?? 0,
                $r['chuyen_nganh_dang_ky'] ?? '',
                $r['ten_chuyen_nganh'] ?? '',
                ($r['he_dao_tao_dang_ky'] ?? '') === 'vlvh' ? 'VLVH' : 'CQ',
                ($r['chuong_trinh_dao_tao'] ?? '') === 'nghien_cuu' ? 'NC' : 'UD',
            ], $clCols, [
                $r['trang_thai'] ?? '',
                $r['ghi_chu_duyet'] ?? '',
            ]));
        }

        fclose($out);
        exit;
    }

    /**
     * Màn hình Quản lý Danh sách thi ĐGNL Tiếng Anh B1 & Nhập điểm hàng loạt
     */
    public function b1Exam()
    {
        $selectedCn = $_GET['chuyen_nganh'] ?? '';
        $dotId = !empty($_GET['dot_id']) ? intval($_GET['dot_id']) : null;
        $scope = $_GET['scope'] ?? 'registered'; // registered | all_non_exempt
        $keyword = trim($_GET['keyword'] ?? '');

        $db = Database::getInstance()->getConnection();
        $where = ["COALESCE(hs.dien_mien_ngoai_ngu, FALSE) = FALSE"];
        $params = [];

        if ($scope === 'registered') {
            $where[] = "(hs.dang_ky_thi_b1 IS TRUE OR hs.loai_chung_chi_nn = 'ĐGNL B1 HVU')";
        }
        if (!empty($selectedCn)) {
            $where[] = "hs.chuyen_nganh_dang_ky = :cn";
            $params[':cn'] = $selectedCn;
        }
        if ($dotId) {
            $where[] = "hs.dot_tuyen_sinh_id = :dot_id";
            $params[':dot_id'] = $dotId;
        }
        if (!empty($keyword)) {
            $where[] = "(ts.ho_va_ten ILIKE :kw OR hs.so_cccd ILIKE :kw)";
            $params[':kw'] = '%' . $keyword . '%';
        }

        $stmt = $db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.dien_thoai, ts.email, cn.ten_chuyen_nganh
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
            WHERE " . implode(' AND ', $where) . "
            ORDER BY hs.chuyen_nganh_dang_ky ASC, ts.ho_va_ten ASC
        ");
        $stmt->execute($params);
        $candidates = $stmt->fetchAll();

        $chuyenNganhs = (new ChuyenNganhThacSi())->getAllActive();
        $sessions = $db->query("SELECT id, ten_dot FROM dot_tuyen_sinh ORDER BY id DESC")->fetchAll();

        $this->view('admin/thac_si/b1_exam', [
            'candidates' => $candidates,
            'chuyenNganhs' => $chuyenNganhs,
            'sessions' => $sessions,
            'filters' => [
                'chuyen_nganh' => $selectedCn,
                'dot_id' => $dotId,
                'scope' => $scope,
                'keyword' => $keyword,
            ],
        ]);
    }

    /**
     * Lưu điểm thi ĐGNL B1 nhập trực tiếp và tự động tính lại Điểm xét tuyển
     */
    public function saveB1Scores()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(url('/admin/thac-si/b1-exam'));
            return;
        }
        $this->validateCsrf();

        $scores = $_POST['scores'] ?? [];
        $examDate = !empty($_POST['ngay_thi']) ? $_POST['ngay_thi'] : date('Y-m-d');
        $db = Database::getInstance()->getConnection();

        $stmtFetch = $db->prepare("SELECT id, diem_tb_toan_khoa, diem_uu_tien FROM ho_so_thac_si WHERE id = ?");
        $stmtUpdate = $db->prepare("
            UPDATE ho_so_thac_si SET
                loai_chung_chi_nn = 'ĐGNL B1 HVU',
                diem_chung_chi_nn = :raw_score,
                ngay_cap_chung_chi = :exam_date,
                diem_nn_quy_doi = :nn_score,
                diem_xet_tuyen = :dxt,
                updated_at = NOW()
            WHERE id = :id
        ");

        $updated = 0;
        $db->beginTransaction();
        try {
            foreach ($scores as $id => $row) {
                $rawScore = trim((string)($row['raw'] ?? ''));
                $customConverted = trim((string)($row['converted'] ?? ''));
                if ($rawScore === '' && $customConverted === '') {
                    continue;
                }

                $id = intval($id);
                $stmtFetch->execute([$id]);
                $hs = $stmtFetch->fetch();
                if (!$hs) {
                    continue;
                }

                $nnScore = ($customConverted !== '')
                    ? min(10.0, max(0.0, round(floatval(str_replace(',', '.', $customConverted)), 2)))
                    : \App\Services\NgoaiNguConverterService::convertToScore('ĐGNL B1 HVU', $rawScore);

                $calc = \App\Services\ThacSiScoreService::calculateScore(
                    floatval($hs['diem_tb_toan_khoa'] ?? 0),
                    $nnScore,
                    floatval($hs['diem_uu_tien'] ?? 0)
                );

                $stmtUpdate->execute([
                    ':id' => $id,
                    ':raw_score' => $rawScore !== '' ? $rawScore : (string)$nnScore,
                    ':exam_date' => $examDate,
                    ':nn_score' => $nnScore,
                    ':dxt' => $calc['diem_xet_tuyen'],
                ]);
                $updated++;
            }
            $db->commit();
            $_SESSION['flash_message'] = "Đã cập nhật điểm ĐGNL B1 & tính lại điểm xét tuyển cho {$updated} học viên.";
        } catch (\Throwable $e) {
            $db->rollBack();
            $_SESSION['flash_error'] = 'Lỗi khi lưu điểm B1: ' . $e->getMessage();
        }

        $this->redirect(url('/admin/thac-si/b1-exam'));
    }

    /**
     * Tải mẫu CSV danh sách thí sinh đăng ký thi B1 để nhập điểm
     */
    public function downloadB1Template()
    {
        $db = Database::getInstance()->getConnection();
        $rows = $db->query("
            SELECT hs.so_cccd, ts.ho_va_ten, hs.chuyen_nganh_dang_ky, cn.ten_chuyen_nganh,
                   hs.diem_chung_chi_nn, hs.diem_nn_quy_doi
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
            WHERE COALESCE(hs.dien_mien_ngoai_ngu, FALSE) = FALSE
              AND (hs.dang_ky_thi_b1 IS TRUE OR hs.loai_chung_chi_nn = 'ĐGNL B1 HVU')
            ORDER BY hs.chuyen_nganh_dang_ky ASC, ts.ho_va_ten ASC
        ")->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="mau_nhap_diem_b1_thac_si_' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['STT', 'Số CCCD', 'Họ và tên', 'Mã chuyên ngành', 'Tên chuyên ngành', 'Điểm thi B1 (0-10 hoặc Đạt/Không đạt)', 'Điểm quy đổi (tùy chọn)']);
        foreach ($rows as $i => $r) {
            fputcsv($out, [
                $i + 1,
                "'" . $r['so_cccd'],
                $r['ho_va_ten'],
                $r['chuyen_nganh_dang_ky'],
                $r['ten_chuyen_nganh'] ?? '',
                $r['diem_chung_chi_nn'] ?? '',
                $r['diem_nn_quy_doi'] ?? '',
            ]);
        }
        fclose($out);
        exit;
    }

    /**
     * Import điểm thi B1 hàng loạt từ Excel (.xlsx/.xls) hoặc CSV
     */
    public function importB1Scores()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['b1_file']['tmp_name'])) {
            $_SESSION['flash_error'] = 'Vui lòng chọn tệp Excel hoặc CSV hợp lệ.';
            $this->redirect(url('/admin/thac-si/b1-exam'));
            return;
        }
        $this->validateCsrf();

        $examDate = !empty($_POST['ngay_thi']) ? $_POST['ngay_thi'] : date('Y-m-d');
        $db = Database::getInstance()->getConnection();

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($_FILES['b1_file']['tmp_name']);
            $rows = $spreadsheet->getActiveSheet()->toArray();

            $stmtFind = $db->prepare("SELECT id, diem_tb_toan_khoa, diem_uu_tien FROM ho_so_thac_si WHERE so_cccd = ? ORDER BY id DESC LIMIT 1");
            $stmtUpdate = $db->prepare("
                UPDATE ho_so_thac_si SET
                    loai_chung_chi_nn = 'ĐGNL B1 HVU',
                    diem_chung_chi_nn = :raw_score,
                    ngay_cap_chung_chi = :exam_date,
                    diem_nn_quy_doi = :nn_score,
                    diem_xet_tuyen = :dxt,
                    updated_at = NOW()
                WHERE id = :id
            ");

            $updated = 0;
            $skipped = 0;
            $db->beginTransaction();

            for ($i = 1; $i < count($rows); $i++) {
                $cccd = ltrim(trim((string)($rows[$i][1] ?? '')), "'");
                $rawScore = trim((string)($rows[$i][5] ?? ''));
                $customConverted = trim((string)($rows[$i][6] ?? ''));

                if ($cccd === '' || ($rawScore === '' && $customConverted === '')) {
                    continue;
                }

                $stmtFind->execute([$cccd]);
                $hs = $stmtFind->fetch();
                if (!$hs) {
                    $skipped++;
                    continue;
                }

                $nnScore = ($customConverted !== '')
                    ? min(10.0, max(0.0, round(floatval(str_replace(',', '.', $customConverted)), 2)))
                    : \App\Services\NgoaiNguConverterService::convertToScore('ĐGNL B1 HVU', $rawScore);

                $calc = \App\Services\ThacSiScoreService::calculateScore(
                    floatval($hs['diem_tb_toan_khoa'] ?? 0),
                    $nnScore,
                    floatval($hs['diem_uu_tien'] ?? 0)
                );

                $stmtUpdate->execute([
                    ':id' => $hs['id'],
                    ':raw_score' => $rawScore !== '' ? $rawScore : (string)$nnScore,
                    ':exam_date' => $examDate,
                    ':nn_score' => $nnScore,
                    ':dxt' => $calc['diem_xet_tuyen'],
                ]);
                $updated++;
            }

            $db->commit();
            $_SESSION['flash_message'] = "Import thành công {$updated} thí sinh (bỏ qua {$skipped} CCCD không khớp).";
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['flash_error'] = 'Lỗi đọc tệp Import: ' . $e->getMessage();
        }

        $this->redirect(url('/admin/thac-si/b1-exam'));
    }
}
