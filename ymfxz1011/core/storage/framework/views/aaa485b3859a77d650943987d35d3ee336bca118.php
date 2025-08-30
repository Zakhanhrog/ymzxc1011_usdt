<?php $__env->startSection('title'); ?>
    <?php echo e($pageTitle); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="main-wrapper">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fas fa-exchange-alt me-2"></i><?php echo e($pageTitle); ?>

                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Current Rate Display -->
                        <div class="alert alert-info mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-1">Tỷ giá hiện tại</h5>
                                    <span class="h4 text-primary">1 USDT = <?php echo e(number_format($currentRate)); ?> VND</span>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <small class="text-muted">
                                        <i class="fas fa-sync fa-spin"></i> Cập nhật tự động
                                    </small>
                                </div>
                            </div>
                        </div>

                        <form action="<?php echo e(route('user.sell.store')); ?>" method="POST" id="sellForm">
                            <?php echo csrf_field(); ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="usdt_amount" class="form-label">
                                            Số lượng USDT muốn bán <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="usdt_amount" 
                                                   name="usdt_amount" 
                                                   placeholder="0.00000000" 
                                                   step="0.00000001" 
                                                   min="0.01" 
                                                   required
                                                   value="<?php echo e(old('usdt_amount')); ?>">
                                            <span class="input-group-text">USDT</span>
                                        </div>
                                        <?php $__errorArgs = ['usdt_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <small class="text-danger"><?php echo e($message); ?></small>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="vnd_amount" class="form-label">
                                            Số tiền VND nhận được
                                        </label>
                                        <div class="input-group">
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="vnd_amount" 
                                                   placeholder="0" 
                                                   readonly>
                                            <span class="input-group-text">VND</span>
                                        </div>
                                        <small class="text-muted">Tự động tính toán</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="network" class="form-label">
                                            Mạng lưới <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select" id="network" name="network" required>
                                            <option value="">Chọn mạng lưới</option>
                                            <option value="TRC20" <?php echo e(old('network') == 'TRC20' ? 'selected' : ''); ?>>TRC20 (Tron)</option>
                                            <option value="ERC20" <?php echo e(old('network') == 'ERC20' ? 'selected' : ''); ?>>ERC20 (Ethereum)</option>
                                            <option value="BEP20" <?php echo e(old('network') == 'BEP20' ? 'selected' : ''); ?>>BEP20 (BSC)</option>
                                        </select>
                                        <?php $__errorArgs = ['network'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <small class="text-danger"><?php echo e($message); ?></small>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="rate" class="form-label">
                                            Tỷ giá <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="rate" 
                                                   name="rate" 
                                                   value="<?php echo e(old('rate', $currentRate)); ?>" 
                                                   min="1000" 
                                                   step="0.01" 
                                                   required>
                                            <span class="input-group-text">VND/USDT</span>
                                        </div>
                                        <?php $__errorArgs = ['rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <small class="text-danger"><?php echo e($message); ?></small>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="wallet_address" class="form-label">
                                    Địa chỉ ví nhận USDT <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="wallet_address" 
                                       name="wallet_address" 
                                       placeholder="Nhập địa chỉ ví để nhận USDT..." 
                                       required
                                       value="<?php echo e(old('wallet_address')); ?>">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Vui lòng kiểm tra kỹ địa chỉ ví trước khi gửi
                                </small>
                                <?php $__errorArgs = ['wallet_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <small class="text-danger d-block"><?php echo e($message); ?></small>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- Transaction Info -->
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-triangle"></i> Lưu ý quan trọng:</h6>
                                <ul class="mb-0 small">
                                    <li>Sau khi tạo đơn, bạn sẽ cần upload hóa đơn chuyển khoản</li>
                                    <li>Vui lòng chuyển USDT đến địa chỉ được cung cấp</li>
                                    <li>Admin sẽ xử lý đơn trong vòng 24h</li>
                                    <li>Số tiền VND sẽ được cộng vào tài khoản sau khi được duyệt</li>
                                </ul>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Tạo đơn bán
                                </button>
                                <a href="<?php echo e(route('user.dashboard')); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Quay lại
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    // Auto calculate VND amount
    function calculateVND() {
        const usdtAmount = parseFloat($('#usdt_amount').val()) || 0;
        const rate = parseFloat($('#rate').val()) || 0;
        const vndAmount = usdtAmount * rate;
        
        if (vndAmount > 0) {
            $('#vnd_amount').val(number_format(vndAmount, 2));
        } else {
            $('#vnd_amount').val('0');
        }
    }

    // Number format function
    function number_format(number, decimals = 0) {
        return new Intl.NumberFormat('vi-VN').format(number.toFixed(decimals));
    }

    // Event listeners
    $('#usdt_amount, #rate').on('input', calculateVND);

    // Form validation
    $('#sellForm').on('submit', function(e) {
        const usdtAmount = parseFloat($('#usdt_amount').val());
        const rate = parseFloat($('#rate').val());
        
        if (usdtAmount < 0.01) {
            e.preventDefault();
            alert('Số lượng USDT tối thiểu là 0.01');
            return false;
        }
        
        if (rate < 1000) {
            e.preventDefault();
            alert('Tỷ giá tối thiểu là 1,000 VND/USDT');
            return false;
        }

        // Confirm before submit
        const vndAmount = usdtAmount * rate;
        const confirmMsg = `Xác nhận bán ${usdtAmount} USDT với tỷ giá ${number_format(rate)} VND/USDT?\n\nBạn sẽ nhận được: ${number_format(vndAmount, 2)} VND`;
        
        if (!confirm(confirmMsg)) {
            e.preventDefault();
            return false;
        }
    });

    // Initial calculation
    calculateVND();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('theme3.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/user/sell/create.blade.php ENDPATH**/ ?>