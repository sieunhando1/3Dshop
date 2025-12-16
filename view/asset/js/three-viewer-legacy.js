// Three.js 3D Model Viewer - Legacy version với OrbitControls
// Sử dụng phiên bản này nếu trình duyệt không hỗ trợ ES modules

(function() {
    'use strict';
    
    // Load Three.js, GLTFLoader và OrbitControls từ CDN
    function loadScripts(callback) {
        if (typeof THREE !== 'undefined' && typeof THREE.OrbitControls !== 'undefined') {
            callback();
            return;
        }
        
        // Load Three.js
        if (typeof THREE === 'undefined') {
            const script1 = document.createElement('script');
            script1.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
            script1.onload = function() {
                loadGLTFLoader(callback);
            };
            document.head.appendChild(script1);
        } else {
            loadGLTFLoader(callback);
        }
    }
    
    function loadGLTFLoader(callback) {
        if (typeof THREE.GLTFLoader !== 'undefined') {
            loadOrbitControls(callback);
            return;
        }
        
        const script2 = document.createElement('script');
        script2.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';
        script2.onload = function() {
            loadOrbitControls(callback);
        };
        document.head.appendChild(script2);
    }
    
    function loadOrbitControls(callback) {
        if (typeof THREE.OrbitControls !== 'undefined') {
            callback();
            return;
        }
        
        const script3 = document.createElement('script');
        script3.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js';
        script3.onload = callback;
        document.head.appendChild(script3);
    }
    
    loadScripts(function() {
        window.ThreeViewer = class ThreeViewer {
            constructor(containerId, modelUrl) {
                this.container = document.getElementById(containerId);
                this.modelUrl = modelUrl;
                this.scene = null;
                this.camera = null;
                this.renderer = null;
                this.model = null;
                this.controls = null; // OrbitControls
                this.autoRotate = true;
                this.rotationSpeed = 0.5; // Tốc độ tự động xoay (độ/giây)
                
                this.init();
            }
            
            init() {
                // Scene
                this.scene = new THREE.Scene();
                this.scene.background = new THREE.Color(0xf0f0f0);
                
                // Camera
                const width = this.container.clientWidth;
                const height = this.container.clientHeight;
                this.camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);
                this.camera.position.set(0, 0, 5);
                
                // Renderer
                this.renderer = new THREE.WebGLRenderer({ antialias: true });
                this.renderer.setSize(width, height);
                this.renderer.shadowMap.enabled = true;
                this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
                this.container.appendChild(this.renderer.domElement);
                
                // Lights
                const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
                this.scene.add(ambientLight);
                
                const directionalLight1 = new THREE.DirectionalLight(0xffffff, 0.8);
                directionalLight1.position.set(5, 5, 5);
                directionalLight1.castShadow = true;
                this.scene.add(directionalLight1);
                
                const directionalLight2 = new THREE.DirectionalLight(0xffffff, 0.4);
                directionalLight2.position.set(-5, -5, -5);
                this.scene.add(directionalLight2);
                
                // Setup OrbitControls - Điều khiển camera để xem 360 độ
                this.setupOrbitControls();
                
                // Load model
                this.loadModel();
                
                // Handle resize
                window.addEventListener('resize', () => this.onWindowResize());
                
                // Animation loop
                this.animate();
            }
            
            setupOrbitControls() {
                /**
                 * OrbitControls là control chính thức của Three.js
                 * Cho phép:
                 * - Xoay camera quanh mô hình (chuột trái + kéo)
                 * - Zoom in/out (chuột giữa hoặc scroll)
                 * - Pan/dịch chuyển (chuột phải + kéo)
                 * - Tự động xoay (auto rotate)
                 */
                this.controls = new THREE.OrbitControls(this.camera, this.renderer.domElement);
                
                // Cấu hình OrbitControls
                this.controls.enableDamping = true; // Làm mượt chuyển động (damping)
                this.controls.dampingFactor = 0.05; // Độ mượt (0.01-0.1)
                
                // Giới hạn góc nhìn
                this.controls.minDistance = 1; // Khoảng cách gần nhất
                this.controls.maxDistance = 20; // Khoảng cách xa nhất
                
                // Giới hạn góc xoay (tránh lật ngược camera)
                this.controls.minPolarAngle = 0; // Góc dưới
                this.controls.maxPolarAngle = Math.PI; // Góc trên (không thể lật ngược)
                
                // Tự động xoay
                this.controls.autoRotate = this.autoRotate;
                this.controls.autoRotateSpeed = this.rotationSpeed;
                
                // Tốc độ xoay khi kéo chuột
                this.controls.rotateSpeed = 0.5;
                
                // Tốc độ zoom
                this.controls.zoomSpeed = 1.0;
                
                // Tốc độ pan (dịch chuyển)
                this.controls.panSpeed = 0.8;
                
                // Cho phép zoom
                this.controls.enableZoom = true;
                
                // Cho phép pan (dịch chuyển)
                this.controls.enablePan = true;
                
                // Target point - điểm camera sẽ xoay quanh
                this.controls.target.set(0, 0, 0);
            }
            
            loadModel() {
                const loader = new THREE.GLTFLoader();
                
                loader.load(
                    this.modelUrl,
                    (gltf) => {
                        this.model = gltf.scene;
                        
                        // Calculate bounding box to center and scale model
                        const box = new THREE.Box3().setFromObject(this.model);
                        const center = box.getCenter(new THREE.Vector3());
                        const size = box.getSize(new THREE.Vector3());
                        
                        // Center the model
                        this.model.position.sub(center);
                        
                        // Scale to fit
                        const maxDim = Math.max(size.x, size.y, size.z);
                        const scale = 2 / maxDim;
                        this.model.scale.multiplyScalar(scale);
                        
                        // Add to scene
                        this.scene.add(this.model);
                        
                        // Cập nhật target của OrbitControls về center của mô hình
                        this.controls.target.copy(center);
                        this.controls.update();
                        
                        // Điều chỉnh camera để nhìn thấy toàn bộ mô hình
                        const distance = maxDim * 1.5;
                        this.camera.position.set(distance, distance, distance);
                        this.controls.update();
                        
                        // Enable shadows
                        this.model.traverse((child) => {
                            if (child.isMesh) {
                                child.castShadow = true;
                                child.receiveShadow = true;
                            }
                        });
                        
                        // Hide loading spinner
                        const spinner = this.container.querySelector('.loading-spinner');
                        if (spinner) {
                            spinner.style.display = 'none';
                        }
                    },
                    (progress) => {
                        // Loading progress
                        if (progress.lengthComputable) {
                            const percent = (progress.loaded / progress.total * 100);
                            console.log('Loading progress:', percent + '%');
                        }
                    },
                    (error) => {
                        console.error('Error loading model:', error);
                        this.showError();
                    }
                );
            }
            
            animate() {
                requestAnimationFrame(() => this.animate());
                
                // Cập nhật OrbitControls mỗi frame (cần thiết khi enableDamping = true)
                if (this.controls) {
                    this.controls.update();
                }
                
                // Render scene
                this.renderer.render(this.scene, this.camera);
            }
            
            onWindowResize() {
                const width = this.container.clientWidth;
                const height = this.container.clientHeight;
                
                this.camera.aspect = width / height;
                this.camera.updateProjectionMatrix();
                this.renderer.setSize(width, height);
            }
            
            showError() {
                const spinner = this.container.querySelector('.loading-spinner');
                if (spinner) {
                    spinner.innerHTML = '<div class="alert alert-danger m-3">Không thể tải mô hình 3D. Vui lòng thử lại sau.</div>';
                }
            }
            
            toggleAutoRotate() {
                if (this.controls) {
                    this.controls.autoRotate = !this.controls.autoRotate;
                    return this.controls.autoRotate;
                }
                return false;
            }
            
            resetView() {
                if (this.controls && this.model) {
                    // Reset về vị trí ban đầu
                    this.controls.reset();
                    
                    // Đặt lại camera về vị trí tốt để xem mô hình
                    const box = new THREE.Box3().setFromObject(this.model);
                    const size = box.getSize(new THREE.Vector3());
                    const maxDim = Math.max(size.x, size.y, size.z);
                    const distance = maxDim * 1.5;
                    
                    this.camera.position.set(distance, distance, distance);
                    this.controls.target.set(0, 0, 0);
                    this.controls.update();
                    
                    // Bật lại auto rotate
                    this.controls.autoRotate = true;
                }
            }
            
            destroy() {
                if (this.controls) {
                    this.controls.dispose();
                }
                if (this.renderer) {
                    this.renderer.dispose();
                }
                window.removeEventListener('resize', this.onWindowResize);
            }
        };
    });
})();
