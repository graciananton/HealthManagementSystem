<div class="subscriptions">
    <?php if(session('error') || session('message')): ?>
        <div>
            <?php if(session('error')): ?>
                <p role="alert"><?php echo e(session('error')); ?></p>
            <?php endif; ?>
            <?php if(session('message')): ?>
                <p role="status"><?php echo e(session('message')); ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <br/>
   
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Release Frequency</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($subscriptions) > 0): ?>
                <?php $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subscription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($subscription->Category); ?></td>
                        <td><?php echo e($subscription->ReleaseFrequency); ?></td>
                        <td>
                            <form method="POST" action="/healthManagementSystem/public/subscriptions">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="subscriptionId" value="<?php echo e($subscription->SubscriptionId); ?>">
                                <?php if($subscription->ProfileId === null): ?>
                                    <?php echo method_field('PUT'); ?>
                                    <button type="submit">Register</button>
                                <?php else: ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit">Unregister</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No subscriptions found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div><?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/subscriptions.blade.php ENDPATH**/ ?>