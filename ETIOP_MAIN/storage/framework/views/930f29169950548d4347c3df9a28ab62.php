
<?php $__env->startSection('title'); ?> Enquiries <?php $__env->stopSection(); ?>
<?php $__env->startSection('css'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startComponent('components.breadcrumb'); ?>
<?php $__env->slot('li_1'); ?> Enquiries <?php $__env->endSlot(); ?>
<?php $__env->slot('title'); ?> Enquiry Data <?php $__env->endSlot(); ?>
<?php echo $__env->renderComponent(); ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Enquiries</h5>
            </div>
            <div class="card-body">
                 <?php if((isset($permissions)) && (($permissions['support_view'] == 2) || 
                               ($permissions['support_delete'] == 2))): ?>
                <table id="fixed-headerr" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>SR No.</th>
                             <?php if((isset($permissions)) && (
                               ($permissions['support_delete'] == 2))): ?>
                            <th>Action</th>
                            <?php endif; ?>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Created At</th>
                            
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php $__currentLoopData = $enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $enquiry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($key + 1); ?></td>
                             <?php if((isset($permissions)) && (
                               ($permissions['support_delete'] == 2))): ?>
                            <td>
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button type="button" class="dropdown-item sa-warning" data-id="<?php echo e($enquiry->id); ?>" data-bs-toggle="tooltip" title="Delete">
                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <?php endif; ?>
                            <td><?php echo e($enquiry->name); ?></td>
                            <td><?php echo e($enquiry->phone_no); ?></td>
                            <td><?php echo e($enquiry->email); ?></td>
                            <td><?php echo e($enquiry->message); ?></td>
                            <td><?php echo e($enquiry->created_at->format('d/m/Y H:i')); ?></td>
                            
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Hidden delete form -->
<?php $__currentLoopData = $enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enquiry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<form id="delete-form-<?php echo e($enquiry->id); ?>" action="<?php echo e(route('enquiry.destroy', $enquiry->id)); ?>" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<link href="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" type="text/css" />
<script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#fixed-headerr').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        order: [[0, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search payments..."
        },
        
    });

    // SweetAlert success message
    <?php if(session('success')): ?>
    Swal.fire({
        title: 'Success!',
        text: '<?php echo e(session('success')); ?>',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    <?php endif; ?>
});
</script>
<script>
$(document).ready(function() {
    // ✅ Initialize DataTable with search, pagination, responsive & buttons
  

    // ✅ Initialize tooltips
    var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    var tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    // ✅ SweetAlert success message
    <?php if(session('success')): ?>
    Swal.fire({
        title: 'Success!',
        text: '<?php echo e(session('success')); ?>',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    <?php endif; ?>

    // ✅ SweetAlert delete confirmation
    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function() {
            const enquiryId = this.getAttribute('data-id');
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + enquiryId).submit();
                }
            });
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ETIOP_MAIN\resources\views/backend/Enquiry/enquiry.blade.php ENDPATH**/ ?>