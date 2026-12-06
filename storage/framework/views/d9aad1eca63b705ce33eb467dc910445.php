<div class="equipments">
    <h2>Equipment Issues</h2>
    <?php if(session('message')): ?>
        <p role="status"><?php echo e(session('message')); ?></p>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <p role="alert"><?php echo e(session('error')); ?></p>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p role="alert"><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
    <p><a href="<?php echo e(route('equipmentIssue.create')); ?>">Add Equipment Issue</a></p>
    <table>
        <thead>
            <tr>
                <th>Equipment ID</th>
                <th>Name</th>
                <th>Explanation</th>
                <th>Room ID</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $equipmentIssues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $equipmentIssue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($equipmentIssue->Name); ?></td>
                    <td><?php echo e($equipmentIssue->Category); ?></td>
                    <td><?php echo e($equipmentIssue->Issue); ?></td>
                    <td><?php echo e($equipmentIssue->RoomId); ?></td>
                    <td><?php echo e($equipmentIssue->Status); ?></td>
                    <td>
                        <form action="<?php echo e(route('equipmentIssue', $equipmentIssue->IssueId)); ?>" method="GET">
                            <button type="submit">Update Issue</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6">No equipment issues found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/equipments.blade.php ENDPATH**/ ?>