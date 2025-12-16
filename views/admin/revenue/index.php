<?php
$title = 'Quản lý doanh thu - Admin';
$pageTitle = 'Quản lý doanh thu';
$currentPage = 'revenue';
include __DIR__ . '/../layouts/header.php';
?>

<div class="revenue-page">
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= BASE_URL ?>admin/revenue" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Khoảng thời gian:</label>
                    <select name="period" class="form-select" onchange="toggleDateInputs(this.value)">
                        <option value="day" <?= $period === 'day' ? 'selected' : '' ?>>Theo giờ (24h)</option>
                        <option value="week" <?= $period === 'week' ? 'selected' : '' ?>>Theo ngày (7 ngày)</option>
                        <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Theo ngày (30 ngày)</option>
                        <option value="year" <?= $period === 'year' ? 'selected' : '' ?>>Theo tháng (1 năm)</option>
                        <option value="custom" <?= $period === 'custom' ? 'selected' : '' ?>>Tùy chỉnh</option>
                    </select>
                </div>
                <div class="col-md-3" id="startDateGroup" style="display: <?= $period === 'custom' ? 'block' : 'none' ?>;">
                    <label class="form-label">Từ ngày:</label>
                    <input type="date" name="start_date" class="form-control" value="<?= $startDate ?? '' ?>">
                </div>
                <div class="col-md-3" id="endDateGroup" style="display: <?= $period === 'custom' ? 'block' : 'none' ?>;">
                    <label class="form-label">Đến ngày:</label>
                    <input type="date" name="end_date" class="form-control" value="<?= $endDate ?? date('Y-m-d') ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Lọc
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-success">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stats-info">
                    <h6>Tổng doanh thu</h6>
                    <h3><?= number_format($stats['total_revenue'] ?? 0, 0, ',', '.') ?> đ</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-primary">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stats-info">
                    <h6>Tổng đơn hàng</h6>
                    <h3><?= number_format($stats['total_orders'] ?? 0) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-info">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stats-info">
                    <h6>Giá trị TB/đơn</h6>
                    <h3><?= number_format($stats['avg_order_value'] ?? 0, 0, ',', '.') ?> đ</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-info">
                    <h6>Khách hàng</h6>
                    <h3><?= number_format($stats['total_customers'] ?? 0) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Main Revenue Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card chart-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-line text-primary"></i> Biểu đồ doanh thu
                        </h5>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary active" onclick="changeChartType('line')">
                                <i class="fas fa-chart-line"></i> Line
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="changeChartType('bar')">
                                <i class="fas fa-chart-bar"></i> Bar
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="changeChartType('area')">
                                <i class="fas fa-chart-area"></i> Area
                            </button>
                        </div>
                    </div>
                    <canvas id="revenueChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Products Pie Chart -->
        <div class="col-lg-4 mb-4">
            <div class="card chart-card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-chart-pie text-success"></i> Top 5 sản phẩm
                    </h5>
                    <canvas id="topProductsChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue vs Orders Comparison -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-4">
            <div class="card chart-card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-chart-bar text-info"></i> So sánh doanh thu
                    </h5>
                    <canvas id="revenueComparisonChart" height="100"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card chart-card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-shopping-cart text-warning"></i> Số lượng đơn hàng
                    </h5>
                    <canvas id="ordersChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products Table -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title mb-4">
                <i class="fas fa-trophy text-warning"></i> Top 10 sản phẩm bán chạy
            </h5>
            <div class="table-responsive">
                <table class="table table-hover modern-table">
                    <thead>
                        <tr>
                            <th width="60">Hạng</th>
                            <th>Sản phẩm</th>
                            <th width="120">Đã bán</th>
                            <th width="150">Doanh thu</th>
                            <th width="100">Tỷ lệ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topProducts)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-2"></i>
                                    <p class="text-muted">Chưa có dữ liệu</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $totalRevenue = array_sum(array_column($topProducts, 'total_revenue'));
                            foreach ($topProducts as $index => $product): 
                                $percentage = $totalRevenue > 0 ? ($product['total_revenue'] / $totalRevenue * 100) : 0;
                                $rankClass = $index < 3 ? 'rank-' . ($index + 1) : '';
                            ?>
                                <tr>
                                    <td>
                                        <div class="rank-badge <?= $rankClass ?>">
                                            <?php if ($index === 0): ?>
                                                <i class="fas fa-crown"></i>
                                            <?php elseif ($index === 1): ?>
                                                <i class="fas fa-medal"></i>
                                            <?php elseif ($index === 2): ?>
                                                <i class="fas fa-award"></i>
                                            <?php else: ?>
                                                <?= $index + 1 ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($product['thumbnail']): ?>
                                                <img src="<?= UPLOAD_URL . htmlspecialchars($product['thumbnail']) ?>" 
                                                     alt="<?= htmlspecialchars($product['name']) ?>"
                                                     class="product-thumb">
                                            <?php else: ?>
                                                <div class="product-thumb-placeholder">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            <?php endif; ?>
                                            <span class="product-name"><?= htmlspecialchars($product['name']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= number_format($product['total_sold']) ?></span>
                                    </td>
                                    <td>
                                        <strong class="text-success"><?= number_format($product['total_revenue'], 0, ',', '.') ?> đ</strong>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-gradient" role="progressbar" 
                                                 style="width: <?= $percentage ?>%"
                                                 aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100">
                                                <?= number_format($percentage, 1) ?>%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.revenue-page {
    padding: 20px;
}

.stats-card {
    background: linear-gradient(135deg, #8b7355 0%, #a0826d 100%);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.3s, box-shadow 0.3s;
    color: #fff;
}

.stats-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stats-card:nth-child(1) .stats-card {
    background: linear-gradient(135deg, #8b7355 0%, #a0826d 100%);
}

.stats-card:nth-child(2) .stats-card {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.stats-card:nth-child(3) .stats-card {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.stats-card:nth-child(4) .stats-card {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: #fff;
    background: rgba(255,255,255,0.2);
}

.stats-info h6 {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.9);
    margin-bottom: 5px;
    font-weight: 500;
}

.stats-info h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: #fff;
}

.chart-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}

.chart-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
}

.card-title {
    font-weight: 600;
    color: #333;
}

.modern-table {
    margin-bottom: 0;
}

.modern-table thead th {
    background: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    text-transform: uppercase;
    font-size: 0.85rem;
    padding: 12px;
}

.modern-table tbody tr {
    transition: background-color 0.2s;
}

.modern-table tbody tr:hover {
    background-color: #f8f9fa;
}

.product-thumb {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 12px;
    border: 2px solid #f0f0f0;
}

.product-thumb-placeholder {
    width: 50px;
    height: 50px;
    background: #f0f0f0;
    border-radius: 8px;
    margin-right: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
}

.product-name {
    font-weight: 500;
    color: #333;
}

.rank-badge {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    background: #e9ecef;
    color: #495057;
}

.rank-badge.rank-1 {
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #fff;
    font-size: 1.3rem;
    box-shadow: 0 4px 10px rgba(255, 215, 0, 0.4);
}

.rank-badge.rank-2 {
    background: linear-gradient(135deg, #C0C0C0, #808080);
    color: #fff;
    font-size: 1.2rem;
    box-shadow: 0 4px 10px rgba(192, 192, 192, 0.4);
}

.rank-badge.rank-3 {
    background: linear-gradient(135deg, #CD7F32, #8B4513);
    color: #fff;
    font-size: 1.1rem;
    box-shadow: 0 4px 10px rgba(205, 127, 50, 0.4);
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar.bg-gradient {
    background: linear-gradient(90deg, #8b7355 0%, #a0826d 100%);
    font-size: 0.75rem;
    font-weight: 600;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.75rem;
    font-size: 0.875rem;
}

.btn-outline-primary.active {
    background: linear-gradient(135deg, #8b7355 0%, #a0826d 100%);
    border-color: #8b7355;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function toggleDateInputs(period) {
    const startDateGroup = document.getElementById('startDateGroup');
    const endDateGroup = document.getElementById('endDateGroup');
    
    if (period === 'custom') {
        startDateGroup.style.display = 'block';
        endDateGroup.style.display = 'block';
    } else {
        startDateGroup.style.display = 'none';
        endDateGroup.style.display = 'none';
    }
}

// Chart data
const revenueData = <?= json_encode($revenueData) ?>;
const topProducts = <?= json_encode(array_slice($topProducts ?? [], 0, 5)) ?>;
const labels = revenueData.map(item => item.period);
const revenues = revenueData.map(item => parseFloat(item.revenue));
const orders = revenueData.map(item => parseInt(item.orders));

// Chart colors
const gradientColors = {
    purple: ['rgba(102, 126, 234, 0.8)', 'rgba(118, 75, 162, 0.8)'],
    pink: ['rgba(240, 147, 251, 0.8)', 'rgba(245, 87, 108, 0.8)'],
    blue: ['rgba(79, 172, 254, 0.8)', 'rgba(0, 242, 254, 0.8)'],
    green: ['rgba(67, 233, 123, 0.8)', 'rgba(56, 249, 215, 0.8)'],
    orange: ['rgba(250, 112, 154, 0.8)', 'rgba(254, 225, 64, 0.8)']
};

// Main Revenue Chart
const ctx = document.getElementById('revenueChart').getContext('2d');
let mainChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Doanh thu (đ)',
            data: revenues,
            borderColor: 'rgb(102, 126, 234)',
            backgroundColor: createGradient(ctx, gradientColors.purple),
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBackgroundColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 15,
                    font: {
                        size: 12,
                        weight: '600'
                    }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
                callbacks: {
                    label: function(context) {
                        return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' đ';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', {
                            notation: 'compact',
                            compactDisplay: 'short'
                        }).format(value) + 'đ';
                    },
                    font: {
                        size: 11
                    }
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    font: {
                        size: 11
                    }
                }
            }
        }
    }
});

