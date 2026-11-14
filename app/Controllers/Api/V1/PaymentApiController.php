<?php
namespace App\Controllers\Api\V1;

use App\Core\Database;
use PDO;

class PaymentApiController extends BaseApiController {

    /**
     * GET /api/v1/fee-inquiry
     * Tra cứu thông tin nghĩa vụ kinh phí nhập học / học phí của thí sinh
     */
    public function feeInquiry() {
        $cccd = trim($_GET['cccd'] ?? '');
        if (empty($cccd)) {
            return $this->jsonError('Thiếu tham số bắt buộc [cccd]', 422);
        }

        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare("
            SELECT 
                kq.id as ket_qua_id,
                kq.session_id,
                ds.ten_dot as ten_dot_tuyen_sinh,
                ds.nam_tuyen_sinh,
                kq.so_cccd,
                kq.ho_ten,
                kq.ngay_sinh,
                kq.ma_nganh,
                kq.ten_nganh,
                kq.so_tien as muc_kinh_phi_quy_dinh,
                kq.so_tai_khoan,
                kq.ngan_hang,
                kq.noi_dung_ck as noi_dung_chuyen_khoan,
                kq.xac_nhan_kinh_phi,
                nh.id as nhap_hoc_id,
                nh.da_nop_tien,
                nh.so_tien_da_nop,
                nh.ngay_nhap_hoc,
                nh.trang_thai as trang_thai_nhap_hoc
            FROM ket_qua_trung_tuyen kq
            LEFT JOIN dot_tuyen_sinh ds ON kq.session_id = ds.id
            LEFT JOIN nhap_hoc nh ON kq.so_cccd = nh.so_cccd AND kq.session_id = nh.session_id
            WHERE kq.so_cccd = ?
            ORDER BY kq.id DESC
            LIMIT 1
        ");
        $stmt->execute([$cccd]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            return $this->jsonError("Không tìm thấy thông tin trúng tuyển của thí sinh với số CCCD [$cccd]", 404);
        }

        $amountRequired = (float)($record['muc_kinh_phi_quy_dinh'] ?? 0);
        $amountPaid = (float)($record['so_tien_da_nop'] ?? 0);
        $isPaid = (bool)($record['da_nop_tien'] || $record['xac_nhan_kinh_phi']);

        $data = [
            'thi_sinh' => [
                'so_cccd' => $record['so_cccd'],
                'ho_ten' => $record['ho_ten'],
                'ngay_sinh' => $record['ngay_sinh'],
                'nganh_trung_tuyen' => [
                    'ma_nganh' => $record['ma_nganh'],
                    'ten_nganh' => $record['ten_nganh']
                ],
                'dot_tuyen_sinh' => $record['ten_dot_tuyen_sinh'],
                'nam_tuyen_sinh' => (int)$record['nam_tuyen_sinh']
            ],
            'tai_chinh' => [
                'so_tien_phai_nop' => $amountRequired,
                'so_tien_da_nop' => $amountPaid,
                'con_thieu' => max(0, $amountRequired - $amountPaid),
                'trang_thai_thanh_toan' => $isPaid ? 'ĐÃ HOÀN THÀNH' : 'CHƯA THANH TOÁN',
                'da_nop_du' => $isPaid,
                'thong_tin_chuyen_khoan' => [
                    'so_tai_khoan' => $record['so_tai_khoan'],
                    'ngan_hang' => $record['ngan_hang'],
                    'noi_dung_chuyen_khoan' => $record['noi_dung_chuyen_khoan']
                ]
            ],
            'nhap_hoc' => [
                'trang_thai' => $record['trang_thai_nhap_hoc'] ?: 'chua_nhap_hoc',
                'ngay_nhap_hoc' => $record['ngay_nhap_hoc']
            ]
        ];

        return $this->jsonResponse($data, 200, 'Tra cứu thông tin kinh phí nhập học thành công');
    }

    /**
     * POST /api/v1/payment-callback
     * Webhook tiếp nhận xác nhận nộp tiền thành công từ hệ thống Kế toán / Ngân hàng
     */
    public function paymentCallback() {
        $body = $this->getJsonBody();

        $cccd = trim($body['cccd'] ?? $body['so_cccd'] ?? '');
        $amount = (float)($body['so_tien'] ?? $body['amount'] ?? 0);
        $transactionId = trim($body['ma_giao_dich'] ?? $body['transaction_id'] ?? '');
        $bankName = trim($body['ngan_hang'] ?? $body['bank'] ?? '');
        $note = trim($body['ghi_chu'] ?? '');

        if (empty($cccd)) {
            return $this->jsonError('Thiếu trường bắt buộc [cccd]', 422);
        }

        if ($amount <= 0) {
            return $this->jsonError('Số tiền thanh toán [so_tien] phải lớn hơn 0', 422);
        }

        $db = Database::getInstance()->getConnection();

        // Find candidate in ket_qua_trung_tuyen
        $checkStmt = $db->prepare("SELECT id, session_id, ho_ten, so_tien FROM ket_qua_trung_tuyen WHERE so_cccd = ? ORDER BY id DESC LIMIT 1");
        $checkStmt->execute([$cccd]);
        $candidate = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if (!$candidate) {
            return $this->jsonError("Không tìm thấy thông tin thí sinh trúng tuyển có CCCD [$cccd]", 404);
        }

        $sessionId = $candidate['session_id'];

        // 1. Update ket_qua_trung_tuyen
        $upKq = $db->prepare("UPDATE ket_qua_trung_tuyen SET xac_nhan_kinh_phi = TRUE WHERE id = ?");
        $upKq->execute([$candidate['id']]);

        // 2. Insert or Update nhap_hoc
        $checkNh = $db->prepare("SELECT id, so_tien_da_nop, ghi_chu_can_bo FROM nhap_hoc WHERE so_cccd = ? AND session_id = ?");
        $checkNh->execute([$cccd, $sessionId]);
        $nh = $checkNh->fetch(PDO::FETCH_ASSOC);

        $logNote = "[Thanh toán thành công qua API: " . number_format($amount) . " VNĐ. Mã GD: $transactionId, Ngân hàng: $bankName. Lúc: " . date('d/m/Y H:i') . "]";
        if ($note) $logNote .= " [Ghi chú: $note]";

        if ($nh) {
            $currentPaid = (float)($nh['so_tien_da_nop'] ?? 0);
            $newPaid = $currentPaid + $amount;
            $newNotes = trim(($nh['ghi_chu_can_bo'] ?? '') . ' ' . $logNote);

            $upNh = $db->prepare("
                UPDATE nhap_hoc 
                SET da_nop_tien = TRUE, 
                    so_tien_da_nop = ?, 
                    ghi_chu_can_bo = ?, 
                    updated_at = NOW() 
                WHERE id = ?
            ");
            $upNh->execute([$newPaid, $newNotes, $nh['id']]);
        } else {
            $insNh = $db->prepare("
                INSERT INTO nhap_hoc (ket_qua_id, session_id, so_cccd, trang_thai, ngay_nhap_hoc, da_nop_tien, so_tien_da_nop, ghi_chu_can_bo, created_at, updated_at)
                VALUES (?, ?, ?, 'cho_xac_nhan', NOW(), TRUE, ?, ?, NOW(), NOW())
            ");
            $insNh->execute([$candidate['id'], $sessionId, $cccd, $amount, $logNote]);
        }

        return $this->jsonResponse([
            'so_cccd' => $cccd,
            'ho_ten' => $candidate['ho_ten'],
            'so_tien_ghi_nhan' => $amount,
            'ma_giao_dich' => $transactionId,
            'trang_thai' => 'THANH_TOAN_THANH_CONG',
            'updated_at' => date('c')
        ], 200, 'Ghi nhận thanh toán kinh phí nhập học thành công qua API Webhook');
    }
}
