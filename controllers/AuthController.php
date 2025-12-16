<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends BaseController {
    private $userModel;
    
    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $this->view('auth/login', ['error' => 'Vui lòng điền đầy đủ thông tin']);
                return;
            }
            
            $user = $this->userModel->findByUsername($username);
            
            if (!$user) {
                $this->view('auth/login', ['error' => 'Tên đăng nhập không tồn tại']);
                return;
            }
            
            // Debug (có thể xóa sau)
            $passwordMatch = $this->userModel->verifyPassword($password, $user['password']);
            
            if ($passwordMatch) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                // Regenerate session ID for security
                session_regenerate_id(true);
                
                if ($user['role'] === ROLE_ADMIN) {
                    $this->redirect('admin/dashboard');
                } else {
                    $this->redirect('home');
                }
            } else {
                $this->view('auth/login', ['error' => 'Mật khẩu không đúng']);
            }
        } else {
            $this->view('auth/login');
        }
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $rePassword = $_POST['re_password'] ?? '';
            
            // Validation
            if (empty($username) || empty($email) || empty($password) || empty($rePassword)) {
                $this->view('auth/register', ['error' => 'Vui lòng điền đầy đủ thông tin']);
                return;
            }
            
            if ($password !== $rePassword) {
                $this->view('auth/register', ['error' => 'Mật khẩu xác nhận không khớp']);
                return;
            }
            
            if (strlen($password) < 6) {
                $this->view('auth/register', ['error' => 'Mật khẩu phải có ít nhất 6 ký tự']);
                return;
            }
            
            // Check if username exists
            if ($this->userModel->findByUsername($username)) {
                $this->view('auth/register', ['error' => 'Tên đăng nhập đã tồn tại']);
                return;
            }
            
            // Check if email exists
            if ($this->userModel->findByEmail($email)) {
                $this->view('auth/register', ['error' => 'Email đã được sử dụng']);
                return;
            }
            
            // Create user
            if ($this->userModel->create($username, $email, $password)) {
                $this->view('auth/login', ['success' => 'Đăng ký thành công! Vui lòng đăng nhập']);
            } else {
                $this->view('auth/register', ['error' => 'Đăng ký thất bại. Vui lòng thử lại']);
            }
        } else {
            $this->view('auth/register');
        }
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('home');
    }
}

