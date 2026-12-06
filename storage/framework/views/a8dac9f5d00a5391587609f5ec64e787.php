<table>
    <thead>
        <tr>
            <th>Type Of Session</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Room Capacity</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($schedule) < 1): ?>
            <div>No Classes Available for you to train</div>
        <?php endif; ?>
        <?php $__currentLoopData = $schedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($class->TypeOfSession); ?></td>
                <td><?php echo e($class->StartTime); ?></td>
                <td><?php echo e($class->EndTime); ?></td>
                <td><?php echo e($class->Capacity); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table><?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/schedule.blade.php ENDPATH**/ ?>