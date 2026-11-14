<?php

namespace App\Services;

class LienThongScoreService
{
    /**
     * Bảng điểm ưu tiên theo đối tượng quy định (01 -> 07)
     */
    public static function getDiemUuTien(?string $doiTuong): float
    {
        if (empty($doiTuong)) return 0.0;
        $dt = trim($doiTuong);

        // Đối tượng 01, 02, 03, 04 thuộc nhóm ƯT1 (thường được +0.67 hoặc +0.5 tùy quy chế)
        // Dựa trên dữ liệu thực tế Lienthong.pdf: ĐT 01 được +0.67 (hoặc +0.61 tùy hệ), ĐT 07 được +0.33
        switch ($dt) {
            case '01':
            case '1':
                return 0.67;
            case '02':
            case '2':
            case '03':
            case '3':
            case '04':
            case '4':
                return 0.67;
            case '05':
            case '5':
            case '06':
            case '6':
            case '07':
            case '7':
                return 0.33;
            default:
                return 0.0;
        }
    }

    /**
     * Tính toán tổng điểm xét tuyển Liên thông = TBCHT + Điểm Ưu tiên
     */
    public static function calculateScore(float $diemTbcht, ?string $doiTuong): array
    {
        $diemUt = self::getDiemUuTien($doiTuong);
        $total = round($diemTbcht + $diemUt, 2);

        return [
            'diem_tbcht' => round($diemTbcht, 2),
            'doi_tuong' => $doiTuong,
            'diem_uu_tien' => $diemUt,
            'diem_xet_tuyen' => $total,
        ];
    }
}
