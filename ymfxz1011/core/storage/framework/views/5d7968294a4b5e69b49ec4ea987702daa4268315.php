<?php $__env->startSection('content'); ?>
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1><?php echo e(__('Sell Orders Statistics')); ?></h1>
            </div>
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white"><?php echo e($stats['total_orders']); ?></h4>
                                        <p class="card-text">Total Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-shopping-cart la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white"><?php echo e($stats['pending_orders']); ?></h4>
                                        <p class="card-text">Pending Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-clock la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white"><?php echo e($stats['approved_orders']); ?></h4>
                                        <p class="card-text">Approved Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-check-circle la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="card-title text-white"><?php echo e($stats['rejected_orders']); ?></h4>
                                        <p class="card-text">Rejected Orders</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="las la-times-circle la-3x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">USDT Volume</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-primary"><?php echo e(number_format($stats['total_usdt'], 2)); ?></h4>
                                            <p class="mb-0">Total USDT</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-success"><?php echo e(number_format($stats['approved_usdt'], 2)); ?></h4>
                                            <p class="mb-0">Approved USDT</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">VND Volume</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-primary"><?php echo e(number_format($stats['total_vnd'], 0)); ?></h4>
                                            <p class="mb-0">Total VND</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <h4 class="text-success"><?php echo e(number_format($stats['approved_vnd'], 0)); ?></h4>
                                            <p class="mb-0">Approved VND</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <?php if($recentOrders->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Order #</th>
                                                <th>Customer</th>
                                                <th>USDT Amount</th>
                                                <th>VND Amount</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($order->order_number); ?></td>
                                                <td><?php echo e($order->user->fullname ?? $order->user->username); ?></td>
                                                <td><?php echo e(number_format($order->usdt_amount, 2)); ?> USDT</td>
                                                <td><?php echo e(number_format($order->vnd_amount, 0)); ?> VND</td>
                                                <td><?php echo $order->statusBadge(); ?></td>
                                                <td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                                                <td>
                                                    <a href="<?php echo e(route('admin.sell-orders.show', $order)); ?>" class="btn btn-sm btn-primary">
                                                        <i class="las la-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="text-center">
                                    <p class="text-muted">No recent orders found.</p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/backend/sell-orders/statistics.blade.php ENDPATH**/ ?>