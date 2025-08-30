<div class="dashboard-body-part">
    <div class="row g-sm-4 g-3 justify-content-between">
        <div class="col-xl-4 col-lg-6">
            <div class="user-account-number h-100">
                <div class="card-dot mb-sm-4 mb-2">
                    <span class="dot-1"></span>
                    <span class="dot-2"></span>
                </div>
                <p class="caption mb-2"><?php echo e(__('Số dư tài khoản')); ?></p>
                <h3 class="acc-number"><?php echo e(number_format(auth()->user()->balance, 2) . ' ' . @$general->site_currency); ?>

                </h3>
                <i class="bi bi-wallet2"></i>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6">
            <div class="row g-sm-4 g-3">
                <div class="col-lg-12 col-6">
                    <div class="d-box-three gr-bg-blue">
                        <div class="icon">
                            <i class="bi bi-arrow-up-right-circle-fill text-white"></i>
                        </div>
                        <div class="content">
                            <p class="text-small mb-0 text-white"><?php echo e(__('Tổng Bán')); ?></p>
                            <h5 class="title text-white"><?php echo e(number_format($total_sold, 2) . ' ' . @$general->site_currency); ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-6">
                    <div class="d-box-three gr-bg-3">
                        <div class="icon">
                            <i class="bi bi-arrow-down-left-circle-fill text-white"></i>
                        </div>
                        <div class="content">
                            <p class="text-small mb-0 text-white"><?php echo e(__('Tổng Rút')); ?></p>
                            <h5 class="title text-white"><?php echo e(number_format($total_withdrawn, 2) . ' ' . @$general->site_currency); ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="row g-sm-4 g-3">
                <div class="col-xl-12">
                     <div class="d-box-three gr-bg-red h-100">
                        <div class="icon">
                           <i class="bi bi-people-fill text-white"></i>
                        </div>
                        <div class="content">
                            <p class="text-small mb-0 text-white"><?php echo e(__('Mời bạn bè')); ?></p>
                             <a href="<?php echo e(route('user.reffer.friend')); ?>" class="btn btn-light btn-sm mt-2"><?php echo e(__('Lấy liên kết')); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <label><?php echo e(__('Liên kết giới thiệu của bạn')); ?></label>
        <div class="input-group mb-3">
            <input type="text" id="refer-link" class="form-control copy-text"
                value="<?php echo e(route('user.register', @Auth::user()->username)); ?>" placeholder="referallink.com/refer"
                aria-label="Recipient's username" aria-describedby="basic-addon2" readonly>
            <button type="button" class="input-group-text copy cmn-btn" id="basic-addon2"><?php echo e(__('Sao chép')); ?></button>
        </div>
    </div>

</div>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/user/dashboard.blade.php ENDPATH**/ ?>