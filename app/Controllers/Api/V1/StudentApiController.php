<?php
namespace App\Controllers\Api\V1;

use App\Core\Database;
use PDO;

class StudentApiController extends BaseApiController {

    /**
     * GET /api/v1/admitted-students
     * Lấy danh sách thí sinh trúng tuyển / nhập học cho Quản lý Đào tạo (SIS)
     */
    public function getAdmittedStudents() {
        $db = Database::getInstance()->getConnection();

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = min(200, max(1, (int)($_GET['limit'] ?? 50)));
        $offset = ($page - 1) * $limit;

        $sessionId = !empty($_GET['session_id']) ? (int)$_GET['session_id'] : (!empty($_GET['dot_id']) ? (int)$_GET['dot_id'] : null);
        $year = !empty($_GET['nam']) ? (int)$_GET['nam'] : null;
        $majorCode = !empty($_GET['ma_nganh']) ? trim($_GET['ma_nganh']) : null;
        $status = $_GET['status'] ?? 'all';
        $search = !empty($_GET['search']) ? trim($_GET['search']) : null;

        $where = ["1=1"];
        $params = [];

        if ($sessionId) {
            $where[] = "kq.session_id = ?";
            $params[] = $sessionId;
        }

        if ($year) {
            $where[] = "ds.nam_tuyen_sinh = ?";
            $params[] = $year;
        }

        if ($majorCode) {
            $where[] = "kq.ma_nganh = ?";
            $params[] = $majorCode;
        }

        if ($status === 'da_nhap_hoc') {
            $where[] = "(nh.trang_thai = 'da_nhap_hoc' OR nh.da_nop_tien = TRUE)";
        } elseif ($status === 'chua_nhap_hoc') {
            $where[] = "(nh.trang_thai IS NULL OR nh.trang_thai != 'da_nhap_hoc')";
        }

        if ($search) {
            $where[] = "(kq.so_cccd ILIKE ? OR kq.ho_ten ILIKE ? OR kq.sbd ILIKE ? OR kq.ma_sinh_vien ILIKE ?)";
            $searchTerm = "%{$search}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $whereSql = implode(' AND ', $where);

        // Count total
        $countSql = "
            SELECT COUNT(*) 
            FROM ket_qua_trung_tuyen kq
            LEFT JOIN dot_tuyen_sinh ds ON kq.session_id = ds.id
            LEFT JOIN nhap_hoc nh ON kq.so_cccd = nh.so_cccd AND kq.session_id = nh.session_id
            WHERE $whereSql
        ";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Get records
        $dataSql = "
            SELECT 
                kq.id,
                kq.session_id,
                ds.ten_dot as ten_dot_tuyen_sinh,
                ds.nam_tuyen_sinh,
                kq.so_cccd,
                kq.ho_ten,
                kq.ngay_sinh,
                ts.gioi_tinh,
                ts.dan_toc,
                COALESCE(kq.sdt, ts.dien_thoai) as dien_thoai,
                COALESCE(kq.email, ts.email) as email,
                ts.dia_chi_chi_tiet,
                kq.sbd as so_bao_danh,
                kq.khu_vuc,
                kq.doi_tuong,
                kq.ma_nganh,
                kq.ten_nganh,
                kq.to_hop,
                kq.phuong_thuc,
                kq.diem_xt as diem_xet_tuyen,
                kq.diem_mon_1,
                kq.diem_mon_2,
                kq.diem_mon_3,
                kq.diem_ut,
                kq.so_giay_bao,
                kq.ma_sinh_vien,
                kq.lop_sinh_hoat,
                kq.xac_nhan_bo,
                kq.xac_nhan_truong,
                kq.xac_nhan_kinh_phi,
                CASE 
                    WHEN nh.trang_thai = 'da_nhap_hoc' THEN 'Đã nhập học'
                    WHEN nh.da_nop_tien = TRUE THEN 'Đã nộp kinh phí'
                    ELSE 'Chưa nhập học'
                END as trang_thai_nhap_hoc,
                nh.ngay_nhap_hoc,
                nh.so_tien_da_nop,
                kq.created_at
            FROM ket_qua_trung_tuyen kq
            LEFT JOIN dot_tuyen_sinh ds ON kq.session_id = ds.id
            LEFT JOIN thi_sinh ts ON kq.so_cccd = ts.so_cccd
            LEFT JOIN nhap_hoc nh ON kq.so_cccd = nh.so_cccd AND kq.session_id = nh.session_id
            WHERE $whereSql
            ORDER BY kq.ma_nganh ASC, kq.ho_ten ASC
            LIMIT ? OFFSET ?
        ";

        $dataStmt = $db->prepare($dataSql);
        $execParams = array_merge($params, [$limit, $offset]);
        $dataStmt->execute($execParams);
        $records = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

        // Format and clean numeric / boolean values
        $formatted = array_map(function($r) {
            return [
                'id' => (int)$r['id'],
                'session_id' => (int)$r['session_id'],
                'ten_dot' => $r['ten_dot_tuyen_sinh'],
                'nam_tuyen_sinh' => (int)$r['nam_tuyen_sinh'],
                'ho_ten' => $r['ho_ten'],
                'so_cccd' => $r['so_cccd'],
                'ngay_sinh' => $r['ngay_sinh'],
                'gioi_tinh' => $r['gioi_tinh'],
                'dan_toc' => $r['dan_toc'],
                'dien_thoai' => $r['dien_thoai'],
                'email' => $r['email'],
                'dia_chi_thuong_tru' => $r['dia_chi_chi_tiet'],
                'so_bao_danh' => $r['so_bao_danh'],
                'khu_vuc' => $r['khu_vuc'],
                'doi_tuong' => $r['doi_tuong'],
                'nganh' => [
                    'ma_nganh' => $r['ma_nganh'],
                    'ten_nganh' => $r['ten_nganh']
                ],
                'to_hop' => $r['to_hop'],
                'phuong_thuc' => $r['phuong_thuc'],
                'diem_xet_tuyen' => (float)$r['diem_xet_tuyen'],
                'diem_chi_tiet' => [
                    'mon_1' => (float)$r['diem_mon_1'],
                    'mon_2' => (float)$r['diem_mon_2'],
                    'mon_3' => (float)$r['diem_mon_3'],
                    'diem_uu_tien' => (float)$r['diem_ut']
                ],
                'so_giay_bao' => $r['so_giay_bao'],
                'ma_sinh_vien' => $r['ma_sinh_vien'],
                'lop_sinh_hoat' => $r['lop_sinh_hoat'],
                'xac_nhan_nhap_hoc_bo' => (bool)$r['xac_nhan_bo'],
                'xac_nhan_nhap_hoc_truong' => (bool)$r['xac_nhan_truong'],
                'trang_thai_nhap_hoc' => $r['trang_thai_nhap_hoc'],
                'ngay_nhap_hoc' => $r['ngay_nhap_hoc'],
                'da_nop_kinh_phi' => (bool)$r['xac_nhan_kinh_phi'],
                'so_tien_da_nop' => (float)($r['so_tien_da_nop'] ?? 0)
            ];
        }, $records);

        $totalPages = $limit > 0 ? (int)ceil($total / $limit) : 1;

        $meta = [
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => $totalPages,
            'has_more' => $page < $totalPages
        ];

        return $this->jsonResponse($formatted, 200, 'Lấy danh sách thí sinh trúng tuyển thành công', $meta);
    }

    /**
     * POST /api/v1/students/sync-status
     * Phần mềm QLĐT đồng bộ ngược lại Mã sinh viên (MSSV) và lớp học
     */
    public function syncStudentStatus() {
        $body = $this->getJsonBody();

        $cccd = trim($body['cccd'] ?? $body['so_cccd'] ?? '');
        if (empty($cccd)) {
            return $this->jsonError('Thiếu trường bắt buộc [cccd]', 422);
        }

        $db = Database::getInstance()->getConnection();

        // Check if student exists in ket_qua_trung_tuyen
        $checkStmt = $db->prepare("SELECT id, ho_ten, session_id, ma_sinh_vien FROM ket_qua_trung_tuyen WHERE so_cccd = ? ORDER BY id DESC LIMIT 1");
        $checkStmt->execute([$cccd]);
        $student = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if (!$student) {
            return $this->jsonError("Không tìm thấy thí sinh trúng tuyển có số CCCD [$cccd]", 404);
        }

        $studentCode = !empty($body['ma_sinh_vien']) ? trim($body['ma_sinh_vien']) : null;
        $classCode = !empty($body['lop_sinh_hoat']) ? trim($body['lop_sinh_hoat']) : null;
        $notes = !empty($body['ghi_chu']) ? trim($body['ghi_chu']) : null;
        $documentStatus = !empty($body['trang_thai_ho_so_goc']) ? trim($body['trang_thai_ho_so_goc']) : null;

        // Update ket_qua_trung_tuyen
        $upSql = "UPDATE ket_qua_trung_tuyen SET ma_sinh_vien = COALESCE(?, ma_sinh_vien), lop_sinh_hoat = COALESCE(?, lop_sinh_hoat) WHERE id = ?";
        $upStmt = $db->prepare($upSql);
        $upStmt->execute([$studentCode, $classCode, $student['id']]);

        // If nhap_hoc record exists or document status provided, update nhap_hoc
        if ($documentStatus || $notes) {
            $nhCheck = $db->prepare("SELECT id, ghi_chu_can_bo FROM nhap_hoc WHERE so_cccd = ? AND session_id = ?");
            $nhCheck->execute([$cccd, $student['session_id']]);
            $nh = $nhCheck->fetch(PDO::FETCH_ASSOC);

            $noteAppend = $notes ? "[$notes]" : "";
            if ($documentStatus) $noteAppend .= " [Hồ sơ gốc: $documentStatus]";

            if ($nh) {
                $newNote = trim(($nh['ghi_chu_can_bo'] ?? '') . ' ' . $noteAppend);
                $upNh = $db->prepare("UPDATE nhap_hoc SET ghi_chu_can_bo = ?, updated_at = NOW() WHERE id = ?");
                $upNh->execute([$newNote, $nh['id']]);
            }
        }

        return $this->jsonResponse([
            'cccd' => $cccd,
            'ho_ten' => $student['ho_ten'],
            'ma_sinh_vien' => $studentCode ?: $student['ma_sinh_vien'],
            'lop_sinh_hoat' => $classCode,
            'updated_at' => date('c')
        ], 200, 'Đồng bộ thông tin sinh viên từ Quản lý Đào tạo thành công');
    }
}
