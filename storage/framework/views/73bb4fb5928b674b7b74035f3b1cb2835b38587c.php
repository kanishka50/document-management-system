<?php
    $profile = asset('upload/profile');
?>
<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Client Details')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(route('client')); ?>"><?php echo e(__('Client')); ?></a></li>
    <li class="breadcrumb-item" aria-current="page"> <?php echo e(__('Show')); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('script-page'); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content">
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
                                                        <h5 class="m-0"><?php echo e(__('Address')); ?></h5>
                                                    </div>
                                                    <div class="flex-shrink-0">
                                                        <small><?php echo e($user->address); ?></small>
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
                                        <h5><?php echo e(__('Assign Documrnt')); ?></h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="dt-responsive table-responsive">
                        <table class="table table-hover advance-datatable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('Name')); ?></th>
                                    <th><?php echo e(__('Assigned To')); ?></th>
                                    <th><?php echo e(__('Category')); ?></th>
                                    <th><?php echo e(__('Sub Category')); ?></th>
                                    <th><?php echo e(__('Tags')); ?></th>
                                    <th><?php echo e(__('Stage')); ?></th>
                                    <th><?php echo e(__('Created By')); ?></th>
                                    <th><?php echo e(__('Created At')); ?></th>
                                    <?php if(Gate::check('show document')): ?>
                                        <th class="text-right"><?php echo e(__('Action')); ?></th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr role="row">
                                        <td><?php echo e($document->name); ?></td>
                                        <td><?php echo e(optional($document->AssignTo)->name); ?></td>
                                        <td><?php echo e(!empty($document->category) ? $document->category->title : '-'); ?></td>
                                        <td><?php echo e(!empty($document->subCategory) ? $document->subCategory->title : '-'); ?></td>
                                        <td>
                                            <?php $__currentLoopData = $document->tags(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php echo e($tag->title); ?> <br>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($document->StageData)): ?>
                                                <span class="d-inline badge text-bg-success" style="background-color: <?php echo e(optional($document->StageData)->color); ?> !important"><?php echo e(optional($document->StageData)->title); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e(!empty($document->createdBy) ? $document->createdBy->name : ''); ?></td>
                                        <td><?php echo e(dateFormat($document->created_at)); ?></td>
                                        <?php if( Gate::check('show document')): ?>
                                            <td class="text-right">
                                                <div class="cart-action">
                                                    <?php echo Form::open(['method' => 'DELETE', 'route' => ['document.destroy', encrypt($document->id)]]); ?>

                                                    <?php if(Gate::check('show document')): ?>
                                                        <a class="avtar avtar-xs btn-link-warning text-warning"
                                                            data-bs-toggle="tooltip"
                                                            data-bs-original-title="<?php echo e(__('Show Details')); ?>"
                                                            href="<?php echo e(route('document.show', \Illuminate\Support\Facades\Crypt::encrypt($document->id))); ?>">
                                                            <i data-feather="eye"></i></a>
                                                    <?php endif; ?>
                                                    <?php echo Form::close(); ?>

                                                </div>
                                            </td>
                                        <?php endif; ?>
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
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Kanishka\Desktop\New folder\main_file\resources\views/client/show.blade.php ENDPATH**/ ?>