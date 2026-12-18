<?php $__env->startSection('title'); ?>
    Helpdesk Tickets
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Helpdesk Tickets</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Support Tickets</h5>
            </div>
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Subject</th>
                            <th>Department</th>
                            <th>Creator</th>
                            <th>Assignee</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>#<?php echo e($ticket->id); ?></td>
                            <td><?php echo e($ticket->subject); ?></td>
                            <td><?php echo e($ticket->department->name ?? 'N/A'); ?></td>
                            <td><?php echo e($ticket->creator->first_name ?? ''); ?> <?php echo e($ticket->creator->last_name ?? ''); ?></td>
                            <td><?php echo e($ticket->assignee->first_name ?? 'Unassigned'); ?> <?php echo e($ticket->assignee->last_name ?? ''); ?></td>
                            <td>
                                <span class="badge 
                                    <?php if($ticket->priority == 'High' || $ticket->priority == 'Urgent'): ?> bg-danger 
                                    <?php elseif($ticket->priority == 'Medium'): ?> bg-warning 
                                    <?php else: ?> bg-info <?php endif; ?>">
                                    <?php echo e($ticket->priority); ?>

                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    <?php if($ticket->status == 'Open'): ?> bg-primary 
                                    <?php elseif($ticket->status == 'Resolved' || $ticket->status == 'Closed'): ?> bg-success 
                                    <?php else: ?> bg-secondary <?php endif; ?>">
                                    <?php echo e($ticket->status); ?>

                                </span>
                            </td>
                            <td><?php echo e($ticket->created_at->diffForHumans()); ?></td>
                            <td>
                                <a href="<?php echo e(route('tickets.show', $ticket->id)); ?>" class="btn btn-sm btn-primary">View</a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center">No tickets found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\runtime\resources\views/tickets/index.blade.php ENDPATH**/ ?>