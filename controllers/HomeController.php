<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/Product.php';

class HomeController extends BaseController {
    private $productModel;
    
    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
    }
    
    public function index() {
        $featuredProducts = $this->productModel->getFeatured(8);
        $this->view('home/index', [
            'featuredProducts' => $featuredProducts
        ]);
    }
}