// Top Products Pie Chart
const pieCtx = document.getElementById('topProductsChart').getContext('2d');
const topProductsChart = new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: topProducts.map(p => p.name),
        datasets: [{
            data: topProducts.map(p => p.total_revenue),
            backgroundColor: [
                'rgba(102, 126, 234, 0.8)',
                'rgba(240, 147, 251, 0.8)',
                'rgba(79, 172, 254, 0.8)',
                'rgba(67, 233, 123, 0.8)',
                'rgba(250, 112, 154, 0.8)'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 10,
                    font: {
                        size: 11
                    },
                    generateLabels: function(chart) {
                        const data = chart.data;
                        return data.labels.map((label, i) => ({
                            text: label.length > 20 ? label.substring(0, 20) + '...' : label,
                            fillStyle: data.datasets[0].backgroundColor[i],
                            hidden: false,
                            index: i
                        }));
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const value = context.parsed;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return context.label + ': ' + new Intl.NumberFormat('vi-VN').format(value) + 'đ (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Revenue Comparison Bar Chart
const comparisonCtx = document.getElementById('revenueComparisonChart').getContext('2d');
const revenueComparisonChart = new Chart(comparisonCtx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Doanh thu',
            data: revenues,
            backgroundColor: createGradient(comparisonCtx, gradientColors.blue),
            borderRadius: 8,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return new Intl.NumberFormat('vi-VN').format(context.parsed.y) + ' đ';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                },
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', {
                            notation: 'compact'
                        }).format(value) + 'đ';
                    }
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Orders Chart
const ordersCtx = document.getElementById('ordersChart').getContext('2d');
const ordersChart = new Chart(ordersCtx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Số đơn hàng',
            data: orders,
            borderColor: 'rgb(250, 112, 154)',
            backgroundColor: createGradient(ordersCtx, gradientColors.orange),
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 7,
            pointBackgroundColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y + ' đơn hàng';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                },
                ticks: {
                    stepSize: 1
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Helper function to create gradient
function createGradient(ctx, colors) {
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, colors[0]);
    gradient.addColorStop(1, colors[1]);
    return gradient;
}

// Change chart type function
function changeChartType(type) {
    // Update button states
    document.querySelectorAll('.btn-group button').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.closest('button').classList.add('active');
    
    // Destroy old chart
    mainChart.destroy();
    
    // Create new chart with different type
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const config = {
        type: type === 'area' ? 'line' : type,
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu (đ)',
                data: revenues,
                borderColor: 'rgb(102, 126, 234)',
                backgroundColor: type === 'area' ? createGradient(ctx, gradientColors.purple) : 'rgba(102, 126, 234, 0.8)',
                borderWidth: 3,
                fill: type === 'area',
                tension: 0.4,
                pointRadius: type === 'line' || type === 'area' ? 5 : 0,
                pointHoverRadius: 7,
                pointBackgroundColor: '#fff',
                pointBorderWidth: 2,
                borderRadius: type === 'bar' ? 8 : 0,
                borderSkipped: false
            }]
        },
        options: mainChart.options
    };
    
    mainChart = new Chart(ctx, config);
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>



