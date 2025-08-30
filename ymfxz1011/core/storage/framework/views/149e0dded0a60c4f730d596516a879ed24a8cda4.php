<nav class="navbar navbar-expand-lg main-navbar">

    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li class="bars-icon-navbar">
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg ">
                    <i data-feather="menu"></i>
                </a>
            </li>
        </ul>
        <div class="search-element">
            <a href="<?php echo e(route('home')); ?>" target="_blank" class="gr-bg-1 text-white text-decoration-none p-2 rounded"><i
                    class="fas fa-globe-africa  mr-2"></i><span
                    class="font-weight-bold"><?php echo e(__('Visit Site')); ?></span></a>
        </div>
    </form>

    <ul class="navbar-nav navbar-right">

        <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg <?php echo e(isset($notifications) && $notifications->count() > 0 ? 'beep' : ''); ?>">
                <i data-feather="user-plus"></i>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right">
                <div class="dropdown-header"><?php echo e(__('User Notifications')); ?>

                    <div class="float-right">
                        <a href="<?php echo e(route('admin.markNotification')); ?>"><?php echo e(__('Mark All As Read')); ?></a>
                    </div>
                </div>
                <div class="dropdown-list-content dropdown-list-icons">
                    <?php if(isset($notifications)): ?>
                        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('admin.user.details', $notification->data['user_id'])); ?>" class="dropdown-item dropdown-item-unread">
                                <div class="dropdown-item-icon bg-primary text-white">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="dropdown-item-desc">
                                    <?php echo e(__('New User Registration')); ?>: <?php echo e($notification->data['username']); ?>

                                    <div class="time text-primary"><?php echo e($notification->created_at->diffForHumans()); ?></div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-center"><?php echo e(__('No new user notifications')); ?></p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-center"><?php echo e(__('No new user notifications')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </li>

        <?php if(isset($sellOrderNotifications)): ?>
            <li class="dropdown dropdown-list-toggle">
                <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg <?php echo e($sellOrderNotifications->count() > 0 ? 'beep' : ''); ?>">
                    <i data-feather="shopping-cart"></i>
                </a>
                <div class="dropdown-menu dropdown-list dropdown-menu-right">
                    <div class="dropdown-header"><?php echo e(__('Sell Order Notifications')); ?></div>
                    <div class="dropdown-list-content dropdown-list-icons">
                        <?php $__empty_1 = true; $__currentLoopData = $sellOrderNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('admin.sell-orders.show', $notification->data['sell_order_id'])); ?>" class="dropdown-item dropdown-item-unread">
                                <div class="dropdown-item-icon bg-success text-white">
                                    <i class="fas fa-coins"></i>
                                </div>
                                <div class="dropdown-item-desc">
                                    <?php echo e(__('New Sell Order')); ?>: <?php echo e($notification->data['usdt_amount']); ?> USDT
                                    <div class="time text-primary"><?php echo e($notification->created_at->diffForHumans()); ?></div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p class="text-center"><?php echo e(__('No new sell order notifications')); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </li>
        <?php endif; ?>

        <li class="mx-1 my-auto nav-item dropdown no-arrow">
            <select name="" id="" class="form-control selectric changeLang">
                <?php $__currentLoopData = $language_top; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $top): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($top->short_code); ?>"
                        <?php echo e(session('locale') == $top->short_code ? 'selected' : ''); ?>>
                        <?php echo e(__(ucwords($top->name))); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </li>

        <li class="dropdown"><a href="#" data-toggle="dropdown"
                                class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                <div class="d-lg-inline-block text-capitalize"><?php echo e(__('Hi')); ?>,
                    <?php echo e(auth()->guard('admin')->user()->username); ?></div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="<?php echo e(route('admin.profile')); ?>" class="dropdown-item has-icon">
                    <i class="far fa-user"></i> <?php echo e(__('Profile')); ?>

                </a>
                <a href="<?php echo e(route('admin.logout')); ?>" class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> <?php echo e(__('Logout')); ?>

                </a>
            </div>
        </li>
    </ul>
</nav>

<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/backend/layout/navbar.blade.php ENDPATH**/ ?>