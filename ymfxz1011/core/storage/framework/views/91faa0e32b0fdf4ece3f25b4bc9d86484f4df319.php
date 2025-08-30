<style>
    .item .white {
        filter: brightness(0) saturate(100%) invert(75%) sepia(8%) saturate(259%) hue-rotate(172deg) brightness(95%) contrast(87%);
    }
    .item .active {
        filter: brightness(0) saturate(100%) invert(100%) sepia(30%) saturate(0%) hue-rotate(305deg) brightness(101%) contrast(103%) !important;
    }
    .item .hover{
        filter: brightness(0) saturate(100%) invert(100%) sepia(30%) saturate(0%) hue-rotate(305deg) brightness(101%) contrast(103%) !important;
    }
</style>

<!-- App Bottom Menu -->
<div class="appBottomMenu">
    <a href="<?php echo e(route('home')); ?>" class="item customLink">
        <div class="col">
            <img class="white <?php echo e(Route::is('home') ? 'active' : ''); ?>" height="30px" width="30px" src="https://cdn-icons-png.flaticon.com/128/747/747846.png" alt="">
            <strong>Trang chủ</strong>
        </div>
    </a>
    <a href="<?php echo e(route('user.onepay.assets')); ?>" class="item customLink">
        <div class="col">
            <img class="white <?php echo e(Route::is('user.onepay.assets') ? 'active' : ''); ?>" height="30px" width="30px" src="https://cdn-icons-png.flaticon.com/128/1622/1622060.png" alt="">
            <strong>Tài sản</strong>
        </div>
    </a>
    <a href="<?php echo e(route('user.trading.index')); ?>" class="item customLink">
        <div class="col">
            <img class="white <?php echo e(Route::is('user.trading.*') ? 'active' : ''); ?>" height="30px" width="30px" src="https://img.icons8.com/fluency/48/stocks-growth--v1.png" alt="">
            <strong>Giao dịch</strong>
        </div>
    </a>

    <a href="<?php echo e(route('user.withdraw')); ?>" class="item customLink">
        <div class="col">
            <img class="white <?php echo e(Route::is('user.withdraw') ? 'active' : ''); ?>" height="30px" width="30px" src="https://cdn-icons-png.flaticon.com/128/5928/5928961.png" alt="">
            <strong>Rút tiền</strong>
        </div>
    </a>
    <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('user.login')); ?>" class="item customLink">
            <div class="col">
                <img class="white" height="30px" width="30px" src="https://cdn-icons-png.flaticon.com/128/1000/1000946.png" alt="">
                <strong>Đăng nhập</strong>
            </div>
        </a>
    <?php endif; ?>
    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('user.dashboard')); ?>" class="item customLink">
            <div class="col">
                <img class="white <?php echo e(Route::is('user.dashboard') ? 'active' : ''); ?>" height="30px" width="30px" src="https://cdn-icons-png.flaticon.com/128/12274/12274974.png" alt="">
                <strong>Của tôi</strong>
            </div>
        </a>
    <?php endif; ?>
</div>
<!-- * App Bottom Menu -->

