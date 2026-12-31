<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class HoSoLienThong
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByCccd(string $cccd, ?int $hoSoId = null): ?array
    {
        $selectCols = "SELECT hs.*, dts.ten_dot, n.ten_nganh
                       FROM ho_so_lien_thong hs
                       LEFT JOIN dot_tuyen_sinh dts ON hs.dot_tuyen_sinh_id = dts.id
                       LEFT JOIN dm_nganh n ON hs.ma_nganh_dang_ky = n.ma_nganh";
        if ($hoSoId) {
            $stmt = $this->db->prepare("$selectCols WHERE hs.so_cccd = :cccd AND hs.ho_so_id = :ho_so_id LIMIT 1");
            $stmt->execute([':cccd' => $cccd, ':ho_so_id' => $hoSoId]);
        } else {
            $stmt = $this->db->prepare("$selectCols WHERE hs.so_cccd = :cccd ORDER BY hs.id DESC LIMIT 1");
            $stmt->execute([':cccd' => $cccd]);
        }
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.email,
                   ts.dan_toc, ts.dia_chi_thuong_tru, dts.ten_dot, n.ten_nganh
            FROM ho_so_lien_thong hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dot_tuyen_sinh dts ON hs.dot_tuyen_sinh_id = dts.id
            LEFT JOIN dm_nganh n ON hs.ma_nganh_dang_ky = n.ma_nganh
            WHERE hs.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function save(array $data): int
    {
        // Calculate final score
        $diemTbcht = floatval($data['diem_tbcht'] ?? 0);
        $diemUuTien = floatval($data['diem_uu_tien'] ?? 0);
        $diemXetTuyen = round($diemTbcht + $diemUuTien, 2);

        $existing = $this->findByCccd($data['so_cccd'], $data['ho_so_id'] ?? null);

        if ($existing) {
            $sql = "UPDATE ho_so_lien_thong SET
                dot_tuyen_sinh_id = :dot_tuyen_sinh_id,
                bac_tot_nghiep = :bac_tot_nghiep,
                truong_tot_nghiep = :truong_tot_nghiep,
                nganh_tot_nghiep = :nganh_tot_nghiep,
                he_dao_tao_cu = :he_dao_tao_cu,
                nam_tot_nghiep = :nam_tot_nghiep,
                loai_tot_nghiep = :loai_tot_nghiep,
                diem_tbcht = :diem_tbcht,
                doi_tuong_uu_tien = :doi_tuong_uu_tien,
                diem_uu_tien = :diem_uu_tien,
                diem_xet_tuyen = :diem_xet_tuyen,
                ma_nganh_dang_ky = :ma_nganh_dang_ky,
                dia_diem_lien_ket = :dia_diem_lien_ket,
                file_bang_tot_nghiep = COALESCE(:file_bang_tot_nghiep, file_bang_tot_nghiep),
                file_bang_diem = COALESCE(:file_bang_diem, file_bang_diem),
                file_cccd = COALESCE(:file_cccd, file_cccd),
                file_giay_uu_tien = COALESCE(:file_giay_uu_tien, file_giay_uu_tien),
                updated_at = NOW()
            WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $existing['id'],
                ':dot_tuyen_sinh_id' => $data['dot_tuyen_sinh_id'] ?? null,
                ':bac_tot_nghiep' => $data['bac_tot_nghiep'] ?? 'cao_dang',
                ':truong_tot_nghiep' => $data['truong_tot_nghiep'] ?? '',
                ':nganh_tot_nghiep' => $data['nganh_tot_nghiep'] ?? '',
                ':he_dao_tao_cu' => $data['he_dao_tao_cu'] ?? 'Chính quy',
                ':nam_tot_nghiep' => intval($data['nam_tot_nghiep'] ?? date('Y')),
                ':loai_tot_nghiep' => $data['loai_tot_nghiep'] ?? 'Khá',
                ':diem_tbcht' => $diemTbcht,
                ':doi_tuong_uu_tien' => $data['doi_tuong_uu_tien'] ?? null,
                ':diem_uu_tien' => $diemUuTien,
                ':diem_xet_tuyen' => $diemXetTuyen,
                ':ma_nganh_dang_ky' => $data['ma_nganh_dang_ky'] ?? '',
                ':dia_diem_lien_ket' => $data['dia_diem_lien_ket'] ?? null,
                ':file_bang_tot_nghiep' => $data['file_bang_tot_nghiep'] ?? null,
                ':file_bang_diem' => $data['file_bang_diem'] ?? null,
                ':file_cccd' => $data['file_cccd'] ?? null,
                ':file_giay_uu_tien' => $data['file_giay_uu_tien'] ?? null,
            ]);

            return intval($existing['id']);
        } else {
            $sql = "INSERT INTO ho_so_lien_thong (
                so_cccd, ho_so_id, dot_tuyen_sinh_id,
                bac_tot_nghiep, truong_tot_nghiep, nganh_tot_nghiep, he_dao_tao_cu,
                nam_tot_nghiep, loai_tot_nghiep, diem_tbcht, doi_tuong_uu_tien,
                diem_uu_tien, diem_xet_tuyen, ma_nganh_dang_ky, dia_diem_lien_ket,
                file_bang_tot_nghiep, file_bang_diem, file_cccd, file_giay_uu_tien,
                trang_thai, created_at, updated_at
            ) VALUES (
                :so_cccd, :ho_so_id, :dot_tuyen_sinh_id,
                :bac_tot_nghiep, :truong_tot_nghiep, :nganh_tot_nghiep, :he_dao_tao_cu,
                :nam_tot_nghiep, :loai_tot_nghiep, :diem_tbcht, :doi_tuong_uu_tien,
                :diem_uu_tien, :diem_xet_tuyen, :ma_nganh_dang_ky, :dia_diem_lien_ket,
                :file_bang_tot_nghiep, :file_bang_diem, :file_cccd, :file_giay_uu_tien,
                'ChoDuyet', NOW(), NOW()
            ) RETURNING id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':so_cccd' => $data['so_cccd'],
                ':ho_so_id' => $data['ho_so_id'] ?? null,
                ':dot_tuyen_sinh_id' => $data['dot_tuyen_sinh_id'] ?? null,
                ':bac_tot_nghiep' => $data['bac_tot_nghiep'] ?? 'cao_dang',
                ':truong_tot_nghiep' => $data['truong_tot_nghiep'] ?? '',
                ':nganh_tot_nghiep' => $data['nganh_tot_nghiep'] ?? '',
                ':he_dao_tao_cu' => $data['he_dao_tao_cu'] ?? 'Chính quy',
                ':nam_tot_nghiep' => intval($data['nam_tot_nghiep'] ?? date('Y')),
                ':loai_tot_nghiep' => $data['loai_tot_nghiep'] ?? 'Khá',
                ':diem_tbcht' => $diemTbcht,
                ':doi_tuong_uu_tien' => $data['doi_tuong_uu_tien'] ?? null,
                ':diem_uu_tien' => $diemUuTien,
                ':diem_xet_tuyen' => $diemXetTuyen,
                ':ma_nganh_dang_ky' => $data['ma_nganh_dang_ky'] ?? '',
                ':dia_diem_lien_ket' => $data['dia_diem_lien_ket'] ?? null,
                ':file_bang_tot_nghiep' => $data['file_bang_tot_nghiep'] ?? null,
                ':file_bang_diem' => $data['file_bang_diem'] ?? null,
                ':file_cccd' => $data['file_cccd'] ?? null,
                ':file_giay_uu_tien' => $data['file_giay_uu_tien'] ?? null,
            ]);

            return intval($stmt->fetchColumn());
        }
    }

    public function getList(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['dot_id'])) {
            $where[] = "hs.dot_tuyen_sinh_id = :dot_id";
            $params[':dot_id'] = $filters['dot_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = "hs.trang_thai = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['bac_tot_nghiep'])) {
            $where[] = "hs.bac_tot_nghiep = :bac";
            $params[':bac'] = $filters['bac_tot_nghiep'];
        }
        if (!empty($filters['keyword'])) {
            $where[] = "(ts.ho_va_ten ILIKE :kw OR ts.so_cccd ILIKE :kw OR ts.dien_thoai ILIKE :kw)";
            $params[':kw'] = '%' . $filters['keyword'] . '%';
        }

        $whereClause = implode(' AND ', $where);

        $sql = "
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.email,
                   dts.ten_dot, n.ten_nganh
            FROM ho_so_lien_thong hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dot_tuyen_sinh dts ON hs.dot_tuyen_sinh_id = dts.id
            LEFT JOIN dm_nganh n ON hs.ma_nganh_dang_ky = n.ma_nganh
            WHERE $whereClause
            ORDER BY hs.diem_xet_tuyen DESC, hs.id DESC
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function count(array $filters = []): int
    {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['dot_id'])) {
            $where[] = "hs.dot_tuyen_sinh_id = :dot_id";
            $params[':dot_id'] = $filters['dot_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = "hs.trang_thai = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['keyword'])) {
            $where[] = "(ts.ho_va_ten ILIKE :kw OR ts.so_cccd ILIKE :kw)";
            $params[':kw'] = '%' . $filters['keyword'] . '%';
        }

        $whereClause = implode(' AND ', $where);

        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM ho_so_lien_thong hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            WHERE $whereClause
        ");
        $stmt->execute($params);
        return intval($stmt->fetchColumn());
    }

    public function updateStatus(int $id, string $status, ?string $note = null, ?int $adminId = null): bool
    {
        $stmt = $this->db->prepare("
            UPDATE ho_so_lien_thong SET
                trang_thai = :status,
                ghi_chu_duyet = :note,
                nguoi_duyet_id = :admin_id,
                ngay_duyet = NOW(),
                updated_at = NOW()
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':status' => $status,
            ':note' => $note,
            ':admin_id' => $adminId,
        ]);
    }
}
