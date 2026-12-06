<div class="equipment-issue">
    <h2><?php echo e($equipmentIssue === null ? 'Add Equipment Issue' : 'View Equipment Issue'); ?></h2>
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

    <?php if($equipmentIssue !== null): ?>
        <p>Equipment: <?php echo e($equipmentIssue->Name); ?></p>
        <p>Room: <?php echo e($equipmentIssue->RoomId); ?></p>
        <form action="<?php echo e(route('equipmentIssue.update', $equipmentIssue->IssueId)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" name="equipmentId" value="<?php echo e($equipmentIssue->EquipmentId); ?>">
    <?php else: ?>
        <form action="<?php echo e(route('equipmentIssue.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div>
                <label for="equipmentId">Equipment</label>
                <select id="equipmentId" name="equipmentId" required>
                    <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($item->EquipmentId); ?>" <?php echo e((string) old('equipmentId') === (string) $item->EquipmentId ? 'selected' : ''); ?>>
                            <?php echo e($item->Name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
    <?php endif; ?>
        <div>
            <label for="issue">Issue</label>
            <textarea id="issue" name="issue" required><?php echo e(old('issue', $equipmentIssue->Issue ?? '')); ?></textarea>
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Open" <?php echo e(old('status', $equipmentIssue->Status ?? 'Open') === 'Open' ? 'selected' : ''); ?>>Open</option>
                <option value="Resolved" <?php echo e(old('status', $equipmentIssue->Status ?? '') === 'Resolved' ? 'selected' : ''); ?>>Resolved</option>
                <option value="In Progress" <?php echo e(old('status', $equipmentIssue->Status ?? '') === 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
            </select>
        </div>

        <button type="submit">Submit</button>
    </form>
</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/equipmentIssue.blade.php ENDPATH**/ ?>