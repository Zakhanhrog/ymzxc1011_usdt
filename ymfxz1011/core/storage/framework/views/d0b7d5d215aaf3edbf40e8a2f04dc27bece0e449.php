<?php $__env->startSection('content'); ?>
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1><?php echo e(__('USDT Sell Orders Management')); ?></h1>
            </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1">
                                <h4 class="counter-value text-primary"><?php echo e($stats['total']); ?></h4>
                                <p class="text-muted">Tổng đơn</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-list-alt fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1">
                                <h4 class="counter-value text-warning"><?php echo e($stats['pending']); ?></h4>
                                <p class="text-muted">Chờ duyệt</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1">
                                <h4 class="counter-value text-success"><?php echo e($stats['approved']); ?></h4>
                                <p class="text-muted">Đã duyệt</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1">
                                <h4 class="counter-value text-info"><?php echo e(number_format($stats['total_amount'])); ?></h4>
                                <p class="text-muted">Tổng VND</p>
                            </div>
                            <div class="flex-shrink-0">
                                <i class="fas fa-money-bill-wave fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Trạng thái</label>
                                <select name="status" class="form-select">
                                    <option value="">Tất cả</option>
                                    <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Chờ duyệt</option>
                                    <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>Đã duyệt</option>
                                    <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Từ chối</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Từ ngày</label>
                                <input type="date" name="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Đến ngày</label>
                                <input type="date" name="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search me-1"></i>Lọc
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if($sellOrders->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>User</th>
                                        <th>USDT</th>
                                        <th>Tỷ giá</th>
                                        <th>VND</th>
                                        <th>Mạng</th>
                                        <th>Ngày tạo</th>
                                        <th>Trạng thái</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $sellOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo e($order->order_number); ?></strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo e($order->user->fname); ?> <?php echo e($order->user->lname); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo e($order->user->username); ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-primary">
                                                <?php echo e(number_format($order->usdt_amount, 8)); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <?php echo e(number_format($order->rate)); ?>

                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                <?php echo e(number_format($order->vnd_amount)); ?>

                                            </strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo e($order->network); ?></span>
                                        </td>
                                        <td>
                                            <small><?php echo e($order->created_at->format('d/m/Y H:i')); ?></small>
                                        </td>
                                        <td>
                                            <?php if($order->status == 'pending'): ?>
                                                <span class="badge bg-warning">Chờ duyệt</span>
                                            <?php elseif($order->status == 'approved'): ?>
                                                <span class="badge bg-success">Đã duyệt</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Từ chối</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?php echo e(route('admin.sell-orders.show', $order->id)); ?>" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <?php if($order->status == 'pending'): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-success" 
                                                        onclick="approveOrder(<?php echo e($order->id); ?>)"
                                                        title="Duyệt đơn">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        onclick="rejectOrder(<?php echo e($order->id); ?>)"
                                                        title="Từ chối">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if($sellOrders->hasPages()): ?>
                        <div class="d-flex justify-content-center">
                            <?php echo e($sellOrders->links()); ?>

                        </div>
                        <?php endif; ?>

                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Không có đơn bán nào</h5>
                            <p class="text-muted">Chưa có đơn bán USDT nào trong hệ thống.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Duyệt đơn bán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="approveForm" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ghi chú (tùy chọn)</label>
                        <textarea name="admin_note" class="form-control" rows="3" 
                                  placeholder="Nhập ghi chú cho đơn bán này..."></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Bạn có chắc chắn muốn duyệt đơn bán này? Tiền sẽ được cộng vào tài khoản user.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Duyệt đơn
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Từ chối đơn bán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectForm" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lý do từ chối <span class="text-danger">*</span></label>
                        <textarea name="admin_note" class="form-control" rows="3" 
                                  placeholder="Nhập lý do từ chối đơn bán này..." required></textarea>
                    </div>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Bạn có chắc chắn muốn từ chối đơn bán này?
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-2"></i>Từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script>
function approveOrder(orderId) {
    document.getElementById('approveForm').action = '/admin/sell-orders/' + orderId + '/approve';
    $('#approveModal').modal('show');
}

function rejectOrder(orderId) {
    document.getElementById('rejectForm').action = '/admin/sell-orders/' + orderId + '/reject';
    $('#rejectModal').modal('show');
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/backend/sell-orders/index.blade.php ENDPATH**/ ?>