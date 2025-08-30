<?php $__env->startPush('style'); ?>
    <style>
        .merchant-header {
            background: linear-gradient(135deg, #1e293b 0%, #374151 100%);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .trading-form {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 20px;
            backdrop-filter: blur(10px);
        }

        .amount-input {
            background: rgba(255,255,255,0.1);
            border: 1px solid #374151;
            border-radius: 10px;
            color: white;
            padding: 15px;
            font-size: 18px;
            text-align: center;
        }

        .amount-input:focus {
            background: rgba(255,255,255,0.15);
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
            color: white;
        }

        .quick-amount {
            background: rgba(255,255,255,0.1);
            border: 1px solid #374151;
            border-radius: 8px;
            color: #9ca3af;
            padding: 8px 12px;
            margin: 2px;
            transition: all 0.3s ease;
        }

        .quick-amount:hover, .quick-amount.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .trade-button {
            background: linear-gradient(45deg, #ef4444, #dc2626);
            border: none;
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .trade-button:hover {
            background: linear-gradient(45deg, #dc2626, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        }

        .info-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid #374151;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .stat-badge {
            background: #10b981;
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content2'); ?>

    <div class="container" style="padding-top: 20px;">
        <!-- Header thông tin merchant -->
        <div class="merchant-header">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="merchant-avatar me-3" style="width: 50px; height: 50px; background: linear-gradient(45deg, #3b82f6, #1d4ed8); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 20px;">
                        <?php echo e(strtoupper(substr($merchant->username, 0, 1))); ?>

                    </div>
                    <div>
                        <h5 class="text-white mb-1"><?php echo e($merchant->username); ?></h5>
                        <div class="d-flex align-items-center gap-2">
                            <span class="stat-badge"><?php echo e($merchant->success_rate); ?>% thành công</span>
                            <span class="stat-badge" style="background: #3b82f6;"><?php echo e(number_format($merchant->total_orders)); ?> lệnh</span>
                            <?php if($merchant->is_verified): ?>
                                <i class="fas fa-check-circle text-primary"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <div class="text-white h4 mb-0"><?php echo e(number_format($merchant->rate, 0)); ?> VND</div>
                    <div class="text-muted small">/ USDT</div>
                </div>
            </div>
        </div>

        <!-- Form giao dịch -->
        <div class="trading-form">
            <h6 class="text-white mb-3">Số lượng USDT muốn bán</h6>

            <form action="<?php echo e(route('user.trading.buy')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="merchant_id" value="<?php echo e($merchant->id); ?>">

                <!-- Input số lượng -->
                <div class="mb-3">
                    <input type="number" name="amount" id="usdt_amount" class="form-control amount-input"
                           placeholder="Nhập số lượng USDT" step="0.01" min="1" required>
                </div>

                <!-- Số tiền tương ứng -->
                <div class="mb-3">
                    <div class="info-card">
                        <div class="row">
                            <div class="col-6">
                                <div class="text-muted small">Số tiền nhận được</div>
                                <div class="text-white h6 mb-0" id="vnd-amount-display">0 VND</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small">Thời gian giao dịch</div>
                                <div class="text-white h6 mb-0"><?php echo e($merchant->time_limit); ?> phút</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nút số lượng nhanh -->
                <div class="mb-3">
                    <div class="d-flex flex-wrap justify-content-center">
                        <button type="button" class="quick-amount btn btn-sm" data-amount="10">10 USDT</button>
                        <button type="button" class="quick-amount btn btn-sm" data-amount="50">50 USDT</button>
                        <button type="button" class="quick-amount btn btn-sm" data-amount="100">100 USDT</button>
                        <button type="button" class="quick-amount btn btn-sm" data-amount="500">500 USDT</button>
                        <button type="button" class="quick-amount btn btn-sm" data-amount="1000">1000 USDT</button>
                    </div>
                </div>

                <!-- Thông tin giới hạn -->
                <div class="info-card mb-3">
                    <div class="text-muted small mb-1">Giới hạn giao dịch</div>
                    <div class="text-white"><?php echo e(number_format($merchant->min_limit, 0)); ?> VND - <?php echo e(number_format($merchant->max_limit, 0)); ?> VND</div>
                    <div class="text-muted small mt-2">Khả dụng: <?php echo e(number_format($merchant->available_amount, 2)); ?> USDT</div>
                </div>

                <!-- Nút bán -->
                <button type="submit" class="trade-button">
                    <i class="fas fa-handshake me-2"></i>
                    Bán USDT cho <?php echo e($merchant->username); ?>

                </button>
            </form>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const merchantRate = <?php echo e($merchant->rate); ?>;
            const usdtAmountInput = document.getElementById('usdt_amount');
            const vndAmountDisplay = document.getElementById('vnd-amount-display');
            const quickAmountButtons = document.querySelectorAll('.quick-amount');

            function formatNumber(num) {
                return new Intl.NumberFormat('vi-VN').format(num.toFixed(0));
            }

            function updateVndAmount() {
                const usdtAmount = parseFloat(usdtAmountInput.value) || 0;
                const vndAmount = usdtAmount * merchantRate;
                vndAmountDisplay.textContent = formatNumber(vndAmount) + ' VND';
            }

            usdtAmountInput.addEventListener('input', updateVndAmount);

            quickAmountButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const amount = this.getAttribute('data-amount');
                    usdtAmountInput.value = amount;
                    updateVndAmount();
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make(template().'layout.master2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/user/trading/merchant.blade.php ENDPATH**/ ?>