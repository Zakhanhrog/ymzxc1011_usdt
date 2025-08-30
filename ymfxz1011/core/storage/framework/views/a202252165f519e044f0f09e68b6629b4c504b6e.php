<?php $__env->startPush('style'); ?>
<style>
    .merchant-card {
        background: linear-gradient(135deg, #1e293b 0%, #374151 100%);
        border: 1px solid #374151;
        border-radius: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .merchant-card.featured {
        border: 2px solid #fbbf24;
        box-shadow: 0 0 20px rgba(251, 191, 36, 0.3);
    }
    
    .merchant-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
    
    .merchant-card:active {
        transform: translateY(0px);
    }
    
    @media (max-width: 768px) {
        .merchant-card {
            margin-bottom: 12px;
        }
        
        .stats-row {
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .stat-item {
            font-size: 11px;
        }
    }
    
    .featured-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: linear-gradient(45deg, #fbbf24, #f59e0b);
        color: #000;
        padding: 4px 8px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: bold;
    }
    
    .merchant-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(45deg, #3b82f6, #1d4ed8);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
    }
    
    .stats-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 5px 0;
    }
    
    .stat-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
    }
    
    .like-icon {
        color: #10b981;
    }
    
    .rate-badge {
        background: #ef4444;
        color: white;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: bold;
    }
    
    .buy-button {
        background: linear-gradient(45deg, #ef4444, #dc2626);
        border: none;
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: bold;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .buy-button:hover {
        background: linear-gradient(45deg, #dc2626, #b91c1c);
        transform: scale(1.05);
    }
    
    .currency-tab {
        background: rgba(255,255,255,0.1);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        margin: 0 5px;
        color: #9ca3af;
        transition: all 0.3s ease;
    }
    
    .currency-tab.active {
        background: #3b82f6;
        color: white;
    }
    
    .filter-button {
        background: rgba(255,255,255,0.1);
        border: none;
        color: #9ca3af;
        padding: 8px 12px;
        border-radius: 8px;
        margin: 0 5px;
    }
    
    .verified-badge {
        color: #3b82f6;
        font-size: 12px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content2'); ?>

<div class="container" style="padding-top: 10px;">
    <!-- Header với tabs tiền tệ -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex">
            <button class="currency-tab active">
                <i class="fas fa-coins me-2"></i>USDT
            </button>
            <button class="currency-tab">
                <i class="fas fa-money-bill me-2"></i>Số tiền
            </button>
            <button class="currency-tab">
                <i class="fas fa-credit-card me-2"></i>Thanh toán
            </button>
        </div>
        <button class="filter-button">
            <i class="fas fa-filter"></i>
        </button>
    </div>

    <!-- Danh sách merchants -->
    <div class="merchants-list">
        <?php $__empty_1 = true; $__currentLoopData = $merchants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $merchant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="merchant-card <?php echo e($merchant->is_featured ? 'featured' : ''); ?>">
            <?php if($merchant->is_featured): ?>
                <div class="featured-badge">Quảng cáo được quảng bá</div>
            <?php endif; ?>
            
            <div class="p-3">
                <!-- Header với thông tin merchant -->
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <div class="merchant-avatar">
                            <?php echo e(strtoupper(substr($merchant->username, 0, 1))); ?>

                        </div>
                        <div class="ms-3">
                            <div class="d-flex align-items-center">
                                <h6 class="text-white mb-0 me-2"><?php echo e($merchant->username); ?></h6>
                                <?php if($merchant->is_verified): ?>
                                    <i class="fas fa-check-circle verified-badge"></i>
                                <?php endif; ?>
                                <?php if($merchant->is_featured): ?>
                                    <i class="fas fa-star text-warning ms-1"></i>
                                <?php endif; ?>
                            </div>
                            <div class="stats-row">
                                <div class="stat-item">
                                    <span class="text-muted">Lệnh</span>
                                    <span class="text-white"><?php echo e(number_format($merchant->total_orders)); ?> (<?php echo e($merchant->success_rate); ?>%)</span>
                                </div>
                                <div class="stat-item">
                                    <i class="fas fa-thumbs-up like-icon"></i>
                                    <span class="text-white"><?php echo e($merchant->like_rate); ?>%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Thời gian giao dịch -->
                    <div class="text-end">
                        <div class="text-muted small">Chuyển khoản ngân h...</div>
                        <div class="text-muted small">Chuyển khoản ngân h...</div>
                        <div class="text-muted small d-flex align-items-center">
                            <i class="fas fa-clock me-1"></i>
                            <?php echo e($merchant->time_limit); ?> phút
                        </div>
                    </div>
                </div>

                <!-- Thông tin giao dịch -->
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="d-flex align-items-baseline mb-2">
                            <span class="rate-badge me-2">đ</span>
                            <h4 class="text-white mb-0"><?php echo e(number_format($merchant->rate, 3)); ?></h4>
                            <span class="text-muted ms-1">/USDT</span>
                        </div>
                        
                        <div class="text-muted small mb-1">
                            Giới hạn <?php echo e($merchant->formatted_limit_range); ?>

                        </div>
                        
                        <div class="text-muted small">
                            Khả dụng <?php echo e($merchant->formatted_available_amount); ?>

                        </div>
                    </div>
                    
                    <div class="col-4 text-end">
                        <a href="<?php echo e(route('user.trading.merchant', $merchant->id)); ?>" class="buy-button w-100 text-center d-block text-decoration-none">
                            Bán
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5">
            <i class="fas fa-store text-muted" style="font-size: 3rem;"></i>
            <h5 class="text-muted mt-3">Không có thương nhân nào</h5>
            <p class="text-muted">Hiện tại chưa có thương nhân nào đang hoạt động</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script>
    // Xử lý click tabs tiền tệ
    $('.currency-tab').click(function() {
        $('.currency-tab').removeClass('active');
        $(this).addClass('active');
    });

    // Xử lý hover effects
    $('.merchant-card').hover(
        function() {
            $(this).addClass('shadow-lg');
        },
        function() {
            $(this).removeClass('shadow-lg');
        }
    );
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make(template().'layout.master2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/user/trading/index.blade.php ENDPATH**/ ?>