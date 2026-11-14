<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class HoSoThacSi
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByCccd(string $cccd, ?int $hoSoId = null): ?array
    {
        if ($hoSoId) {
            $stmt = $this->db->prepare("SELECT * FROM ho_so_thac_si WHERE so_cccd = :cccd AND ho_so_id = :ho_so_id LIMIT 1");
            $stmt->execute([':cccd' => $cccd, ':ho_so_id' => $hoSoId]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM ho_so_thac_si WHERE so_cccd = :cccd ORDER BY id DESC LIMIT 1");
            $stmt->execute([':cccd' => $cccd]);
        }
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.email,
                   ts.dan_toc, ts.dia_chi_thuong_tru, dts.ten_dot, cn.ten_chuyen_nganh
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dot_tuyen_sinh dts ON hs.dot_tuyen_sinh_id = dts.id
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
            WHERE hs.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function save(array $data): int
    {
        // Công thức tính điểm xét tuyển Thạc sĩ hồ sơ:
        // ĐXT = (Điểm ĐH * 0.6) + (Điểm Ngoại ngữ quy đổi * 0.3) + (Điểm Ưu tiên * 0.1)
        $diemDh = floatval($data['diem_tb_toan_khoa'] ?? 0);
        $diemNn = floatval($data['diem_nn_quy_doi'] ?? 0);
        $diemUuTien = floatval($data['diem_uu_tien'] ?? 0);
        $diemXetTuyen = round(($diemDh * 0.6) + ($diemNn * 0.3) + ($diemUuTien * 0.1), 2);

        $existing = $this->findByCccd($data['so_cccd'], $data['ho_so_id'] ?? null);

        if ($existing) {
            $sql = "UPDATE ho_so_thac_si SET
                dot_tuyen_sinh_id = :dot_tuyen_sinh_id,
                ton_giao = :ton_giao,
                thanh_phan_gia_dinh = :thanh_phan_gia_dinh,
                trinh_do_van_hoa = :trinh_do_van_hoa,
                ngay_vao_dang = :ngay_vao_dang,
                tinh_trang_suc_khoe = :tinh_trang_suc_khoe,
                doi_tuong_du_thi = :doi_tuong_du_thi,
                co_quan_cong_tac = :co_quan_cong_tac,
                chuc_vu = :chuc_vu,
                dien_can_bo = :dien_can_bo,
                tham_nien_nam = :tham_nien_nam,
                dien_thoai_co_quan = :dien_thoai_co_quan,
                ho_ten_bo = :ho_ten_bo, nam_sinh_bo = :nam_sinh_bo, nghe_nghiep_bo = :nghe_nghiep_bo, cho_o_bo = :cho_o_bo,
                ho_ten_me = :ho_ten_me, nam_sinh_me = :nam_sinh_me, nghe_nghiep_me = :nghe_nghiep_me, cho_o_me = :cho_o_me,
                ho_ten_vo_chong = :ho_ten_vo_chong, nam_sinh_vo_chong = :nam_sinh_vo_chong, nghe_nghiep_vo_chong = :nghe_nghiep_vo_chong, cho_o_vo_chong = :cho_o_vo_chong,
                truong_tot_nghiep = :truong_tot_nghiep,
                nganh_tot_nghiep = :nganh_tot_nghiep,
                he_dao_tao_dh = :he_dao_tao_dh,
                nam_tot_nghiep = :nam_tot_nghiep,
                loai_tot_nghiep = :loai_tot_nghiep,
                diem_tb_toan_khoa = :diem_tb_toan_khoa,
                chuyen_nganh_dang_ky = :chuyen_nganh_dang_ky,
                chuong_trinh_dao_tao = :chuong_trinh_dao_tao,
                he_dao_tao_dang_ky = :he_dao_tao_dang_ky,
                can_hoc_bo_sung = :can_hoc_bo_sung,
                mon_hoc_bo_sung = :mon_hoc_bo_sung,
                dien_mien_ngoai_ngu = :dien_mien_ngoai_ngu,
                loai_chung_chi_nn = :loai_chung_chi_nn,
                diem_chung_chi_nn = :diem_chung_chi_nn,
                ngay_cap_chung_chi = :ngay_cap_chung_chi,
                diem_nn_quy_doi = :diem_nn_quy_doi,
                uu_tien_kv1_2nam = :uu_tien_kv1_2nam,
                uu_tien_thuong_binh = :uu_tien_thuong_binh,
                uu_tien_con_liet_si = :uu_tien_con_liet_si,
                uu_tien_anh_hung = :uu_tien_anh_hung,
                uu_tien_dan_toc_kv1 = :uu_tien_dan_toc_kv1,
                uu_tien_chat_doc_da_cam = :uu_tien_chat_doc_da_cam,
                diem_uu_tien = :diem_uu_tien,
                diem_xet_tuyen = :diem_xet_tuyen,
                file_so_yeu_ly_lich = COALESCE(:file_so_yeu_ly_lich, file_so_yeu_ly_lich),
                file_bang_dai_hoc = COALESCE(:file_bang_dai_hoc, file_bang_dai_hoc),
                file_bang_diem_dh = COALESCE(:file_bang_diem_dh, file_bang_diem_dh),
                file_chung_chi_nn = COALESCE(:file_chung_chi_nn, file_chung_chi_nn),
                file_giay_uu_tien = COALESCE(:file_giay_uu_tien, file_giay_uu_tien),
                file_quyet_dinh_cu_di_hoc = COALESCE(:file_quyet_dinh_cu_di_hoc, file_quyet_dinh_cu_di_hoc),
                updated_at = NOW()
            WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':id' => $existing['id'],
                ':dot_tuyen_sinh_id' => $data['dot_tuyen_sinh_id'] ?? null,
                ':ton_giao' => $data['ton_giao'] ?? 'Không',
                ':thanh_phan_gia_dinh' => $data['thanh_phan_gia_dinh'] ?? null,
                ':trinh_do_van_hoa' => $data['trinh_do_van_hoa'] ?? '12/12',
                ':ngay_vao_dang' => !empty($data['ngay_vao_dang']) ? $data['ngay_vao_dang'] : null,
                ':tinh_trang_suc_khoe' => $data['tinh_trang_suc_khoe'] ?? 'Tốt',
                ':doi_tuong_du_thi' => $data['doi_tuong_du_thi'] ?? 'tu_do',
                ':co_quan_cong_tac' => $data['co_quan_cong_tac'] ?? null,
                ':chuc_vu' => $data['chuc_vu'] ?? null,
                ':dien_can_bo' => $data['dien_can_bo'] ?? null,
                ':tham_nien_nam' => intval($data['tham_nien_nam'] ?? 0),
                ':dien_thoai_co_quan' => $data['dien_thoai_co_quan'] ?? null,
                ':ho_ten_bo' => $data['ho_ten_bo'] ?? null, ':nam_sinh_bo' => !empty($data['nam_sinh_bo']) ? intval($data['nam_sinh_bo']) : null, ':nghe_nghiep_bo' => $data['nghe_nghiep_bo'] ?? null, ':cho_o_bo' => $data['cho_o_bo'] ?? null,
                ':ho_ten_me' => $data['ho_ten_me'] ?? null, ':nam_sinh_me' => !empty($data['nam_sinh_me']) ? intval($data['nam_sinh_me']) : null, ':nghe_nghiep_me' => $data['nghe_nghiep_me'] ?? null, ':cho_o_me' => $data['cho_o_me'] ?? null,
                ':ho_ten_vo_chong' => $data['ho_ten_vo_chong'] ?? null, ':nam_sinh_vo_chong' => !empty($data['nam_sinh_vo_chong']) ? intval($data['nam_sinh_vo_chong']) : null, ':nghe_nghiep_vo_chong' => $data['nghe_nghiep_vo_chong'] ?? null, ':cho_o_vo_chong' => $data['cho_o_vo_chong'] ?? null,
                ':truong_tot_nghiep' => $data['truong_tot_nghiep'] ?? '',
                ':nganh_tot_nghiep' => $data['nganh_tot_nghiep'] ?? '',
                ':he_dao_tao_dh' => $data['he_dao_tao_dh'] ?? 'Chính quy',
                ':nam_tot_nghiep' => intval($data['nam_tot_nghiep'] ?? date('Y')),
                ':loai_tot_nghiep' => $data['loai_tot_nghiep'] ?? 'Khá',
                ':diem_tb_toan_khoa' => $diemDh,
                ':chuyen_nganh_dang_ky' => $data['chuyen_nganh_dang_ky'] ?? '',
                ':chuong_trinh_dao_tao' => $data['chuong_trinh_dao_tao'] ?? 'ung_dung',
                ':he_dao_tao_dang_ky' => $data['he_dao_tao_dang_ky'] ?? 'chinh_quy',
                ':can_hoc_bo_sung' => filter_var($data['can_hoc_bo_sung'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':mon_hoc_bo_sung' => $data['mon_hoc_bo_sung'] ?? null,
                ':dien_mien_ngoai_ngu' => filter_var($data['dien_mien_ngoai_ngu'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':loai_chung_chi_nn' => $data['loai_chung_chi_nn'] ?? null,
                ':diem_chung_chi_nn' => $data['diem_chung_chi_nn'] ?? null,
                ':ngay_cap_chung_chi' => !empty($data['ngay_cap_chung_chi']) ? $data['ngay_cap_chung_chi'] : null,
                ':diem_nn_quy_doi' => $diemNn,
                ':uu_tien_kv1_2nam' => filter_var($data['uu_tien_kv1_2nam'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_thuong_binh' => filter_var($data['uu_tien_thuong_binh'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_con_liet_si' => filter_var($data['uu_tien_con_liet_si'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_anh_hung' => filter_var($data['uu_tien_anh_hung'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_dan_toc_kv1' => filter_var($data['uu_tien_dan_toc_kv1'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_chat_doc_da_cam' => filter_var($data['uu_tien_chat_doc_da_cam'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':diem_uu_tien' => $diemUuTien,
                ':diem_xet_tuyen' => $diemXetTuyen,
                ':file_so_yeu_ly_lich' => $data['file_so_yeu_ly_lich'] ?? null,
                ':file_bang_dai_hoc' => $data['file_bang_dai_hoc'] ?? null,
                ':file_bang_diem_dh' => $data['file_bang_diem_dh'] ?? null,
                ':file_chung_chi_nn' => $data['file_chung_chi_nn'] ?? null,
                ':file_giay_uu_tien' => $data['file_giay_uu_tien'] ?? null,
                ':file_quyet_dinh_cu_di_hoc' => $data['file_quyet_dinh_cu_di_hoc'] ?? null,
            ]);

            return intval($existing['id']);
        } else {
            $sql = "INSERT INTO ho_so_thac_si (
                so_cccd, ho_so_id, dot_tuyen_sinh_id,
                ton_giao, thanh_phan_gia_dinh, trinh_do_van_hoa, ngay_vao_dang, tinh_trang_suc_khoe,
                doi_tuong_du_thi, co_quan_cong_tac, chuc_vu, dien_can_bo, tham_nien_nam, dien_thoai_co_quan,
                ho_ten_bo, nam_sinh_bo, nghe_nghiep_bo, cho_o_bo,
                ho_ten_me, nam_sinh_me, nghe_nghiep_me, cho_o_me,
                ho_ten_vo_chong, nam_sinh_vo_chong, nghe_nghiep_vo_chong, cho_o_vo_chong,
                truong_tot_nghiep, nganh_tot_nghiep, he_dao_tao_dh, nam_tot_nghiep, loai_tot_nghiep, diem_tb_toan_khoa,
                chuyen_nganh_dang_ky, chuong_trinh_dao_tao, he_dao_tao_dang_ky,
                can_hoc_bo_sung, mon_hoc_bo_sung,
                dien_mien_ngoai_ngu, loai_chung_chi_nn, diem_chung_chi_nn, ngay_cap_chung_chi, diem_nn_quy_doi,
                uu_tien_kv1_2nam, uu_tien_thuong_binh, uu_tien_con_liet_si, uu_tien_anh_hung, uu_tien_dan_toc_kv1, uu_tien_chat_doc_da_cam,
                diem_uu_tien, diem_xet_tuyen,
                file_so_yeu_ly_lich, file_bang_dai_hoc, file_bang_diem_dh, file_chung_chi_nn, file_giay_uu_tien, file_quyet_dinh_cu_di_hoc,
                trang_thai, created_at, updated_at
            ) VALUES (
                :so_cccd, :ho_so_id, :dot_tuyen_sinh_id,
                :ton_giao, :thanh_phan_gia_dinh, :trinh_do_van_hoa, :ngay_vao_dang, :tinh_trang_suc_khoe,
                :doi_tuong_du_thi, :co_quan_cong_tac, :chuc_vu, :dien_can_bo, :tham_nien_nam, :dien_thoai_co_quan,
                :ho_ten_bo, :nam_sinh_bo, :nghe_nghiep_bo, :cho_o_bo,
                :ho_ten_me, :nam_sinh_me, :nghe_nghiep_me, :cho_o_me,
                :ho_ten_vo_chong, :nam_sinh_vo_chong, :nghe_nghiep_vo_chong, :cho_o_vo_chong,
                :truong_tot_nghiep, :nganh_tot_nghiep, :he_dao_tao_dh, :nam_tot_nghiep, :loai_tot_nghiep, :diem_tb_toan_khoa,
                :chuyen_nganh_dang_ky, :chuong_trinh_dao_tao, :he_dao_tao_dang_ky,
                :can_hoc_bo_sung, :mon_hoc_bo_sung,
                :dien_mien_ngoai_ngu, :loai_chung_chi_nn, :diem_chung_chi_nn, :ngay_cap_chung_chi, :diem_nn_quy_doi,
                :uu_tien_kv1_2nam, :uu_tien_thuong_binh, :uu_tien_con_liet_si, :uu_tien_anh_hung, :uu_tien_dan_toc_kv1, :uu_tien_chat_doc_da_cam,
                :diem_uu_tien, :diem_xet_tuyen,
                :file_so_yeu_ly_lich, :file_bang_dai_hoc, :file_bang_diem_dh, :file_chung_chi_nn, :file_giay_uu_tien, :file_quyet_dinh_cu_di_hoc,
                'ChoDuyet', NOW(), NOW()
            ) RETURNING id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':so_cccd' => $data['so_cccd'],
                ':ho_so_id' => $data['ho_so_id'] ?? null,
                ':dot_tuyen_sinh_id' => $data['dot_tuyen_sinh_id'] ?? null,
                ':ton_giao' => $data['ton_giao'] ?? 'Không',
                ':thanh_phan_gia_dinh' => $data['thanh_phan_gia_dinh'] ?? null,
                ':trinh_do_van_hoa' => $data['trinh_do_van_hoa'] ?? '12/12',
                ':ngay_vao_dang' => !empty($data['ngay_vao_dang']) ? $data['ngay_vao_dang'] : null,
                ':tinh_trang_suc_khoe' => $data['tinh_trang_suc_khoe'] ?? 'Tốt',
                ':doi_tuong_du_thi' => $data['doi_tuong_du_thi'] ?? 'tu_do',
                ':co_quan_cong_tac' => $data['co_quan_cong_tac'] ?? null,
                ':chuc_vu' => $data['chuc_vu'] ?? null,
                ':dien_can_bo' => $data['dien_can_bo'] ?? null,
                ':tham_nien_nam' => intval($data['tham_nien_nam'] ?? 0),
                ':dien_thoai_co_quan' => $data['dien_thoai_co_quan'] ?? null,
                ':ho_ten_bo' => $data['ho_ten_bo'] ?? null, ':nam_sinh_bo' => !empty($data['nam_sinh_bo']) ? intval($data['nam_sinh_bo']) : null, ':nghe_nghiep_bo' => $data['nghe_nghiep_bo'] ?? null, ':cho_o_bo' => $data['cho_o_bo'] ?? null,
                ':ho_ten_me' => $data['ho_ten_me'] ?? null, ':nam_sinh_me' => !empty($data['nam_sinh_me']) ? intval($data['nam_sinh_me']) : null, ':nghe_nghiep_me' => $data['nghe_nghiep_me'] ?? null, ':cho_o_me' => $data['cho_o_me'] ?? null,
                ':ho_ten_vo_chong' => $data['ho_ten_vo_chong'] ?? null, ':nam_sinh_vo_chong' => !empty($data['nam_sinh_vo_chong']) ? intval($data['nam_sinh_vo_chong']) : null, ':nghe_nghiep_vo_chong' => $data['nghe_nghiep_vo_chong'] ?? null, ':cho_o_vo_chong' => $data['cho_o_vo_chong'] ?? null,
                ':truong_tot_nghiep' => $data['truong_tot_nghiep'] ?? '',
                ':nganh_tot_nghiep' => $data['nganh_tot_nghiep'] ?? '',
                ':he_dao_tao_dh' => $data['he_dao_tao_dh'] ?? 'Chính quy',
                ':nam_tot_nghiep' => intval($data['nam_tot_nghiep'] ?? date('Y')),
                ':loai_tot_nghiep' => $data['loai_tot_nghiep'] ?? 'Khá',
                ':diem_tb_toan_khoa' => $diemDh,
                ':chuyen_nganh_dang_ky' => $data['chuyen_nganh_dang_ky'] ?? '',
                ':chuong_trinh_dao_tao' => $data['chuong_trinh_dao_tao'] ?? 'ung_dung',
                ':he_dao_tao_dang_ky' => $data['he_dao_tao_dang_ky'] ?? 'chinh_quy',
                ':can_hoc_bo_sung' => filter_var($data['can_hoc_bo_sung'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':mon_hoc_bo_sung' => $data['mon_hoc_bo_sung'] ?? null,
                ':dien_mien_ngoai_ngu' => filter_var($data['dien_mien_ngoai_ngu'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':loai_chung_chi_nn' => $data['loai_chung_chi_nn'] ?? null,
                ':diem_chung_chi_nn' => $data['diem_chung_chi_nn'] ?? null,
                ':ngay_cap_chung_chi' => !empty($data['ngay_cap_chung_chi']) ? $data['ngay_cap_chung_chi'] : null,
                ':diem_nn_quy_doi' => $diemNn,
                ':uu_tien_kv1_2nam' => filter_var($data['uu_tien_kv1_2nam'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_thuong_binh' => filter_var($data['uu_tien_thuong_binh'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_con_liet_si' => filter_var($data['uu_tien_con_liet_si'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_anh_hung' => filter_var($data['uu_tien_anh_hung'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_dan_toc_kv1' => filter_var($data['uu_tien_dan_toc_kv1'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':uu_tien_chat_doc_da_cam' => filter_var($data['uu_tien_chat_doc_da_cam'] ?? false, FILTER_VALIDATE_BOOLEAN),
                ':diem_uu_tien' => $diemUuTien,
                ':diem_xet_tuyen' => $diemXetTuyen,
                ':file_so_yeu_ly_lich' => $data['file_so_yeu_ly_lich'] ?? null,
                ':file_bang_dai_hoc' => $data['file_bang_dai_hoc'] ?? null,
                ':file_bang_diem_dh' => $data['file_bang_diem_dh'] ?? null,
                ':file_chung_chi_nn' => $data['file_chung_chi_nn'] ?? null,
                ':file_giay_uu_tien' => $data['file_giay_uu_tien'] ?? null,
                ':file_quyet_dinh_cu_di_hoc' => $data['file_quyet_dinh_cu_di_hoc'] ?? null,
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
        if (!empty($filters['chuyen_nganh'])) {
            $where[] = "hs.chuyen_nganh_dang_ky = :cn";
            $params[':cn'] = $filters['chuyen_nganh'];
        }
        if (!empty($filters['status'])) {
            $where[] = "hs.trang_thai = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['keyword'])) {
            $where[] = "(ts.ho_va_ten ILIKE :kw OR ts.so_cccd ILIKE :kw OR ts.dien_thoai ILIKE :kw)";
            $params[':kw'] = '%' . $filters['keyword'] . '%';
        }

        $whereClause = implode(' AND ', $where);

        $sql = "
            SELECT hs.*, ts.ho_va_ten, ts.ngay_sinh, ts.gioi_tinh, ts.dien_thoai, ts.email,
                   dts.ten_dot, cn.ten_chuyen_nganh
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            LEFT JOIN dot_tuyen_sinh dts ON hs.dot_tuyen_sinh_id = dts.id
            LEFT JOIN dm_chuyen_nganh_thac_si cn ON hs.chuyen_nganh_dang_ky = cn.ma_chuyen_nganh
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
        if (!empty($filters['chuyen_nganh'])) {
            $where[] = "hs.chuyen_nganh_dang_ky = :cn";
            $params[':cn'] = $filters['chuyen_nganh'];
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
            FROM ho_so_thac_si hs
            JOIN thi_sinh ts ON hs.so_cccd = ts.so_cccd
            WHERE $whereClause
        ");
        $stmt->execute($params);
        return intval($stmt->fetchColumn());
    }

    public function updateStatus(int $id, string $status, ?string $note = null, ?int $adminId = null): bool
    {
        $stmt = $this->db->prepare("
            UPDATE ho_so_thac_si SET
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
