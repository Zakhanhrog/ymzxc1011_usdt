

<?php
    $sliding_banner = element('sliding_banner.element');
    $notice = content('notice.content');
    $yourLinks = content('links.content');
?>



<div id="sliderBody">
<div class="section wallet-card-section pt-1">
    <div id="sliderCarosel" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner rounded-20px shadow-sm">

            <?php $i=0; ?>
            <?php $__empty_1 = true; $__currentLoopData = $sliding_banner; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $actives = '';
                ?>

                <?php if($i == 0): ?>
                    <?php $actives = 'active';?>
                <?php endif; ?>
                <?php $i=$i+1; ?>

                <div class="carousel-item <?php echo e($actives); ?>">
                    <img class="d-block w-100" src="<?php echo e(asset('asset/theme3/images/sliding_banner/'. $item->data->image)); ?>" alt="banner">
                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php endif; ?>

        </div>
        
        </a>
    </div>
</div>
</div>

<div class="container">
    <!-- Scroling Notice -->
    <div class="container mb-3">
        <div class="card mt-2">
            <div class="card-body py-0">
                <div class="row align-items-center">
                    <div class="bg-scroll-light col-auto px-0" style="border-radius: 20px; margin-left: -8px;">
                       
                         <img src="<?php echo e(asset('asset/images/icons-3d/mike.png')); ?>" width="30px" height="30px" alt=""> 
                    </div>
                    <div class="col px-0 pt-1">
                        <marquee behavior="scroll" direction="left">
                            <?php echo e(@$notice->data->title); ?>

                        </marquee>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Icon Card -->
    <div class="row">
        <a href="<?php echo e(route('user.usdt.index')); ?>" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="<?php echo e(asset('asset/images/icons-3d/wallet3.png')); ?>"height: "25px; width: "25px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">Deposit</span>
        </a>
        <a href="<?php echo e(route('user.withdraw')); ?>" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="<?php echo e(asset('asset/images/icons-3d/mobile-payment.png')); ?>"height: 40px; width: 40px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">Withdraw</span>
        </a>
        <a href="<?php echo e(route('user.team', 1)); ?>" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="<?php echo e(asset('asset/images/icons-3d/review.png')); ?>"height: 40px; width: 40px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">Team</span>
        </a>
        <a href="<?php echo e(@$yourLinks->data->telegram); ?>" class="col-3 text-center">
            <div class="card rounded-circle text-center" style="height: 50px; width: 50px; margin:auto;">
                <div class="card-body p-0">
                    <img src="<?php echo e(asset('asset/images/icons-3d/phone-call.png')); ?>"height: 40px; width: 40px;"></ion-icon>
                </div>
            </div>
            <span class="small-font">live chat</span>
        </a>
    </div>
    <script type="text/javascript" src="https://files.coinmarketcap.com/static/widget/coinPriceBlock.js"></script>
    <div style="margin-bottom: -25px; margin-top: 6px;" id="coinmarketcap-widget-coin-price-block" coins="1,1027,1958,1839,2,3890,5994,52" currency="USD" theme="dark" transparent="true" show-symbol-logo="true"></div>

    
</div>




<!-- mt-2 gaph -->



<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/ajax/home.blade.php ENDPATH**/ ?>