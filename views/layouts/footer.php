        <footer class="footer-modern">
            <div class="footer-container">
                <div class="footer-content">
                    <div class="footer-section">
                        <h3 class="footer-logo">Ân Mô Hình</h3>
                        <p class="footer-description">
                            Chuyên cung cấp mô hình figure anime, manga, game chính hãng. Đa dạng các dòng: Scale Figure, Prize Figure, Nendoroid, Figma, Pop Up Parade với giá tốt nhất thị trường.
                        </p>
                        <div class="footer-social">
                            <a href="#" class="social-link" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-link" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-link" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-link" title="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="footer-section">
                        <h4 class="footer-title">Công ty</h4>
                        <ul class="footer-links">
                            <li><a href="<?= BASE_URL ?>#about">Về chúng tôi</a></li>
                            <li><a href="<?= BASE_URL ?>#news">Tin tức</a></li>
                            <li><a href="<?= BASE_URL ?>#careers">Tuyển dụng</a></li>
                            <li><a href="<?= BASE_URL ?>#contact">Liên hệ</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h4 class="footer-title">Hỗ trợ</h4>
                        <ul class="footer-links">
                            <li><a href="<?= BASE_URL ?>#help">Trung tâm hỗ trợ</a></li>
                            <li><a href="<?= BASE_URL ?>#guide">Hướng dẫn sử dụng</a></li>
                            <li><a href="<?= BASE_URL ?>#faq">Câu hỏi thường gặp</a></li>
                            <li><a href="<?= BASE_URL ?>#report">Báo cáo lỗi</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h4 class="footer-title">Pháp lý</h4>
                        <ul class="footer-links">
                            <li><a href="<?= BASE_URL ?>#terms">Điều khoản sử dụng</a></li>
                            <li><a href="<?= BASE_URL ?>#privacy">Chính sách bảo mật</a></li>
                            <li><a href="<?= BASE_URL ?>#copyright">Chính sách bản quyền</a></li>
                            <li><a href="<?= BASE_URL ?>#refund">Chính sách hoàn tiền</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h4 class="footer-title">Đăng ký nhận tin</h4>
                        <p class="footer-newsletter-desc">Nhận thông báo về mô hình mới, pre-order và ưu đãi đặc biệt</p>
                        <form class="footer-newsletter" onsubmit="return false;">
                            <input type="email" placeholder="Nhập email của bạn" class="newsletter-input" required>
                            <button type="submit" class="newsletter-btn">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="footer-bottom">
                    <div class="footer-copyright">
                        <p>© <?= date('Y') ?> Ân Mô Hình. Figure anime chính hãng - Giá tốt nhất.</p>
                    </div>
                    <div class="footer-payment">
                        <span class="payment-label">Chấp nhận thanh toán:</span>
                        <div class="payment-icons">
                            <i class="fab fa-cc-visa" title="Visa"></i>
                            <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                            <i class="fab fa-cc-paypal" title="PayPal"></i>
                            <i class="fas fa-money-bill-wave" title="COD"></i>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Category Dropdown
            const categoryDropdown = document.getElementById('categoryDropdown');
            const categoryToggle = categoryDropdown?.querySelector('.dropdown-toggle');
            
            if (categoryToggle) {
                categoryToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    categoryDropdown.classList.toggle('active');
                });
            }
            
            // Auth/User Dropdown
            const authBtn = document.getElementById('authBtn');
            const authDropdown = document.getElementById('authDropdown');
            const userBtn = document.getElementById('userBtn');
            const userDropdown = document.getElementById('userDropdown');
            
            if (authBtn && authDropdown) {
                authBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    authDropdown.classList.toggle('active');
                    // Close other dropdowns
                    if (userDropdown) userDropdown.classList.remove('active');
                    if (categoryDropdown) categoryDropdown.classList.remove('active');
                });
            }
            
            if (userBtn && userDropdown) {
                userBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('active');
                    // Close other dropdowns
                    if (authDropdown) authDropdown.classList.remove('active');
                    if (categoryDropdown) categoryDropdown.classList.remove('active');
                });
            }
            
            // Close dropdowns on outside click
            document.addEventListener('click', function(e) {
                if (categoryDropdown && !categoryDropdown.contains(e.target)) {
                    categoryDropdown.classList.remove('active');
                }
                if (authDropdown && !authDropdown.contains(e.target)) {
                    authDropdown.classList.remove('active');
                }
                if (userDropdown && !userDropdown.contains(e.target)) {
                    userDropdown.classList.remove('active');
                }
            });
            
            // Mobile Menu
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuClose = document.getElementById('mobileMenuClose');
            
            if (mobileMenuToggle && mobileMenu) {
                mobileMenuToggle.addEventListener('click', function() {
                    mobileMenu.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
                
                if (mobileMenuClose) {
                    mobileMenuClose.addEventListener('click', function() {
                        mobileMenu.classList.remove('active');
                        document.body.style.overflow = '';
                    });
                }
                
                mobileMenu.querySelectorAll('a').forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.remove('active');
                        document.body.style.overflow = '';
                    });
                });
            }
            
            // Newsletter form
            const newsletterForm = document.querySelector('.footer-newsletter');
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const email = this.querySelector('.newsletter-input').value;
                    if (email) {
                        alert('Cảm ơn bạn đã đăng ký nhận tin!');
                        this.querySelector('.newsletter-input').value = '';
                    }
                });
            }
        });
    </script>
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?= BASE_URL ?>view/asset/js/<?= $js ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

