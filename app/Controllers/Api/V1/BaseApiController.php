<?php
namespace App\Controllers\Api\V1;

use App\Core\Controller;
use App\Models\ApiClient;
use App\Middleware\ApiAuthMiddleware;

class BaseApiController extends Controller {

    /**
     * Override CSRF validation for REST API calls
     */
    public function validateCsrf() {
        return true;
    }

    protected function getJsonBody() {
        $raw = file_get_contents('php://input');
        if (empty($raw)) {
            return $_POST;
        }
        $data = json_decode($raw, true);
        return is_array($data) ? array_merge($_POST, $data) : $_POST;
    }

    protected function jsonResponse($data, $code = 200, $message = 'Thành công', $meta = null) {
        $this->recordApiLog($code, $data);

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        $response = [
            'status' => $code,
            'success' => $code >= 200 && $code < 300,
            'message' => $message,
            'timestamp' => date('c')
        ];

        if ($meta !== null) {
            $response['meta'] = $meta;
        }

        $response['data'] = $data;

        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    protected function jsonError($message, $code = 400, $errors = null) {
        $this->recordApiLog($code, ['error' => $message, 'errors' => $errors]);

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        $response = [
            'status' => $code,
            'success' => false,
            'message' => $message,
            'timestamp' => date('c')
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    protected function recordApiLog($statusCode, $data = null) {
        $client = ApiAuthMiddleware::getCurrentClient();
        $startTime = ApiAuthMiddleware::getRequestStartTime();
        $durationMs = $startTime ? (int)round((microtime(true) - $startTime) * 1000) : null;

        $endpoint = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        if (str_contains($ip, ',')) {
            $ip = trim(explode(',', $ip)[0]);
        }

        $params = [
            'query' => $_GET,
            'body' => $method === 'POST' ? array_diff_key($this->getJsonBody(), ['password' => '', 'secret' => '']) : []
        ];

        $model = new ApiClient();
        $model->logRequest($client['id'] ?? null, $endpoint, $method, $ip, $params, $statusCode, $durationMs);
    }
}
