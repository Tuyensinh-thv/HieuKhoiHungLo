<?php

namespace App\Services;

class ThacSiScoreService
{
    /**
     * Tính điểm ưu tiên cho Thạc sĩ
     * Dựa trên mẫu hồ sơ Thạc sĩ:
     * - Công tác liên tục >= 2 năm tại KV1 (+0.5đ)
     * - Thương binh, người hưởng chính sách như thương binh (+0.5đ)
     * - Con liệt sĩ, Anh hùng LLVT, Anh hùng lao động (+0.5đ)
     * - Người dân tộc thiểu số có HKTT >= 2 năm tại KV1 (+0.5đ)
     * - Con đẻ người nhiễm CĐDC (+0.5đ)
     * Điểm ưu tiên tối đa thường là 0.5 đến 1.0 điểm
     */
    public static function calculateDiemUuTien(array $data): float
    {
        $hasPriority = !empty($data['uu_tien_kv1_2nam']) ||
                       !empty($data['uu_tien_thuong_binh']) ||
                       !empty($data['uu_tien_con_liet_si']) ||
                       !empty($data['uu_tien_anh_hung']) ||
                       !empty($data['uu_tien_dan_toc_kv1']) ||
                       !empty($data['uu_tien_chat_doc_da_cam']);

        return $hasPriority ? 0.5 : 0.0;
    }

    /**
     * Tính điểm xét tuyển hồ sơ Thạc sĩ:
     * ĐXT = (Điểm tốt nghiệp ĐH * 0.6) + (Điểm Ngoại ngữ quy đổi * 0.3) + (Điểm Ưu tiên * 0.1)
     */
    public static function calculateScore(float $diemDh, float $diemNn, float $diemUt): array
    {
        $dhScore = round($diemDh, 2);
        $nnScore = round($diemNn, 2);
        $utScore = round($diemUt, 2);

        $total = round(($dhScore * 0.6) + ($nnScore * 0.3) + ($utScore * 0.1), 2);

        return [
            'diem_dh' => $dhScore,
            'diem_nn' => $nnScore,
            'diem_ut' => $utScore,
            'diem_xet_tuyen' => $total,
        ];
    }

    /**
     * Quy đổi tham chiếu điểm TBC toàn khóa từ Thang 4 sang Thang 10
     */
    public static function convertGpa4To10(float $gpa4): float
    {
        if ($gpa4 <= 0) {
            return 0.0;
        }
        return min(10.0, round($gpa4 * 2.5, 2));
    }
}
