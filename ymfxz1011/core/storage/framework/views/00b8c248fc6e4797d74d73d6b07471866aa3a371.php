<?php $__env->startSection('content'); ?>
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1><?php echo e(__('Sell Order Details')); ?> #<?php echo e($sellOrder->order_number); ?></h1>
                <div class="section-header-button">
                    <a href="<?php echo e(route('admin.sell-orders.index')); ?>" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> <?php echo e(__('Back to List')); ?>

                    </a>
                </div>
            </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Order Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <td><strong>Order Number:</strong></td>
                                        <td><?php echo e($sellOrder->order_number); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Customer:</strong></td>
                                        <td><?php echo e($sellOrder->user->fullname ?? $sellOrder->user->username); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td><?php echo e($sellOrder->user->email); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>USDT Amount:</strong></td>
                                        <td><?php echo e(number_format($sellOrder->usdt_amount, 2)); ?> USDT</td>
                                    </tr>
                                    <tr>
                                        <td><strong>VND Amount:</strong></td>
                                        <td><?php echo e(number_format($sellOrder->vnd_amount, 0)); ?> VND</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Exchange Rate:</strong></td>
                                        <td><?php echo e(number_format($sellOrder->rate, 0)); ?> VND/USDT</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Network:</strong></td>
                                        <td><?php echo e($sellOrder->network); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td><?php echo $sellOrder->statusBadge(); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Created:</strong></td>
                                        <td><?php echo e($sellOrder->created_at->format('d/m/Y H:i')); ?></td>
                                    </tr>
                                    <?php if($sellOrder->approved_at): ?>
                                    <tr>
                                        <td><strong>Approved:</strong></td>
                                        <td><?php echo e($sellOrder->approved_at->format('d/m/Y H:i')); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Payment Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <td><strong>Wallet Address:</strong></td>
                                        <td class="text-break"><?php echo e($sellOrder->wallet_address ?: 'Not provided'); ?></td>
                                    </tr>
                                    <?php if($sellOrder->receipt_image): ?>
                                    <tr>
                                        <td><strong>Receipt:</strong></td>
                                        <td>
                                            <a href="<?php echo e(asset('storage/' . $sellOrder->receipt_image)); ?>" target="_blank" class="btn btn-sm btn-info">
                                                <i class="las la-eye"></i> View Receipt
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if($sellOrder->admin_note): ?>
                                    <tr>
                                        <td><strong>Admin Note:</strong></td>
                                        <td><?php echo e($sellOrder->admin_note); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                                
                                <?php if($sellOrder->receipt_image): ?>
                                <div class="mt-3">
                                    <img src="<?php echo e(asset('storage/' . $sellOrder->receipt_image)); ?>" 
                                         alt="Receipt" class="img-fluid" style="max-height: 300px;">
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if($sellOrder->status === 'confirmed'): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Actions</h5>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo e(route('admin.sell-orders.approve', $sellOrder)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <div class="form-group">
                                        <label for="admin_note">Admin Note (Optional)</label>
                                        <textarea name="admin_note" id="admin_note" class="form-control" rows="3" 
                                                  placeholder="Add any notes about this approval..."><?php echo e(old('admin_note')); ?></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to approve this order? The VND amount will be credited to the user account.')">
                                        <i class="las la-check"></i> Approve Order
                                    </button>
                                </form>
                                
                                <button type="button" class="btn btn-danger ml-2" data-toggle="modal" data-target="#rejectModal">
                                    <i class="las la-times"></i> Reject Order
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?php echo e(route('admin.sell-orders.reject', $sellOrder)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Reject Order</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="reject_reason">Reason for Rejection *</label>
                        <textarea name="admin_note" id="reject_reason" class="form-control" rows="4" 
                                  placeholder="Please provide a reason for rejecting this order..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo e(__('Cancel')); ?></button>
                    <button type="submit" class="btn btn-danger"><?php echo e(__('Reject Order')); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/backend/sell-orders/show.blade.php ENDPATH**/ ?>