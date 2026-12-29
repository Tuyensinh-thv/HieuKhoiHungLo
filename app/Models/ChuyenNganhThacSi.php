<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class ChuyenNganhThacSi
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllActive(): array
    {
        $stmt = $this->db->query("
            SELECT * FROM dm_chuyen_nganh_thac_si 
            WHERE kich_hoat IS TRUE 
            ORDER BY ten_chuyen_nganh ASC
        ");
        return $stmt->fetchAll();
    }

    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM dm_chuyen_nganh_thac_si 
            WHERE ma_chuyen_nganh = :code 
            LIMIT 1
        ");
        $stmt->execute([':code' => $code]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM dm_chuyen_nganh_thac_si 
            WHERE id = :id 
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function save(array $data): int
    {
        if (!empty($data['id'])) {
            $stmt = $this->db->prepare("
                UPDATE dm_chuyen_nganh_thac_si SET
                    ma_chuyen_nganh = :ma,
                    ten_chuyen_nganh = :ten,
                    khoa_quan_ly = :khoa,
                    chi_tieu = :chi_tieu,
                    diem_chuan = :diem_chuan,
                    yeu_cau_nn_toi_thieu = :nn,
                    kich_hoat = :kich_hoat,
                    ghi_chu = :ghi_chu,
                    updated_at = NOW()
                WHERE id = :id
            ");
            $stmt->execute([
                ':id' => $data['id'],
                ':ma' => $data['ma_chuyen_nganh'],
                ':ten' => $data['ten_chuyen_nganh'],
                ':khoa' => $data['khoa_quan_ly'] ?? null,
                ':chi_tieu' => intval($data['chi_tieu'] ?? 0),
                ':diem_chuan' => floatval($data['diem_chuan'] ?? 0),
                ':nn' => $data['yeu_cau_nn_toi_thieu'] ?? 'B1',
                ':kich_hoat' => filter_var($data['kich_hoat'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false',
                ':ghi_chu' => $data['ghi_chu'] ?? null,
            ]);
            return intval($data['id']);
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO dm_chuyen_nganh_thac_si (
                    ma_chuyen_nganh, ten_chuyen_nganh, khoa_quan_ly, chi_tieu,
                    diem_chuan, yeu_cau_nn_toi_thieu, kich_hoat, ghi_chu,
                    created_at, updated_at
                ) VALUES (
                    :ma, :ten, :khoa, :chi_tieu,
                    :diem_chuan, :nn, :kich_hoat, :ghi_chu,
                    NOW(), NOW()
                ) RETURNING id
            ");
            $stmt->execute([
                ':ma' => $data['ma_chuyen_nganh'],
                ':ten' => $data['ten_chuyen_nganh'],
                ':khoa' => $data['khoa_quan_ly'] ?? null,
                ':chi_tieu' => intval($data['chi_tieu'] ?? 0),
                ':diem_chuan' => floatval($data['diem_chuan'] ?? 0),
                ':nn' => $data['yeu_cau_nn_toi_thieu'] ?? 'B1',
                ':kich_hoat' => filter_var($data['kich_hoat'] ?? true, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false',
                ':ghi_chu' => $data['ghi_chu'] ?? null,
            ]);
            return intval($stmt->fetchColumn());
        }
    }
}
