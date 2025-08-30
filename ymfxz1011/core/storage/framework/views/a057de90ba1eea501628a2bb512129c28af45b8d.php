<?php $__env->startPush('style'); ?>
    <style>
        .asset-card {
            background: rgba(255,255,255,0.1);
            border: none;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        .stat-card {
            background: rgba(255,255,255,0.1);
            border: none;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .quick-action-btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s ease;
            background: linear-gradient(45deg, #3b82f6, #1d4ed8);
            border: none;
        }
        .quick-action-btn.withdraw {
            background: linear-gradient(45deg, #ef4444, #dc2626);
        }
        .quick-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .transaction-item {
            background: rgba(255,255,255,0.05);
            border: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .transaction-item:hover {
            background: rgba(255,255,255,0.1);
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content2'); ?>

    <div class="container" style="padding-top: 20px;">
        <!-- Balance Header -->
        <div class="text-center mb-4">
            <h5 class="text-muted mb-2">Số dư tài khoản</h5>
            <h1 class="text-white mb-0" style="font-size: 2.5rem; font-weight: bold;">
                <?php echo e(number_format(@$user->balance ?? 0, 2)); ?> VNĐ
            </h1>
        </div>

        <!-- Chart Section -->
        <div class="mb-4">
            <div class="card asset-card">
                <div class="card-body p-3">
                    <canvas id="balanceChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-6">
                <div class="card stat-card">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-arrow-up-right-dots fa-2x text-success mb-2"></i>
                        <h6 class="text-white mb-1" style="font-size: 0.9rem;">Tổng Bán</h6>
                        <h5 class="text-success mb-0" style="font-weight: bold;">
                            <?php echo e(number_format($totalSold ?? 0, 2)); ?> VNĐ
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card stat-card">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-arrow-down-left-and-arrow-up-right-to-center fa-2x text-danger mb-2"></i>
                        <h6 class="text-white mb-1" style="font-size: 0.9rem;">Tổng Rút</h6>
                        <h5 class="text-danger mb-0" style="font-weight: bold;">
                            <?php echo e(number_format($totalWithdraw ?? 0, 2)); ?> VNĐ
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card" style="background: rgba(255,255,255,0.1); border: none; border-radius: 15px;">
            <div class="card-body">
                <h6 class="text-white mb-3">Thao tác nhanh</h6>
                <div class="row">
                    <div class="col-6">
                        <a href="<?php echo e(route('user.trading.index')); ?>" class="btn btn-primary w-100 quick-action-btn">
                            <i class="fas fa-handshake me-2"></i>Bán USDT
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?php echo e(route('user.withdraw')); ?>" class="btn btn-danger w-100 quick-action-btn withdraw">
                            <i class="fas fa-wallet me-2"></i>Rút tiền
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction History Preview -->
        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-white mb-0">Lịch sử giao dịch</h6>
                <a href="<?php echo e(route('user.transaction.log')); ?>" class="text-primary small">Xem tất cả</a>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card mb-2 transaction-item">
                    <div class="card-body py-2 px-3">
                        <div class="row align-items-center">
                            <div class="col-2">
                                <?php if($transaction->type == '+'): ?>
                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="fas fa-arrow-up text-white small"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="fas fa-arrow-down text-white small"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-7">
                                <h6 class="text-white mb-0 small"><?php echo e($transaction->details); ?></h6>
                                <p class="text-muted mb-0 small"><?php echo e($transaction->created_at->format('d/m/Y H:i')); ?></p>
                            </div>
                            <div class="col-3 text-end">
                        <span class="text-white small font-weight-bold">
                            <?php echo e($transaction->type); ?><?php echo e(number_format($transaction->amount, 2)); ?>

                        </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-4">
                    <p class="text-muted">Chưa có giao dịch nào</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Balance Chart
        const ctx = document.getElementById('balanceChart').getContext('2d');
        const balanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'],
                datasets: [
                    {
                        label: 'Bán',
                        data: <?php echo json_encode($weeklySold); ?>,
                        backgroundColor: '#4CAF50',
                        borderRadius: 4,
                        maxBarThickness: 20
                    },
                    {
                        label: 'Rút',
                        data: <?php echo json_encode($weeklyWithdraws); ?>,
                        backgroundColor: '#F44336',
                        borderRadius: 4,
                        maxBarThickness: 20
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9e9e9e',
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255,255,255,0.1)'
                        },
                        ticks: {
                            color: '#9e9e9e',
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make(template().'layout.master2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/user/assets/index.blade.php ENDPATH**/ ?>