<div class="classes">
    <h2>Upcoming Classes</h2>

    <?php if(session('message')): ?>
        <p role="status"><?php echo e(session('message')); ?></p>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <p role="alert"><?php echo e(session('error')); ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Type Of Session</th>
                <th>Trainer Name</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Room Capacity</th>
                <th>Update Class</th>
                <th>Delete Class</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($class->TypeOfSession); ?></td>
                    <td><?php echo e($class->FirstName . " " . $class->LastName); ?></td>
                    <td><?php echo e($class->StartTime); ?></td>
                    <td><?php echo e($class->EndTime); ?></td>
                    <td><?php echo e($class->Capacity); ?></td>
                    <td>
                        <form action="/healthManagementSystem/public/index.php/class/<?php echo e($class->ClassId ?? null); ?>" method="GET">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field("GET"); ?>
                            <button type="submit">Update Class</button>
                        </form>
                    </td>
                    <td>
                        <form action="<?php echo e(route('class.destroy', ['classId' => $class->ClassId])); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field("DELETE"); ?>
                            <button type="submit">Delete Class</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7">No upcoming classes.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/classes.blade.php ENDPATH**/ ?>