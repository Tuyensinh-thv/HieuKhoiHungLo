<?php

namespace App\Repositories;

use App\Models\MasterData;
use App\Core\Database;
use App\Core\Cache;
use PDO;

class MasterDataRepository
{
    protected $db;
    protected $model;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->model = new MasterData();
    }

    public function getProvinces()
    {
        return Cache::remember('master_provinces', 60 * 24, function () {
            return $this->model->getProvinces();
        });
    }

    public function getSubjects($type = null)
    {
        $key = 'master_subjects_' . ($type ?? 'all');
        return Cache::remember($key, 60 * 24, function () use ($type) {
            return $this->model->getSubjects($type);
        });
    }

    public function getMajors()
    {
        return Cache::remember('master_majors', 60 * 24, function () {
            return $this->model->getMajors();
        });
    }

    public function getMajorsWithCombinations()
    {
        return Cache::remember('majors_with_combinations_v2', 60, function () {
            $majors = [];
            try {
                // Need DB connection inside closure or via $this
                $db = Database::getInstance()->getConnection();

                $stmt = $db->query("SELECT * FROM dm_nganh ORDER BY ma_nganh ASC");
                $rawMajors = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $comboMap = [];
                try {
                    $stmtCombos = $db->query("
                        SELECT nth.ma_nganh, th.ma_to_hop 
                        FROM dm_nganh_to_hop nth 
                        JOIN dm_to_hop th ON nth.to_hop_id = th.id
                    ");
                    while ($row = $stmtCombos->fetch(PDO::FETCH_ASSOC)) {
                        $comboMap[$row['ma_nganh']][] = $row['ma_to_hop'];
                    }
                } catch (\Exception $e) {
                }

                foreach ($rawMajors as $m) {
                    $combos = $comboMap[$m['ma_nganh']] ?? [];
                    $m['to_hop_xet_tuyen'] = !empty($combos) ? implode(', ', $combos) : ($m['khoi_xet_tuyen'] ?? '');
                    $majors[] = $m;
                }
            } catch (\Exception $e) {
                return [];
            }
            return $majors;
        });
    }

    public function getActiveMajorsWithCombinations()
    {
        return Cache::remember('active_majors_with_combinations_v2', 60, function () {
            $majors = [];
            try {
                $db = Database::getInstance()->getConnection();

                $stmt = $db->query("SELECT * FROM dm_nganh WHERE COALESCE(kich_hoat, true) = true ORDER BY ma_nganh ASC");
                $rawMajors = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $comboMap = [];
                try {
                    $stmtCombos = $db->query("
                        SELECT nth.ma_nganh, th.ma_to_hop 
                        FROM dm_nganh_to_hop nth 
                        JOIN dm_to_hop th ON nth.to_hop_id = th.id
                    ");
                    while ($row = $stmtCombos->fetch(PDO::FETCH_ASSOC)) {
                        $comboMap[$row['ma_nganh']][] = $row['ma_to_hop'];
                    }
                } catch (\Exception $e) {
                }

                foreach ($rawMajors as $m) {
                    $combos = $comboMap[$m['ma_nganh']] ?? [];
                    $m['to_hop_xet_tuyen'] = !empty($combos) ? implode(', ', $combos) : ($m['khoi_xet_tuyen'] ?? '');
                    $majors[] = $m;
                }
            } catch (\Exception $e) {
                return [];
            }
            return $majors;
        });
    }

    public function getActiveMajorsWithCombinationsBySession($sessionId)
    {
        $cacheKey = 'active_majors_with_combinations_session_' . ($sessionId ?: '0');
        return Cache::remember($cacheKey, 60, function () use ($sessionId) {
            $majors = [];
            try {
                $db = Database::getInstance()->getConnection();

                // Kiểm tra xem đợt này đã có cấu hình trong admission_benchmarks chưa
                $stmtCheck = $db->prepare("SELECT 1 FROM admission_benchmarks WHERE session_id = ? LIMIT 1");
                $stmtCheck->execute([$sessionId]);
                $hasSavedConfig = (bool)$stmtCheck->fetch();

                if ($hasSavedConfig) {
                    $stmt = $db->prepare("
                        SELECT n.* 
                        FROM dm_nganh n 
                        JOIN admission_benchmarks ab ON n.ma_nganh = ab.ma_nganh 
                        WHERE ab.session_id = ? AND (ab.kich_hoat = true OR ab.kich_hoat = '1')
                        ORDER BY n.ma_nganh ASC
                    ");
                    $stmt->execute([$sessionId]);
                } else {
                    $stmt = $db->query("
                        SELECT * 
                        FROM dm_nganh 
                        WHERE COALESCE(kich_hoat, true) = true 
                        ORDER BY ma_nganh ASC
                    ");
                }
                
                $rawMajors = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $comboMap = [];
                try {
                    $stmtCombos = $db->query("
                        SELECT nth.ma_nganh, th.ma_to_hop 
                        FROM dm_nganh_to_hop nth 
                        JOIN dm_to_hop th ON nth.to_hop_id = th.id
                    ");
                    while ($row = $stmtCombos->fetch(PDO::FETCH_ASSOC)) {
                        $comboMap[$row['ma_nganh']][] = $row['ma_to_hop'];
                    }
                } catch (\Exception $e) {
                }

                foreach ($rawMajors as $m) {
                    $combos = $comboMap[$m['ma_nganh']] ?? [];
                    $m['to_hop_xet_tuyen'] = !empty($combos) ? implode(', ', $combos) : ($m['khoi_xet_tuyen'] ?? '');
                    $majors[] = $m;
                }
            } catch (\Exception $e) {
                return [];
            }
            return $majors;
        });
    }

    public function getMajorCombinations($majorCode)
    {
        return Cache::remember('major_combinations_' . $majorCode, 60, function () use ($majorCode) {
            $Combinations = [];
            try {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("
                    SELECT ma_to_hop 
                    FROM dm_nganh_to_hop 
                    WHERE ma_nganh = ?
                ");
                $stmt->execute([$majorCode]);
                return $stmt->fetchAll(PDO::FETCH_COLUMN);
            } catch (\Exception $e) {
                return [];
            }
        });
    }

    public function getPriorityAreas()
    {
        return Cache::remember('priority_areas', 600, function () {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->query("SELECT ma_kv, diem_uu_tien FROM dm_khu_vuc");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $map = [];
            foreach ($rows as $r) {
                $map[trim($r['ma_kv'])] = (float)$r['diem_uu_tien'];
            }
            return $map;
        });
    }

    public function getPriorityObjects()
    {
        return Cache::remember('priority_objects', 600, function () {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->query("SELECT ma_dt, diem_uu_tien FROM dm_doi_tuong");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $map = [];
            foreach ($rows as $r) {
                $map[trim($r['ma_dt'])] = (float)$r['diem_uu_tien'];
            }
            return $map;
        });
    }

    public function getSetting($key)
    {
        return $this->model->getSetting($key);
    }

    /**
     * Load visibility and registration config for all admission tiers in one cached query.
     */
    public function getAdmissionTiersConfig(): array
    {
        $raw = Cache::remember('admission_tiers_config', 60, function () {
            $keys = [
                'show_tier_dai_hoc', 'allow_register_dai_hoc',
                'show_tier_lien_thong', 'allow_register_lien_thong',
                'show_tier_thac_si', 'allow_register_thac_si',
            ];
            $placeholders = implode(',', array_fill(0, count($keys), '?'));
            $stmt = $this->db->prepare("SELECT key, value FROM settings WHERE key IN ($placeholders)");
            $stmt->execute($keys);
            return $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
        });

        $flag = fn(string $key): bool => ($raw[$key] ?? '1') === '1';

        return [
            'dai_hoc' => [
                'key' => 'dai_hoc',
                'tab' => 'dh',
                'label' => 'Đại học Chính quy',
                'short_label' => 'Đại học chính quy',
                'show' => $flag('show_tier_dai_hoc'),
                'allow_register' => $flag('allow_register_dai_hoc'),
            ],
            'lien_thong' => [
                'key' => 'lien_thong',
                'tab' => 'lt',
                'label' => 'Liên thông VLVH',
                'short_label' => 'Đại học Liên thông',
                'show' => $flag('show_tier_lien_thong'),
                'allow_register' => $flag('allow_register_lien_thong'),
            ],
            'thac_si' => [
                'key' => 'thac_si',
                'tab' => 'ts',
                'label' => 'Thạc sĩ (Sau đại học)',
                'short_label' => 'Tuyển sinh Thạc sĩ',
                'show' => $flag('show_tier_thac_si'),
                'allow_register' => $flag('allow_register_thac_si'),
            ],
        ];
    }

    public function getEmailTemplates()
    {
        return $this->model->getEmailTemplates();
    }

    public function isPedagogyProvinceAllowed($majorCode, $provinceCode)
    {
        // 1. Check Specific Major Config First
        $major = $this->model->find('dm_nganh', $majorCode, 'ma_nganh');
        if ($major && !empty($major['khu_vuc_tuyen_sinh'])) {
            $allowedProvinces = explode(',', $major['khu_vuc_tuyen_sinh']);
            // Trim whitespace just in case
            $allowedProvinces = array_map('trim', $allowedProvinces);
            return in_array((string)$provinceCode, $allowedProvinces);
        }

        // 2. Fallback to Group Rule (Prefix 7140 for 2026 / 1402 for 2027)
        $prefix = substr((string)$majorCode, 0, 4);
        if (!in_array($prefix, ['7140', '1402'], true)) {
            return true;
        }
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM config_vung_tuyen_sinh WHERE ma_nganh_prefix = ? AND ma_tinh = ?");
        $stmt->execute([$prefix, $provinceCode]);
        return $stmt->fetchColumn() > 0;
    }

    public function getHomeSettings()
    {
        $settings = [
            'video_url' => 'czCebfco6_g',
            'stats_majors' => '27',
            'stats_quota' => '3070',
            'stats_employ' => '98%',
            'announcement' => '',
            'countdown_enabled' => '0',
            'countdown_title' => '',
            'countdown_deadline' => ''
        ];

        try {
            $stmt = $this->db->query("SELECT key, value FROM cau_hinh WHERE key IN ('home_video_url', 'home_stats_majors', 'home_stats_quota', 'home_stats_employment', 'home_announcement', 'countdown_enabled', 'countdown_title', 'countdown_deadline')");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($row['key'] === 'home_video_url') $settings['video_url'] = $row['value'];
                if ($row['key'] === 'home_stats_majors') $settings['stats_majors'] = $row['value'];
                if ($row['key'] === 'home_stats_quota') $settings['stats_quota'] = $row['value'];
                if ($row['key'] === 'home_stats_employment') $settings['stats_employ'] = $row['value'];
                if ($row['key'] === 'home_announcement') $settings['announcement'] = $row['value'];
                if ($row['key'] === 'countdown_enabled') $settings['countdown_enabled'] = $row['value'];
                if ($row['key'] === 'countdown_title') $settings['countdown_title'] = $row['value'];
                if ($row['key'] === 'countdown_deadline') $settings['countdown_deadline'] = $row['value'];
            }
        } catch (\Exception $e) {
        }
        return $settings;
    }

    public function updateHomeSettings($videoId, $statsMajors, $statsQuota, $statsEmploy, $announcement, $countdown = [])
    {
        try {
            $stmt = $this->db->prepare("INSERT INTO cau_hinh (key, value) VALUES (?,?) ON CONFLICT (key) DO UPDATE SET value = EXCLUDED.value");
            $stmt->execute(['home_video_url', $videoId]);
            $stmt->execute(['home_stats_majors', $statsMajors]);
            $stmt->execute(['home_stats_quota', $statsQuota]);
            $stmt->execute(['home_stats_employment', $statsEmploy]);
            $stmt->execute(['home_announcement', $announcement]);
            
            if (!empty($countdown)) {
                if (isset($countdown['enabled'])) $stmt->execute(['countdown_enabled', $countdown['enabled']]);
                if (isset($countdown['title'])) $stmt->execute(['countdown_title', $countdown['title']]);
                if (isset($countdown['deadline'])) $stmt->execute(['countdown_deadline', $countdown['deadline']]);
            }

            // Sync back to settings table
            $this->model->setSetting('home_announcement', $announcement);
            if (!empty($countdown)) {
                if (isset($countdown['enabled'])) $this->model->setSetting('countdown_enabled', $countdown['enabled']);
                if (isset($countdown['title'])) $this->model->setSetting('countdown_title', $countdown['title']);
                if (isset($countdown['deadline'])) $this->model->setSetting('countdown_deadline', $countdown['deadline']);
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getZoneConfigs()
    {
        return $this->model->getZoneConfigs();
    }

    public function getWard($id)
    {
        if (!$id) return null;
        return Cache::remember('ward_' . $id, 60 * 24, function () use ($id) {
            return $this->model->find('dm_xa', $id, 'ma_xa');
        });
    }

    public function getSchool($id)
    {
        if (!$id) return null;
        return Cache::remember('school_' . $id, 60 * 24, function () use ($id) {
            return $this->model->findSchool($id);
        });
    }
}
