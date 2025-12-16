<?php
class Product {
    public $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($page = 1, $limit = 12, $category = '', $search = '', $minPrice = null, $maxPrice = null, $sort = 'newest') {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        
        if (!empty($category)) {
            $where[] = "category = ?";
            $params[] = $category;
        }
        
        if (!empty($search)) {
            $where[] = "(name LIKE ? OR description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        
        if ($minPrice !== null) {
            $where[] = "price >= ?";
            $params[] = $minPrice;
        }
        
        if ($maxPrice !== null) {
            $where[] = "price <= ?";
            $params[] = $maxPrice;
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        
        // Determine sort order
        $orderBy = "ORDER BY ";
        switch ($sort) {
            case 'oldest':
                $orderBy .= "created_at ASC";
                break;
            case 'price_low':
                $orderBy .= "price ASC";
                break;
            case 'price_high':
                $orderBy .= "price DESC";
                break;
            case 'popular':
                $orderBy .= "views DESC";
                break;
            case 'newest':
            default:
                $orderBy .= "created_at DESC";
                break;
        }
        
        $stmt = $this->db->prepare("SELECT * FROM products $whereClause $orderBy LIMIT $limit OFFSET $offset");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($name, $description, $price, $discount, $category, $stock, $modelFile, $thumbnail) {
        $stmt = $this->db->prepare("INSERT INTO products (name, description, price, discount, category, stock, model_file, thumbnail, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        return $stmt->execute([$name, $description, $price, $discount, $category, $stock, $modelFile, $thumbnail]);
    }
    
    public function update($id, $name, $description, $price, $discount, $category, $stock, $modelFile = null, $thumbnail = null) {
        $fields = ["name = ?", "description = ?", "price = ?", "discount = ?", "category = ?", "stock = ?"];
        $params = [$name, $description, $price, $discount, $category, $stock];
        
        if ($modelFile !== null) {
            $fields[] = "model_file = ?";
            $params[] = $modelFile;
        }
        
        if ($thumbnail !== null) {
            $fields[] = "thumbnail = ?";
            $params[] = $thumbnail;
        }
        
        $params[] = $id;
        $stmt = $this->db->prepare("UPDATE products SET " . implode(", ", $fields) . " WHERE id = ?");
        return $stmt->execute($params);
    }
    
    public function delete($id) {
        // Get product to delete files
        $product = $this->findById($id);
        if ($product) {
            if ($product['model_file'] && file_exists(UPLOAD_DIR . $product['model_file'])) {
                unlink(UPLOAD_DIR . $product['model_file']);
            }
            if ($product['thumbnail'] && file_exists(UPLOAD_DIR . $product['thumbnail'])) {
                unlink(UPLOAD_DIR . $product['thumbnail']);
            }
            // Delete all product images
            $this->deleteAllImages($id);
        }
        
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function incrementViews($id) {
        $stmt = $this->db->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function count($category = '', $search = '', $minPrice = null, $maxPrice = null) {
        $where = [];
        $params = [];
        
        if (!empty($category)) {
            $where[] = "category = ?";
            $params[] = $category;
        }
        
        if (!empty($search)) {
            $where[] = "(name LIKE ? OR description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        
        if ($minPrice !== null) {
            $where[] = "price >= ?";
            $params[] = $minPrice;
        }
        
        if ($maxPrice !== null) {
            $where[] = "price <= ?";
            $params[] = $maxPrice;
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM products $whereClause");
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }
    
    public function getFeatured($limit = 8) {
        $stmt = $this->db->prepare("SELECT * FROM products ORDER BY views DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    public function getCategories() {
        $stmt = $this->db->prepare("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != '' ORDER BY category");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function getRelated($productId, $category, $limit = 6) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id != ? AND category = ? AND stock > 0 ORDER BY views DESC, created_at DESC LIMIT ?");
        $stmt->execute([$productId, $category, $limit]);
        return $stmt->fetchAll();
    }
    
    // Product Images methods
    public function getImages($productId) {
        $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY display_order ASC, id ASC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }
    
    public function addImage($productId, $imagePath, $displayOrder = 0) {
        $stmt = $this->db->prepare("INSERT INTO product_images (product_id, image_path, display_order) VALUES (?, ?, ?)");
        return $stmt->execute([$productId, $imagePath, $displayOrder]);
    }
    
    public function deleteImage($imageId) {
        // Get image to delete file
        $stmt = $this->db->prepare("SELECT * FROM product_images WHERE id = ?");
        $stmt->execute([$imageId]);
        $image = $stmt->fetch();
        
        if ($image) {
            if (file_exists(UPLOAD_DIR . $image['image_path'])) {
                unlink(UPLOAD_DIR . $image['image_path']);
            }
            $stmt = $this->db->prepare("DELETE FROM product_images WHERE id = ?");
            return $stmt->execute([$imageId]);
        }
        return false;
    }
    
    public function deleteAllImages($productId) {
        $images = $this->getImages($productId);
        foreach ($images as $image) {
            if (file_exists(UPLOAD_DIR . $image['image_path'])) {
                unlink(UPLOAD_DIR . $image['image_path']);
            }
        }
        $stmt = $this->db->prepare("DELETE FROM product_images WHERE product_id = ?");
        return $stmt->execute([$productId]);
    }
    
    // Calculate final price after discount
    public static function calculateFinalPrice($price, $discount) {
        if ($discount > 0 && $discount <= 100) {
            return $price * (1 - $discount / 100);
        }
        return $price;
    }
    
    // Get discount amount
    public static function getDiscountAmount($price, $discount) {
        if ($discount > 0 && $discount <= 100) {
            return $price * ($discount / 100);
        }
        return 0;
    }
}
?>







