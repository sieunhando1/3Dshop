<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Product.php';

class AdminProductController extends BaseController {
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        $this->productModel = new Product();
    }
    
    public function index($page = null) {
        // Lấy page từ route parameter hoặc query string
        if ($page === null) {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        }
        $page = max(1, (int)$page);
        $search = $_GET['search'] ?? '';
        $limit = 9;
        
        $products = $this->productModel->getAll($page, $limit, '', $search);
        $total = $this->productModel->count('', $search);
        $totalPages = ceil($total / $limit);
        
        $this->view('admin/products/index', [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'search' => $search
        ]);
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? 0;
            $discount = $_POST['discount'] ?? 0;
            $category = $_POST['category'] ?? '';
            $stock = $_POST['stock'] ?? 0;
            
            // Validation
            if (empty($name) || empty($description) || $price <= 0 || $stock < 0) {
                $this->view('admin/products/create', [
                    'error' => 'Vui lòng điền đầy đủ thông tin hợp lệ'
                ]);
                return;
            }
            
            // Validate discount
            if ($discount < 0 || $discount > 100) {
                $this->view('admin/products/create', [
                    'error' => 'Giảm giá phải từ 0% đến 100%'
                ]);
                return;
            }
            
            // Handle file uploads
            $modelFile = $this->uploadModel();
            $thumbnail = $this->uploadThumbnail();
            
            // Only thumbnail is required, model_file is optional
            if ($thumbnail === false) {
                $this->view('admin/products/create', [
                    'error' => 'Vui lòng upload hình ảnh thumbnail. Định dạng: .jpg, .jpeg, .png, .gif'
                ]);
                return;
            }
            
            // If model file upload failed (but was provided), show error
            if ($modelFile === false && isset($_FILES['model_file']) && $_FILES['model_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $this->view('admin/products/create', [
                    'error' => 'Lỗi upload file mô hình 3D. Vui lòng kiểm tra định dạng file (.glb hoặc .gltf)'
                ]);
                return;
            }
            
            if ($this->productModel->create($name, $description, $price, $discount, $category, $stock, $modelFile, $thumbnail)) {
                // Get the last inserted product ID
                $productId = $this->productModel->db->lastInsertId();
                
                // Handle multiple images upload
                if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                    $this->uploadMultipleImages($productId);
                }
                
                $this->redirect('admin/products?success=created');
            } else {
                $this->view('admin/products/create', [
                    'error' => 'Tạo sản phẩm thất bại'
                ]);
            }
        } else {
            $categories = $this->productModel->getCategories();
            $this->view('admin/products/create', ['categories' => $categories]);
        }
    }
    
    public function deleteImage($imageId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->productModel->deleteImage($imageId)) {
                $this->json(['success' => true]);
            } else {
                $this->json(['success' => false, 'message' => 'Xóa ảnh thất bại'], 500);
            }
        }
    }
    
    public function edit($id) {
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            $this->redirect('admin/products');
            return;
        }
        
        $productImages = $this->productModel->getImages($id);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? 0;
            $discount = $_POST['discount'] ?? 0;
            $category = $_POST['category'] ?? '';
            $stock = $_POST['stock'] ?? 0;
            
            if (empty($name) || empty($description) || $price <= 0 || $stock < 0) {
                $categories = $this->productModel->getCategories();
                $this->view('admin/products/edit', [
                    'product' => $product,
                    'categories' => $categories,
                    'productImages' => $productImages,
                    'error' => 'Vui lòng điền đầy đủ thông tin hợp lệ'
                ]);
                return;
            }
            
            // Validate discount
            if ($discount < 0 || $discount > 100) {
                $categories = $this->productModel->getCategories();
                $this->view('admin/products/edit', [
                    'product' => $product,
                    'categories' => $categories,
                    'productImages' => $productImages,
                    'error' => 'Giảm giá phải từ 0% đến 100%'
                ]);
                return;
            }
            
            $modelFile = null;
            $thumbnail = null;
            
            // Upload new model if provided
            if (!empty($_FILES['model_file']['name'])) {
                $modelFile = $this->uploadModel();
                if ($modelFile === false) {
                    $categories = $this->productModel->getCategories();
                    $this->view('admin/products/edit', [
                        'product' => $product,
                        'categories' => $categories,
                        'error' => 'Lỗi upload file model'
                    ]);
                    return;
                }
            }
            
            // Upload new thumbnail if provided
            if (!empty($_FILES['thumbnail']['name'])) {
                $thumbnail = $this->uploadThumbnail();
                if ($thumbnail === false) {
                    $categories = $this->productModel->getCategories();
                    $this->view('admin/products/edit', [
                        'product' => $product,
                        'categories' => $categories,
                        'error' => 'Lỗi upload thumbnail'
                    ]);
                    return;
                }
            }
            
            if ($this->productModel->update($id, $name, $description, $price, $discount, $category, $stock, $modelFile, $thumbnail)) {
                // Handle multiple images upload
                if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                    $this->uploadMultipleImages($id);
                }
                
                $this->redirect('admin/products?success=updated');
            } else {
                $categories = $this->productModel->getCategories();
                $this->view('admin/products/edit', [
                    'product' => $product,
                    'categories' => $categories,
                    'productImages' => $productImages,
                    'error' => 'Cập nhật thất bại'
                ]);
            }
        } else {
            $categories = $this->productModel->getCategories();
            $this->view('admin/products/edit', [
                'product' => $product,
                'categories' => $categories,
                'productImages' => $productImages
            ]);
        }
    }
    
    public function detail($id) {
        $product = $this->productModel->findById($id);
        
        if (!$product) {
            $this->redirect('admin/products');
            return;
        }
        
        $this->view('admin/products/detail', [
            'product' => $product
        ]);
    }
    
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->productModel->delete($id)) {
                $this->json(['success' => true]);
            } else {
                $this->json(['success' => false, 'message' => 'Xóa thất bại'], 500);
            }
        }
    }
    
    private function uploadModel() {
        if (!isset($_FILES['model_file']) || $_FILES['model_file']['error'] !== UPLOAD_ERR_OK) {
            return null; // No file uploaded
        }
        
        $file = $_FILES['model_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, ALLOWED_MODEL_TYPES)) {
            return false;
        }
        
        $filename = uniqid() . '.' . $ext;
        
        // Tạo thư mục models nếu chưa có
        if (!is_dir(MODEL_DIR)) {
            mkdir(MODEL_DIR, 0777, true);
        }
        
        $targetPath = MODEL_DIR . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            // Trả về đường dẫn tương đối: models/filename.ext
            return 'models/' . $filename;
        }
        
        return false;
    }
    
    private function uploadThumbnail() {
        if (!isset($_FILES['thumbnail']) || $_FILES['thumbnail']['error'] !== UPLOAD_ERR_OK) {
            return null; // No file uploaded
        }
        
        $file = $_FILES['thumbnail'];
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
    
    private function uploadMultipleImages($productId) {
        if (!isset($_FILES['images'])) {
            return;
        }
        
        $files = $_FILES['images'];
        $fileCount = count($files['name']);
        
        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }
            
            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            
            if (!in_array($ext, ALLOWED_IMAGE_TYPES)) {
                continue;
            }
            
            $filename = uniqid() . '.' . $ext;
            
            if (!is_dir(IMAGE_DIR)) {
                mkdir(IMAGE_DIR, 0777, true);
            }
            
            $targetPath = IMAGE_DIR . $filename;
            
            if (move_uploaded_file($files['tmp_name'][$i], $targetPath)) {
                $this->productModel->addImage($productId, 'images/' . $filename, $i);
            }
        }
    }
}

