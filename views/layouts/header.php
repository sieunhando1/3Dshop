<?php
$cartCount = 0;
if (isset($currentUser) && $currentUser) {
    require_once __DIR__ . '/../../models/Cart.php';
    $cartModel = new Cart();
    $cartCount = $cartModel->count($currentUser['id']);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Ân Mô Hình - Figure Anime Chính Hãng' ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/fonts/fontawesome-free-5.15.1-web/css/all.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Modern UI Styles -->
    <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/base.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/modern-theme.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/modern-components.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/modern-forms.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/vexori-header.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/footer-modern.css">
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>view/asset/css/<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <section class="page">
        <header class="header vexori-style">
            <div class="header-container">
                <div class="header-top">
                    <div class="header-left">
                        <a href="<?= BASE_URL ?>" class="logo-link">
                            <span class="logo-text">Ân Mô Hình</span>
                        </a>
                    </div>
                    <nav class="header-nav">
                        <ul class="nav-menu">
                            <li class="nav-item <?= ($currentPage ?? '') === 'shop' ? 'active' : '' ?>">
                                <a href="<?= BASE_URL ?>shop">Sản phẩm</a>
                            </li>
                            <li class="nav-item item-dropdown" id="categoryDropdown">
                                <a href="javascript:void(0)" class="dropdown-toggle">
                                    Danh mục <i class="fas fa-chevron-down"></i>
                                </a>
                                <ul class="dropdown-menu" id="categoryMenu">
                                    <li><a href="<?= BASE_URL ?>shop">Tất cả</a></li>
                                    <?php
                                    require_once __DIR__ . '/../../models/Product.php';
                                    $productModel = new Product();
                                    $categories = $productModel->getCategories();
                                    foreach ($categories as $cat):
                                    ?>
                                        <li><a href="<?= BASE_URL ?>shop?category=<?= urlencode($cat) ?>"><?= htmlspecialchars($cat) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                            <li class="nav-item <?= ($currentPage ?? '') === 'about' ? 'active' : '' ?>">
                                <a href="<?= BASE_URL ?>about">Về chúng tôi</a>
                            </li>
                            <li class="nav-item <?= ($currentPage ?? '') === 'news' ? 'active' : '' ?>">
                                <a href="<?= BASE_URL ?>news">Tin tức</a>
                            </li>
                            <li class="nav-item <?= ($currentPage ?? '') === 'contact' ? 'active' : '' ?>">
                                <a href="<?= BASE_URL ?>contact">Liên hệ</a>
                            </li>
                        </ul>
                    </nav>
                    <div class="header-right">
                        <div class="header-actions">
                            <!-- Auth Dropdown -->
                            <?php if ($currentUser): ?>
                                <div class="user-dropdown" id="userDropdown">
                                    <button class="user-btn" type="button" id="userBtn">
                                        <i class="fas fa-user"></i> <?= htmlspecialchars($currentUser['username']) ?> <i class="fas fa-chevron-down"></i>
                                    </button>
                                    <div class="user-menu" id="userMenu">
                                        <a href="<?= BASE_URL ?>order/history" class="user-menu-item">
                                            <i class="fas fa-shopping-bag"></i> Đơn hàng của tôi
                                        </a>
                                        <?php if ($currentUser['role'] === 'admin'): ?>
                                            <a href="<?= BASE_URL ?>admin/dashboard" class="user-menu-item">
                                                <i class="fas fa-cog"></i> Quản trị
                                            </a>
                                        <?php endif; ?>
                                        <div class="user-menu-divider"></div>
                                        <a href="<?= BASE_URL ?>auth/logout" class="user-menu-item">
                                            <i class="fas fa-sign-out-alt"></i> Đăng xuất
                                        </a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="auth-dropdown" id="authDropdown">
                                    <button class="auth-btn" type="button" id="authBtn">
                                        <i class="fas fa-user"></i> Tài khoản <i class="fas fa-chevron-down"></i>
                                    </button>
                                    <div class="auth-menu" id="authMenu">
                                        <a href="<?= BASE_URL ?>auth/login" class="auth-menu-item">
                                            <i class="fas fa-sign-in-alt"></i> Đăng nhập
                                        </a>
                                        <a href="<?= BASE_URL ?>auth/register" class="auth-menu-item">
                                            <i class="fas fa-user-plus"></i> Đăng ký
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Cart -->
                            <a href="<?= $currentUser ? BASE_URL . 'cart' : BASE_URL . 'auth/login' ?>" class="cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                <?php if ($currentUser && $cartCount > 0): ?>
                                    <span class="cart-badge" id="cart-count"><?= $cartCount ?></span>
                                <?php endif; ?>
                            </a>
                            
                            <!-- Mobile Menu Toggle -->
                            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                                <i class="fas fa-bars"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div class="mobile-menu" id="mobileMenu">
                <div class="mobile-menu-header">
                    <span>Menu</span>
                    <button class="mobile-menu-close" id="mobileMenuClose">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <ul class="mobile-nav-menu">
                    <li><a href="<?= BASE_URL ?>shop">Sản phẩm</a></li>
                    <li><a href="<?= BASE_URL ?>categories">Danh mục</a></li>
                    <li><a href="<?= BASE_URL ?>about">Về chúng tôi</a></li>
                    <li><a href="<?= BASE_URL ?>news">Tin tức</a></li>
                    <li><a href="<?= BASE_URL ?>contact">Liên hệ</a></li>
                    <?php if ($currentUser): ?>
                        <li><a href="<?= BASE_URL ?>order/history"><i class="fas fa-shopping-bag"></i> Đơn hàng của tôi</a></li>
                        <?php if ($currentUser['role'] === 'admin'): ?>
                            <li><a href="<?= BASE_URL ?>admin/dashboard"><i class="fas fa-cog"></i> Quản trị</a></li>
                        <?php endif; ?>
                        <li><a href="<?= BASE_URL ?>auth/logout"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                    <?php else: ?>
                        <li><a href="<?= BASE_URL ?>auth/login"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
                        <li><a href="<?= BASE_URL ?>auth/register"><i class="fas fa-user-plus"></i> Đăng ký</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </header>

