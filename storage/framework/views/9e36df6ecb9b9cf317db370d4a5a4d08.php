<div class="billings">
    <h2>Billings</h2>

    <?php if(session('error')): ?>
        <p role="alert"><?php echo e(session('error')); ?></p>
    <?php endif; ?>
    <?php if(session('message')): ?>
        <p role="status"><?php echo e(session('message')); ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Billing ID</th>
                <th>Profile ID</th>
                <th>Amount Due</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $billings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $billing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($billing->BillingId); ?></td>
                    <td><?php echo e($billing->FirstName); ?> <?php echo e($billing->LastName); ?></td>
                    <td><?php echo e($billing->AmountDue); ?></td>
                    <td><?php echo e($billing->PaymentMethod); ?></td>
                    <td><?php echo e($billing->Status); ?></td>
                    <td><?php echo e($billing->Date); ?></td>
                    <td>
                        <form action="<?php echo e(route('billings.show', $billing->BillingId)); ?>" method="GET">
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7">No billings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        
    </table>

    <form action="<?php echo e(route('billing.generation')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit">Generate Billing</button>
    </form>

</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/billings.blade.php ENDPATH**/ ?>