<?php

namespace App\Services;

class NgoaiNguConverterService
{
    /**
     * Bảng quy đổi chuẩn chứng chỉ Ngoại ngữ sang thang điểm 10 phục vụ xét tuyển Thạc sĩ
     */
    public static function convertToScore(string $type, string $rawScore): float
    {
        $type = strtoupper(trim($type));
        $val = trim($rawScore);

        switch ($type) {
            case 'VSTEP':
                // Bậc 3 (B1) = 5.0, Bậc 4 (B2) = 7.0, Bậc 5 (C1) = 9.0, Bậc 6 (C2) = 10.0
                if (stripos($val, 'C2') !== false || stripos($val, 'Bậc 6') !== false) return 10.0;
                if (stripos($val, 'C1') !== false || stripos($val, 'Bậc 5') !== false) return 9.0;
                if (stripos($val, 'B2') !== false || stripos($val, 'Bậc 4') !== false) return 7.0;
                if (stripos($val, 'B1') !== false || stripos($val, 'Bậc 3') !== false) return 5.0;
                // Nếu nhập số điểm (0 - 10)
                $num = floatval($val);
                if ($num >= 8.5) return 9.5;
                if ($num >= 6.0) return 7.0;
                if ($num >= 4.0) return 5.0;
                return 4.0;

            case 'IELTS':
                $band = floatval($val);
                if ($band >= 8.0) return 10.0;
                if ($band >= 7.0) return 9.0;
                if ($band >= 6.5) return 8.0;
                if ($band >= 6.0) return 7.0;
                if ($band >= 5.5) return 6.5;
                if ($band >= 5.0) return 6.0;
                if ($band >= 4.5) return 5.5;
                if ($band >= 4.0) return 5.0; // B1 tối thiểu
                return 4.0;

            case 'TOEIC':
                $score = intval($val);
                if ($score >= 900) return 10.0;
                if ($score >= 800) return 9.0;
                if ($score >= 700) return 8.0;
                if ($score >= 600) return 7.0;
                if ($score >= 500) return 6.0;
                if ($score >= 450) return 5.0; // B1 tối thiểu
                return 4.0;

            case 'TOEFL_IBT':
            case 'TOEFL IBT':
                $tScore = intval($val);
                if ($tScore >= 95) return 10.0;
                if ($tScore >= 80) return 9.0;
                if ($tScore >= 70) return 8.0;
                if ($tScore >= 60) return 7.0;
                if ($tScore >= 45) return 5.0;
                return 4.0;

            case 'ĐGNL B1 HVU':
            case 'DGNL B1 HVU':
            case 'B1 HVU':
                if (stripos($val, 'không đạt') !== false || stripos($val, 'khong dat') !== false) return 0.0;
                if (stripos($val, 'đạt') !== false || stripos($val, 'dat') !== false) return 5.0;
                $num = floatval(str_replace(',', '.', $val));
                return ($num >= 0 && $num <= 10) ? round($num, 2) : 5.0;

            default:
                // Nếu thí sinh tốt nghiệp ĐH ngành ngôn ngữ hoặc có văn bằng 2 ngôn ngữ
                if (stripos($val, 'Bằng ĐH Ngôn ngữ') !== false || stripos($val, 'Miễn thi') !== false) {
                    return 8.5;
                }
                return 5.0;
        }
    }
}
