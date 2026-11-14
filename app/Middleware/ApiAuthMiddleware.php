<?php
namespace App\Middleware;

use App\Models\ApiClient;
use App\Core\RateLimiter;

class ApiAuthMiddleware {
    protected static $currentClient = null;
    protected static $requestStartTime = null;

    public static function getCurrentClient() {
        return self::$currentClient;
    }

    public static function getRequestStartTime() {
        return self::$requestStartTime;
    }

    public function handle($requiredScope = null) {
        self::$requestStartTime = microtime(true);

        // Set response header to JSON
        header('Content-Type: application/json; charset=utf-8');

        // 1. Extract Token
        $token = null;
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        
        // Try Authorization header
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $headers['Authorization'] ?? $headers['authorization'] ?? '';
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = trim($matches[1]);
        }

        // Try custom header fallbacks
        if (!$token) {
            $token = $_SERVER['HTTP_X_API_KEY'] ?? $_SERVER['HTTP_X_CLIENT_SECRET'] 
                     ?? $headers['X-Api-Key'] ?? $headers['x-api-key']
                     ?? $headers['X-Client-Secret'] ?? $headers['x-client-secret']
                     ?? null;
        }

        $clientKey = $_SERVER['HTTP_X_CLIENT_ID'] ?? $headers['X-Client-Id'] ?? $headers['x-client-id'] ?? null;

        if (!$token) {
            $this->respondError(401, 'Yêu cầu bị từ chối: Thiếu Authorization Bearer Token hoặc X-API-KEY.');
        }

        // 2. Validate Client
        $apiClientModel = new ApiClient();
        $client = $apiClientModel->findByTokenOrKey($token, $clientKey);

        if (!$client) {
            $this->respondError(401, 'Xác thực thất bại: Token hoặc Client Key không hợp lệ hoặc đã bị vô hiệu hóa.');
        }

        // 3. Check IP Whitelist
        $clientIp = $this->getClientIp();
        if (!empty($client['ip_whitelist'])) {
            $allowedIps = array_map('trim', explode(',', $client['ip_whitelist']));
            $isIpAllowed = false;

            foreach ($allowedIps as $allowedIp) {
                if ($allowedIp === '*' || $allowedIp === $clientIp) {
                    $isIpAllowed = true;
                    break;
                }
            }

            if (!$isIpAllowed) {
                $this->respondError(403, "Địa chỉ IP [$clientIp] không nằm trong danh sách IP Whitelist được cấp phép.");
            }
        }

        // 4. Check Scope / Permission
        if ($requiredScope) {
            $permissions = is_string($client['permissions']) ? json_decode($client['permissions'], true) : ($client['permissions'] ?? []);
            if (!is_array($permissions) || !in_array($requiredScope, $permissions)) {
                $this->respondError(403, "Tài khoản API không có quyền truy cập phạm vi [$requiredScope].");
            }
        }

        // 5. Rate Limiting per Client
        $rateLimit = (int)($client['rate_limit_per_minute'] ?? 120);
        $rateLimitKey = 'api_client_' . $client['id'];
        if (!RateLimiter::check($rateLimitKey, $rateLimit, 1)) {
            $this->respondError(429, "Đã vượt quá giới hạn tần suất gọi API ($rateLimit yêu cầu / phút). Vui lòng thử lại sau.");
        }

        // 6. Update last used & save context
        self::$currentClient = $client;
        $apiClientModel->updateLastUsed($client['id']);
    }

    protected function getClientIp() {
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        }
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    protected function respondError($code, $message) {
        http_response_code($code);
        echo json_encode([
            'status' => $code,
            'success' => false,
            'message' => $message,
            'timestamp' => date('c')
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}
