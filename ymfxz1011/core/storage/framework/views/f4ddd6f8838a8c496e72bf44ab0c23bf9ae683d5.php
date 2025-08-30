<div class="container">
    <div class="card mt-2 mb-2">
        <div class="card-body">
            <h4 class="mb-0 text-center"><?php echo e(@$pageTitle); ?></h4>
            <div class="input-group">
                <input type="text" name="key" value="<?php echo e(route('user.register', [Auth::user()->username])); ?>" class="form-control form-control-sm" id="referralURL" readonly>
                <a href="javascript:void(0)" class="input-group-text btn btn-gr-red cursor-pointer copy_ref px-3 after-append" id="copyBoard">
                    <i class="fa fa-copy"></i>
                </a>
            </div>
        </div>
    </div>
    <?php
        $reference = auth()->user()->refferals;
    ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><?php echo e(__('Reference Tree')); ?></h5>
                </div>
                <div class="card-body">
                    <?php if($reference->count() > 0): ?>
                    <ul class="sp-referral">
                        <li class="single-child root-child">
                            <p>
                                <img src="<?php echo e(auth()->user()->image ? getFile('user', auth()->user()->image) : 'https://cdn-icons-png.flaticon.com/128/4140/4140048.png'); ?>">
                                <span class="mb-0"><?php echo e(auth()->user()->username .' - '. checkActiveOrNot(auth()->user())); ?></span>
                            </p>
                            <ul class="sub-child-list step-2">
                                <?php $__currentLoopData = $reference; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="single-child">
                                        <p>
                                            <img src="<?php echo e($user->image ? getFile('user', $user->image) : 'https://cdn-icons-png.flaticon.com/128/4140/4140048.png'); ?>">
                                            <span class="mb-0"><?php echo e($user->username.' - '. checkActiveOrNot($user)); ?></span>
                                        </p>

                                        <ul class="sub-child-list step-3">
                                            <?php $__currentLoopData = $user->refferals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ref): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="single-child">
                                                    <p>
                                                        <img src="<?php echo e($ref->image ? getFile('user', $ref->image) : 'https://cdn-icons-png.flaticon.com/128/4140/4140048.png'); ?>">
                                                        <span class="mb-0"><?php echo e($ref->username.' - '. checkActiveOrNot($ref)); ?></span>
                                                    </p>
                                                    <ul class="sub-child-list step-4">
                                                        <?php $__currentLoopData = $ref->refferals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ref2): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li class="single-child">
                                                                <p>
                                                                    <img src="<?php echo e($ref2->image ? getFile('user', $ref2->image) : 'https://cdn-icons-png.flaticon.com/128/4140/4140048.png'); ?>">
                                                                    <span class="mb-0"><?php echo e($ref2->username.' - '. checkActiveOrNot($ref2)); ?></span>
                                                                </p>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                </li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </ul>
                        </li>
                    </ul>
                    <?php else: ?>
                        <div class="col-md-12 text-center mt-5">
                            <i class="far fa-sad-tear display-1"></i>
                            <p class="mt-2">
                                <?php echo e(__('No Reference User Found')); ?>

                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>
<script>
    $('.copy_ref').on('click', function() {
        var copyText = document.getElementById("referralURL");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
        notifyMsg("Copied: " + copyText.value,'success')
    });
</script>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/ymfxz1011/ymfxz1011/core/resources/views/theme3/user/ajax/reffer.blade.php ENDPATH**/ ?>