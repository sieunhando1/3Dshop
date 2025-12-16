<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/News.php';

class AdminNewsController extends BaseController {
    private $newsModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        $this->newsModel = new News();
    }
    
    public function index($page = 1) {
        $page = max(1, (int)$page);
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? 'all';
        $limit = 10;
        
        $news = $this->newsModel->getAll($page, $limit, $status, $search);
        $total = $this->newsModel->count($status, $search);
        $totalPages = max(1, ceil($total / $limit));
        
        $this->view('admin/news/index', [
            'news' => $news,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search,
            'status' => $status
        ]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $excerpt = $_POST['excerpt'] ?? '';
            $status = $_POST['status'] ?? 'published';
            $authorId = $_SESSION['user_id'] ?? null;
            
            // Validation
            if (empty($title) || empty($content)) {
                $this->view('admin/news/create', [
                    'error' => 'Vui lòng điền đầy đủ tiêu đề và nội dung'
                ]);
                return;
            }
            
            // Generate slug from title
            $slug = $this->newsModel->generateSlug($title);
            
            // Handle image upload
            $image = $this->uploadImage();
            if ($image === false) {
                $this->view('admin/news/create', [
                    'error' => 'Lỗi upload hình ảnh. Vui lòng kiểm tra định dạng file'
                ]);
                return;
            }
            
            if ($this->newsModel->create($title, $slug, $content, $excerpt, $image, $authorId, $status)) {
                $this->redirect('admin/news?success=created');
            } else {
                $this->view('admin/news/create', [
                    'error' => 'Tạo tin tức thất bại'
                ]);
            }
        } else {
            $this->view('admin/news/create');
        }
    }
    
    public function edit($id) {
        $news = $this->newsModel->findById($id);
        
        if (!$news) {
            $this->redirect('admin/news');
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $excerpt = $_POST['excerpt'] ?? '';
            $status = $_POST['status'] ?? 'published';
            
            if (empty($title) || empty($content)) {
                $this->view('admin/news/edit', [
                    'news' => $news,
                    'error' => 'Vui lòng điền đầy đủ tiêu đề và nội dung'
                ]);
                return;
            }
            
            // Generate slug from title
            $slug = $this->newsModel->generateSlug($title);
            
            // Check if slug already exists (excluding current news)
            $existingNews = $this->newsModel->findBySlug($slug);
            if ($existingNews && $existingNews['id'] != $id) {
                $slug = $slug . '-' . time();
            }
            
            // Handle image upload
            $image = null;
            if (!empty($_FILES['image']['name'])) {
                $image = $this->uploadImage();
                if ($image === false) {
                    $this->view('admin/news/edit', [
                        'news' => $news,
                        'error' => 'Lỗi upload hình ảnh'
                    ]);
                    return;
                }
            }
            
            if ($this->newsModel->update($id, $title, $slug, $content, $excerpt, $image, $status)) {
                $this->redirect('admin/news?success=updated');
            } else {
                $this->view('admin/news/edit', [
                    'news' => $news,
                    'error' => 'Cập nhật thất bại'
                ]);
            }
        } else {
            $this->view('admin/news/edit', [
                'news' => $news
            ]);
        }
    }
    
    public function detail($id) {
        $news = $this->newsModel->findById($id);
        
        if (!$news) {
            $this->redirect('admin/news');
            return;
        }
        
        $this->view('admin/news/detail', [
            'news' => $news
        ]);
    }
    
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->newsModel->delete($id)) {
                $this->json(['success' => true]);
            } else {
                $this->json(['success' => false, 'message' => 'Xóa thất bại'], 500);
            }
        }
    }
    
    private function uploadImage() {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return null; // No file uploaded
        }
        
        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, ALLOWED_IMAGE_TYPES)) {
            return false;
        }
        
        $filename = uniqid() . '.' . $ext;
        
        // Tạo thư mục images nếu chưa có
        if (!is_dir(IMAGE_DIR)) {
            mkdir(IMAGE_DIR, 0777, true);
        }
        
        $targetPath = IMAGE_DIR . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Trả về đường dẫn tương đối: images/filename.ext
            return 'images/' . $filename;
        }
        
        return false;
    }
}






