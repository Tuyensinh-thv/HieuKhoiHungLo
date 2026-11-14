<?php
namespace App\Controllers\Api\V1;

use App\Core\Database;
use PDO;

class CatalogApiController extends BaseApiController {

    /**
     * GET /api/v1/public/majors
     * Danh sách ngành đào tạo, mã ngành, chỉ tiêu và điểm sàn
     */
    public function getMajors() {
        $db = Database::getInstance()->getConnection();

        $year = !empty($_GET['nam']) ? (int)$_GET['nam'] : (int)date('Y');
        
        $sql = "
            SELECT 
                n.ma_nganh,
                n.ten_nganh,
                n.nhom_nganh,
                n.chi_tieu,
                n.diem_san,
                n.nguong_diem_thpt,
                n.nguong_diem_hocba,
                n.kich_hoat
            FROM dm_nganh n
            WHERE n.kich_hoat IS TRUE
            ORDER BY n.ma_nganh ASC
        ";

        $stmt = $db->query($sql);
        $majors = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch combinations for each major
        $toHopStmt = $db->query("
            SELECT nt.ma_nganh, nt.ma_to_hop, 
                   m1.ten_mon as mon1, m2.ten_mon as mon2, m3.ten_mon as mon3
            FROM dm_nganh_to_hop nt
            JOIN dm_to_hop t ON nt.ma_to_hop = t.ma_to_hop
            LEFT JOIN dm_mon m1 ON t.mon_1_id = m1.id
            LEFT JOIN dm_mon m2 ON t.mon_2_id = m2.id
            LEFT JOIN dm_mon m3 ON t.mon_3_id = m3.id
            ORDER BY nt.ma_to_hop ASC
        ");
        $toHopMap = [];
        while ($row = $toHopStmt->fetch(PDO::FETCH_ASSOC)) {
            $toHopMap[$row['ma_nganh']][] = [
                'ma_to_hop' => $row['ma_to_hop'],
                'mon_hoc' => array_values(array_filter([$row['mon1'], $row['mon2'], $row['mon3']]))
            ];
        }

        $formatted = array_map(function($m) use ($toHopMap) {
            return [
                'ma_nganh' => $m['ma_nganh'],
                'ten_nganh' => $m['ten_nganh'],
                'nhom_nganh' => $m['nhom_nganh'],
                'chi_tieu' => (int)($m['chi_tieu'] ?? 0),
                'diem_san' => (float)($m['diem_san'] ?? 0),
                'diem_san_thpt' => (float)($m['nguong_diem_thpt'] ?? 0),
                'diem_san_hoc_ba' => (float)($m['nguong_diem_hocba'] ?? 0),
                'to_hop_xet_tuyen' => $toHopMap[$m['ma_nganh']] ?? []
            ];
        }, $majors);

        return $this->jsonResponse($formatted, 200, 'Lấy danh mục ngành tuyển sinh thành công', [
            'total' => count($formatted),
            'nam_tuyen_sinh' => $year
        ]);
    }

    /**
     * GET /api/v1/public/combinations
     * Danh mục tổ hợp môn xét tuyển
     */
    public function getCombinations() {
        $db = Database::getInstance()->getConnection();

        $stmt = $db->query("
            SELECT c.ma_to_hop, 
                   m1.ten_mon as mon1, m2.ten_mon as mon2, m3.ten_mon as mon3
            FROM dm_to_hop c
            LEFT JOIN dm_mon m1 ON c.mon_1_id = m1.id
            LEFT JOIN dm_mon m2 ON c.mon_2_id = m2.id
            LEFT JOIN dm_mon m3 ON c.mon_3_id = m3.id
            ORDER BY c.ma_to_hop ASC
        ");
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $formatted = array_map(function($r) {
            return [
                'ma_to_hop' => $r['ma_to_hop'],
                'mon_1' => $r['mon1'],
                'mon_2' => $r['mon2'],
                'mon_3' => $r['mon3'],
                'cac_mon' => array_values(array_filter([$r['mon1'], $r['mon2'], $r['mon3']]))
            ];
        }, $records);

        return $this->jsonResponse($formatted, 200, 'Lấy danh mục tổ hợp xét tuyển thành công', [
            'total' => count($formatted)
        ]);
    }

    /**
     * GET /api/v1/public/methods
     * Danh mục phương thức tuyển sinh
     */
    public function getMethods() {
        $db = Database::getInstance()->getConnection();

        $stmt = $db->query("SELECT ma_phuong_thuc, ten_phuong_thuc, ma_noi_bo, flag_nganh, thu_tu, is_active FROM dm_phuong_thuc ORDER BY thu_tu ASC, ma_phuong_thuc ASC");
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $this->jsonResponse($records, 200, 'Lấy danh mục phương thức tuyển sinh thành công');
    }

    /**
     * GET /api/v1/public/statistics
     * Báo cáo thống kê tiến độ tuyển sinh
     */
    public function getStatistics() {
        $db = Database::getInstance()->getConnection();

        $sessionId = !empty($_GET['session_id']) ? (int)$_GET['session_id'] : null;
        $sessionWhere = $sessionId ? "WHERE kq.session_id = $sessionId" : "";
        $tsSessionWhere = $sessionId ? "WHERE hs.dot_tuyen_sinh_id = $sessionId" : "";

        // Overview metrics
        $stmtOverview = $db->query("
            SELECT 
                (SELECT COUNT(DISTINCT so_cccd) FROM ho_so_xet_tuyen hs $tsSessionWhere) as tong_thi_sinh_nop,
                (SELECT COUNT(*) FROM ket_qua_trung_tuyen kq $sessionWhere) as tong_trung_tuyen,
                (SELECT COUNT(*) FROM nhap_hoc nh " . ($sessionId ? "WHERE nh.session_id = $sessionId AND " : "WHERE ") . "(nh.trang_thai = 'da_nhap_hoc' OR nh.da_nop_tien = TRUE)) as tong_nhap_hoc
        ");
        $overview = $stmtOverview->fetch(PDO::FETCH_ASSOC);

        // Major metrics
        $majorSql = "
            SELECT 
                kq.ma_nganh,
                kq.ten_nganh,
                COUNT(kq.id) as so_luong_trung_tuyen,
                COUNT(nh.id) FILTER (WHERE nh.trang_thai = 'da_nhap_hoc' OR nh.da_nop_tien = TRUE) as so_luong_nhap_hoc
            FROM ket_qua_trung_tuyen kq
            LEFT JOIN nhap_hoc nh ON kq.so_cccd = nh.so_cccd AND kq.session_id = nh.session_id
            $sessionWhere
            GROUP BY kq.ma_nganh, kq.ten_nganh
            ORDER BY so_luong_trung_tuyen DESC
        ";
        $majorStmt = $db->query($majorSql);
        $majorStats = $majorStmt->fetchAll(PDO::FETCH_ASSOC);

        return $this->jsonResponse([
            'tong_quan' => [
                'tong_ho_so_dang_ky' => (int)($overview['tong_thi_sinh_nop'] ?? 0),
                'tong_trung_tuyen' => (int)($overview['tong_trung_tuyen'] ?? 0),
                'tong_nhap_hoc' => (int)($overview['tong_nhap_hoc'] ?? 0),
                'ty_le_nhap_hoc' => $overview['tong_trung_tuyen'] > 0 ? round(($overview['tong_nhap_hoc'] / $overview['tong_trung_tuyen']) * 100, 1) . '%' : '0%'
            ],
            'theo_nganh' => $majorStats
        ], 200, 'Lấy số liệu thống kê tuyển sinh thành công');
    }
}
