<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/User.php';

class AdminUserController extends BaseController {
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        $this->userModel = new User();
    }
    
    public function index($page = 1) {
        $page = max(1, (int)$page);
        $search = $_GET['search'] ?? '';
        $limit = 10;
        
        $users = $this->userModel->getAll($page, $limit, $search);
        $total = $this->userModel->count($search);
        $totalPages = ceil($total / $limit);
        
        $this->view('admin/users/index', [
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search
        ]);
    }
    
    public function updateRole() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['user_id'] ?? 0;
            $role = $_POST['role'] ?? '';
            
            $allowedRoles = [ROLE_USER, ROLE_ADMIN];
            if (!in_array($role, $allowedRoles)) {
                $this->json(['success' => false, 'message' => 'Vai trò không hợp lệ'], 400);
                return;
            }
            
            // Prevent changing own role
            if ($id == $_SESSION['user_id']) {
                $this->json(['success' => false, 'message' => 'Không thể thay đổi vai trò của chính mình'], 400);
                return;
            }
            
            if ($this->userModel->updateRole($id, $role)) {
                $this->json(['success' => true, 'message' => 'Cập nhật vai trò thành công']);
            } else {
                $this->json(['success' => false, 'message' => 'Cập nhật thất bại'], 500);
            }
        }
    }
    
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Prevent deleting own account
            if ($id == $_SESSION['user_id']) {
                $this->json(['success' => false, 'message' => 'Không thể xóa tài khoản của chính mình'], 400);
                return;
            }
            
            if ($this->userModel->delete($id)) {
                $this->json(['success' => true]);
            } else {
                $this->json(['success' => false, 'message' => 'Xóa thất bại'], 500);
            }
        }
    }
}







