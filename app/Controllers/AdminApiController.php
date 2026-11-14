<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ApiClient;

class AdminApiController extends Controller {

    protected $apiClientModel;

    public function __construct() {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect(url('/admin/login'));
        }
        $this->apiClientModel = new ApiClient();
    }

    public function index() {
        $clients = $this->apiClientModel->getAll();
        $stats = $this->apiClientModel->getStats();
        $recentLogs = $this->apiClientModel->getLogs(null, 20);

        $this->view('admin/settings/api_clients', [
            'title' => 'Quản lý Tích hợp & Khóa API - Admin',
            'clients' => $clients,
            'stats' => $stats,
            'recentLogs' => $recentLogs
        ]);
    }

    public function save() {
        $this->validateCsrf();

        $id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $ipWhitelist = trim($_POST['ip_whitelist'] ?? '');
        $rateLimit = (int)($_POST['rate_limit'] ?? 120);
        $permissions = $_POST['permissions'] ?? ['read:admitted'];
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($name)) {
            $this->redirect(url('/admin/settings/api-clients?error=' . urlencode('Tên đối tác / hệ thống không được để trống')));
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'ip_whitelist' => $ipWhitelist,
            'rate_limit' => $rateLimit,
            'permissions' => is_array($permissions) ? $permissions : [$permissions],
            'is_active' => $isActive
        ];

        if ($id > 0) {
            $this->apiClientModel->updateClient($id, $data);
            $msg = 'Cập nhật tài khoản API thành công';
        } else {
            $this->apiClientModel->create($data);
            $msg = 'Tạo tài khoản và cấp phát Khóa API mới thành công';
        }

        $this->redirect(url('/admin/settings/api-clients?success=' . urlencode($msg)));
    }

    public function regenerateToken() {
        $this->validateCsrf();
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $newToken = $this->apiClientModel->regenerateToken($id);
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                return $this->json(['success' => true, 'new_token' => $newToken]);
            }
            $this->redirect(url('/admin/settings/api-clients?success=' . urlencode('Đã tái tạo Khóa bí mật (Secret Token) mới')));
        }
        $this->redirect(url('/admin/settings/api-clients?error=' . urlencode('ID không hợp lệ')));
    }

    public function delete() {
        $this->validateCsrf();
        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->apiClientModel->deleteClient($id);
            $this->redirect(url('/admin/settings/api-clients?success=' . urlencode('Đã xóa đối tác API')));
        }
        $this->redirect(url('/admin/settings/api-clients?error=' . urlencode('ID không hợp lệ')));
    }

    public function logs() {
        $clientId = !empty($_GET['client_id']) ? (int)$_GET['client_id'] : null;
        $logs = $this->apiClientModel->getLogs($clientId, 100);

        $this->view('admin/settings/api_logs', [
            'title' => 'Nhật ký kết nối API - Admin',
            'logs' => $logs,
            'clientId' => $clientId
        ]);
    }
}
