<?php
namespace App\Models;

use App\Core\Model;
use PDO;

class ApiClient extends Model {
    protected $table = 'api_clients';

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByTokenOrKey($token, $clientKey = null) {
        if ($clientKey) {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE client_key = ? AND secret_token = ? AND is_active = TRUE");
            $stmt->execute([$clientKey, $token]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE secret_token = ? AND is_active = TRUE");
            $stmt->execute([$token]);
        }
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $stmt = $this->db->query("
            SELECT c.*, 
                   (SELECT COUNT(*) FROM api_logs l WHERE l.client_id = c.id AND l.created_at >= CURRENT_DATE) as requests_today,
                   (SELECT COUNT(*) FROM api_logs l WHERE l.client_id = c.id) as total_requests
            FROM {$this->table} c
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $clientKey = 'hvu_' . substr(bin2hex(random_bytes(6)), 0, 10);
        $secretToken = bin2hex(random_bytes(32));

        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} (name, client_key, secret_token, ip_whitelist, permissions, rate_limit_per_minute, description, is_active)
            VALUES (?, ?, ?, ?, ?::jsonb, ?, ?, ?)
            RETURNING id
        ");

        $permissions = is_array($data['permissions']) ? json_encode($data['permissions']) : json_encode(['read:admitted']);
        $ipWhitelist = !empty($data['ip_whitelist']) ? trim($data['ip_whitelist']) : null;
        $rateLimit = !empty($data['rate_limit']) ? (int)$data['rate_limit'] : 120;
        $isActive = isset($data['is_active']) ? (bool)$data['is_active'] : true;

        $stmt->execute([
            $data['name'],
            $clientKey,
            $secretToken,
            $ipWhitelist,
            $permissions,
            $rateLimit,
            $data['description'] ?? '',
            $isActive ? 't' : 'f'
        ]);

        return $stmt->fetchColumn();
    }

    public function updateClient($id, $data) {
        $fields = [
            'name' => $data['name'],
            'ip_whitelist' => !empty($data['ip_whitelist']) ? trim($data['ip_whitelist']) : null,
            'permissions' => json_encode($data['permissions'] ?? []),
            'rate_limit_per_minute' => (int)($data['rate_limit'] ?? 120),
            'description' => $data['description'] ?? '',
            'is_active' => !empty($data['is_active']) ? 't' : 'f',
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $stmt = $this->db->prepare("
            UPDATE {$this->table}
            SET name = :name,
                ip_whitelist = :ip_whitelist,
                permissions = :permissions::jsonb,
                rate_limit_per_minute = :rate_limit_per_minute,
                description = :description,
                is_active = :is_active,
                updated_at = :updated_at
            WHERE id = :id
        ");

        $fields['id'] = $id;
        return $stmt->execute($fields);
    }

    public function regenerateToken($id) {
        $newToken = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare("UPDATE {$this->table} SET secret_token = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$newToken, $id]);
        return $newToken;
    }

    public function deleteClient($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateLastUsed($id) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET last_used_at = NOW() WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function logRequest($clientId, $endpoint, $method, $ip, $params, $code, $durationMs) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO api_logs (client_id, endpoint, method, ip_address, request_params, response_code, duration_ms)
                VALUES (?, ?, ?, ?, ?::jsonb, ?, ?)
            ");
            $paramsJson = $params ? json_encode($params, JSON_UNESCAPED_UNICODE) : null;
            $stmt->execute([$clientId, $endpoint, $method, $ip, $paramsJson, $code, $durationMs]);
        } catch (\Exception $e) {
            // Silently fail log so we never block main API response
        }
    }

    public function getLogs($clientId = null, $limit = 50, $offset = 0) {
        $where = $clientId ? "WHERE l.client_id = " . (int)$clientId : "";
        $stmt = $this->db->prepare("
            SELECT l.*, c.name as client_name
            FROM api_logs l
            LEFT JOIN api_clients c ON l.client_id = c.id
            $where
            ORDER BY l.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats() {
        $stmt = $this->db->query("
            SELECT 
                (SELECT COUNT(*) FROM api_clients) as total_clients,
                (SELECT COUNT(*) FROM api_clients WHERE is_active = TRUE) as active_clients,
                (SELECT COUNT(*) FROM api_logs WHERE created_at >= CURRENT_DATE) as today_requests,
                (SELECT COUNT(*) FROM api_logs WHERE created_at >= CURRENT_DATE AND response_code >= 400) as today_errors
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [
            'total_clients' => 0,
            'active_clients' => 0,
            'today_requests' => 0,
            'today_errors' => 0
        ];
    }
}