<?php $__env->startPush('script'); ?>

    <script>
        $(document).on('click', '.customLink', function (e) {
            e.preventDefault();
            let hrefLink = $(this).attr('href');
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            setTimeout(() => {
                GoTo(hrefLink)
            }, 100);
        });

        // user dashboard view
        $(document).on('click', '.userDashboardBtn', function (e) {
            e.preventDefault();
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            $.ajax({
                type: "GET",
                url: "<?php echo e(route('user.ajax.dashboard')); ?>",
                success: function (res) {
                    $('#appCapsule').html(res);
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    customPush("<?php echo e(route('user.dashboard')); ?>") // url-change
                },
                error: function (err) {
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    let error = err.responseJSON;
                    console.log(error);
                    if (error.message === "Unauthenticated.") {
                        notifyMsg("You need to Login At first!", 'error');
                        setTimeout(() => {
                            GoTo("<?php echo e(route('user.login')); ?>")
                        }, 100);
                    }else {
                        notifyMsg('Something went wrong!', 'error');
                    }
                }
            });
        });

        // profile setting view
        $(document).on('click', '.profileSettingBtn', function (e) {
            e.preventDefault();
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            $.ajax({
                type: "GET",
                url: "<?php echo e(route('user.ajax.profile')); ?>",
                success: function (res) {
                    $('#appCapsule').html(res);
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    customPush("<?php echo e(route('user.profile')); ?>"); // url-change
                },
                error: function (err) {
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    let error = err.responseJSON;
                    console.log(error);
                    if (error.message === "Unauthenticated.") {
                        notifyMsg("You need to Login At first!", 'error');
                        setTimeout(() => {
                            GoTo("<?php echo e(route('user.login')); ?>")
                        }, 100);
                    }else {
                        notifyMsg('Something went wrong!', 'error');
                    }
                }
            });
        });

        // password change view
        $(document).on('click', '.passwordChangeBtn', function (e) {
            e.preventDefault();
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            $.ajax({
                type: "GET",
                url: "<?php echo e(route('user.ajax.change.password')); ?>",
                success: function (res) {
                    $('#appCapsule').html(res);
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    customPush("<?php echo e(route('user.change.password')); ?>"); // url-change
                },
                error: function (err) {
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    let error = err.responseJSON;
                    console.log(error);
                    if (error.message === "Unauthenticated.") {
                        notifyMsg("You need to Login At first!", 'error');
                        setTimeout(() => {
                            GoTo("<?php echo e(route('user.login')); ?>")
                        }, 100);
                    }else {
                        notifyMsg('Something went wrong!', 'error');
                    }
                }
            });
        });

        // reffer friend view
        $(document).on('click', '.refferFriendBtn', function (e) {
            e.preventDefault();
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            $.ajax({
                type: "GET",
                url: "<?php echo e(route('user.ajax.reffer.friend')); ?>",
                success: function (res) {
                    $('#appCapsule').html(res);
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    customPush("<?php echo e(route('user.reffer.friend')); ?>"); // url-change
                },
                error: function (err) {
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    let error = err.responseJSON;
                    console.log(error);
                    if (error.message === "Unauthenticated.") {
                        notifyMsg("You need to Login At first!", 'error');
                        setTimeout(() => {
                            GoTo("<?php echo e(route('user.login')); ?>")
                        }, 100);
                    }else {
                        notifyMsg('Something went wrong!', 'error');
                    }
                }
            });
        });

        // withdraw log view
        $(document).on('click', '.withdrawLogBtn', function (e) {
            e.preventDefault();
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            $.ajax({
                type: "GET",
                url: "<?php echo e(route('user.ajax.withdraw.all')); ?>",
                success: function (res) {
                    $('#appCapsule').html(res);
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    customPush("<?php echo e(route('user.withdraw.all')); ?>"); // url-change
                },
                error: function (err) {
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    let error = err.responseJSON;
                    console.log(error);
                    if (error.message === "Unauthenticated.") {
                        notifyMsg("You need to Login At first!", 'error');
                        setTimeout(() => {
                            GoTo("<?php echo e(route('user.login')); ?>")
                        }, 100);
                    }else {
                        notifyMsg('Something went wrong!', 'error');
                    }
                }
            });
        });

        // transaction log view
        $(document).on('click', '.transactionLogBtn', function (e) {
            e.preventDefault();
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            $.ajax({
                type: "GET",
                url: "<?php echo e(route('user.ajax.transaction.log')); ?>",
                success: function (res) {
                    $('#appCapsule').html(res);
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    customPush("<?php echo e(route('user.transaction.log')); ?>"); // url-change
                },
                error: function (err) {
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    let error = err.responseJSON;
                    console.log(error);
                    if (error.message === "Unauthenticated.") {
                        notifyMsg("You need to Login At first!", 'error');
                        setTimeout(() => {
                            GoTo("<?php echo e(route('user.login')); ?>")
                        }, 100);
                    }else {
                        notifyMsg('Something went wrong!', 'error');
                    }
                }
            });
        });

        // commision log view
        $(document).on('click', '.commisionLogBtn', function (e) {
            e.preventDefault();
            $('#preLoadCustom').removeClass('d-none'); // loader-on
            $.ajax({
                type: "GET",
                url: "<?php echo e(route('user.ajax.commision')); ?>",
                success: function (res) {
                    $('#appCapsule').html(res);
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    customPush("<?php echo e(route('user.commision')); ?>"); // url-change
                },
                error: function (err) {
                    $('#preLoadCustom').addClass('d-none'); // loader-off
                    let error = err.responseJSON;
                    console.log(error);
                    if (error.message === "Unauthenticated.") {
                        notifyMsg("You need to Login At first!", 'error');
                        setTimeout(() => {
                            GoTo("<?php echo e(route('user.login')); ?>")
                        }, 100);
                    }else {
                        notifyMsg('Something went wrong!', 'error');
                    }
                }
            });
        });
    </script>

<?php $__env->stopPush(); ?>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/includes/user/bottom_nav.blade.php ENDPATH**/ ?>