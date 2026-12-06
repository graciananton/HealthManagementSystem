<div class="billing">
    <h2>Update Billing</h2>

    <?php if(session('error')): ?>
        <p role="alert"><?php echo e(session('error')); ?></p>
    <?php endif; ?>
    <?php if(session('message')): ?>
        <p role="status"><?php echo e(session('message')); ?></p>
    <?php endif; ?>

    <p>Billing ID: <?php echo e($billing->BillingId); ?></p>
    <p>Profile ID: <?php echo e($billing->ProfileId); ?></p>
    <p>Amount Due: <?php echo e($billing->AmountDue); ?></p>
    <p>Payment Method: <?php echo e($billing->PaymentMethod); ?></p>

    <form action="<?php echo e(route('billings.update', $billing->BillingId)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Pending" <?php echo e(old('status', $billing->Status) === 'Pending' ? 'selected' : ''); ?>>Pending</option>
                <option value="Paid" <?php echo e(old('status', $billing->Status) === 'Paid' ? 'selected' : ''); ?>>Paid</option>
                <option value="Warning" <?php echo e(old('status', $billing->Status) === 'Warning' ? 'selected' : ''); ?>>Warning</option>
            </select>
        </div>

        <div>
            <label for="date">Date</label>
            <input id="date" type="date" name="date" value="<?php echo e(old('date', $billing->Date)); ?>" required>
        </div>

        <button type="submit">Update</button>
    </form>
</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/billing.blade.php ENDPATH**/ ?>