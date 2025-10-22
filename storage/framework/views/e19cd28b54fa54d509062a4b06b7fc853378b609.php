<?php
    $profile = asset('upload/profile');
?>
<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Customer Details')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(route('users.index')); ?>"><?php echo e(__('Customer')); ?></a></li>
    <li class="breadcrumb-item" aria-current="page"> <?php echo e(__('Show')); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
    <script>
        $(document).on('change', '.plan_change', function() {
            $('.plan_change_info').hide();
            var plan_id = $('.plan_change:checked').attr('id');
            $('.plan_change_info.' + plan_id).show();
            console.log($('.plan_change_info.' + plan_id));

        });
    </script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0">
                    <ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1"
                                role="tab" aria-selected="true">
                                <i class="material-icons-two-tone">request_quote</i>
                                <?php echo e(__('Transactions History')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
                                aria-selected="true">
                                <i class="material-icons-two-tone me-2">description</i>
                                <?php echo e(__('Packages')); ?>

                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                            <div class="row">
                                <div class="col-lg-4 col-xxl-3">
                                    <div class="card border">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <img class="img-radius img-fluid wid-40"
                                                        src="<?php echo e(!empty($user->profile) ? $profile . '/' . $user->profile : $profile . '/avatar.png'); ?>"
                                                        alt="User image" />
                                                </div>
                                                <div class="flex-grow-1 mx-3">
                                                    <h5 class="mb-1"><?php echo e($user->name); ?></h5>
                                                    <h6 class="text-muted mb-0"><?php echo e($user->email); ?></h6>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="badge bg-primary rounded-pill text-base">
                                                        <?php echo e($user->type); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body px-2 pb-0">
                                            <div class="list-group list-group-flush">
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">email</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0"><?php echo e(__('Email')); ?></h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small><?php echo e($user->email); ?></small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">phonelink_ring</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0"><?php echo e(__('Phone')); ?></h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small><?php echo e($user->phone_number); ?></small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">pin_drop</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0"><?php echo e(__('Package')); ?></h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>Care House User</small>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-xxl-9">
                                    <div class="card border">
                                        <div class="card-header">
                                            <h5><?php echo e(__('Transactions History')); ?></h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="dt-responsive table-responsive">
                                                <table class="table table-hover advance-datatable">
                                                    <thead>
                                                        <tr>
                                                            <th><?php echo e(__('User')); ?></th>
                                                            <th><?php echo e(__('Date')); ?></th>
                                                            <th><?php echo e(__('Subscription')); ?></th>
                                                            <th><?php echo e(__('Amount')); ?></th>
                                                            <th><?php echo e(__('Payment Type')); ?></th>
                                                            <th><?php echo e(__('Payment Status')); ?></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <tr>
                                                                <td><?php echo e(!empty($transaction->users) ? $transaction->users->name : ''); ?>

                                                                </td>
                                                                <td><?php echo e(dateFormat($transaction->created_at)); ?></td>
                                                                <td><?php echo e(!empty($transaction->subscriptions) ? $transaction->subscriptions->title : '-'); ?>

                                                                </td>
                                                                <td><?php echo e($settings['CURRENCY_SYMBOL'] . $transaction->amount); ?>

                                                                </td>
                                                                <td><?php echo e($transaction->payment_type); ?></td>
                                                                <td>
                                                                    <?php if($transaction->payment_status == 'Pending'): ?>
                                                                        <span
                                                                            class="d-inline badge text-bg-warning"><?php echo e($transaction->payment_status); ?></span>
                                                                    <?php elseif($transaction->payment_status == 'Success' || $transaction->payment_status == 'succeeded'): ?>
                                                                        <span
                                                                            class="d-inline badge text-bg-success"><?php echo e($transaction->payment_status); ?></span>
                                                                    <?php else: ?>
                                                                        <span
                                                                            class="d-inline badge text-bg-danger"><?php echo e($transaction->payment_status); ?></span>
                                                                    <?php endif; ?>


                                                                </td>
                                                            </tr>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
                            <div class="row">
                                <div class="col-lg-4 col-xxl-3">
                                    <div class="card border">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <img class="img-radius img-fluid wid-40"
                                                        src="<?php echo e(!empty($user->profile) ? $profile . '/' . $user->profile : $profile . '/avatar.png'); ?>"
                                                        alt="User image" />
                                                </div>
                                                <div class="flex-grow-1 mx-3">
                                                    <h5 class="mb-1"><?php echo e($user->name); ?></h5>
                                                    <h6 class="text-muted mb-0"><?php echo e($user->email); ?></h6>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <div class="badge bg-primary rounded-pill text-base">
                                                        <?php echo e($user->type); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body px-2 pb-0">
                                            <div class="list-group list-group-flush">
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">email</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0"><?php echo e(__('Email')); ?></h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small><?php echo e($user->email); ?></small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">phonelink_ring</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0"><?php echo e(__('Phone')); ?></h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small><?php echo e($user->phone_number); ?></small>
                                                        </div>
                                                    </div>
                                                </a>
                                                <a href="#" class="list-group-item list-group-item-action">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <i class="material-icons-two-tone f-20">pin_drop</i>
                                                        </div>
                                                        <div class="flex-grow-1 mx-3">
                                                            <h5 class="m-0"><?php echo e(__('Package')); ?></h5>
                                                        </div>
                                                        <div class="flex-shrink-0">
                                                            <small>Care House User</small>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-xxl-9">
                                    <div class="card border">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="mb-3"><?php echo e(__('Care House System')); ?></h5>
                                                    <p class="text-muted"><?php echo e(__('This user has access to all care house features including document management, reminders, and collaboration tools.')); ?></p>
                                                    <ul class="list-unstyled">
                                                        <li><i class="ti ti-check text-success me-2"></i><?php echo e(__('Unlimited Document Storage')); ?></li>
                                                        <li><i class="ti ti-check text-success me-2"></i><?php echo e(__('Document History Enabled')); ?></li>
                                                        <li><i class="ti ti-check text-success me-2"></i><?php echo e(__('Activity Logging Enabled')); ?></li>
                                                        <li><i class="ti ti-check text-success me-2"></i><?php echo e(__('Full Collaboration Features')); ?></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Kanishka\Desktop\New folder\main_file\resources\views/user/show.blade.php ENDPATH**/ ?>