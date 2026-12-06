<div class="register-class">
    <h2>Create a Class</h2>

    <?php
        $class = $class[0] ?? null;
        $trainerId = old('trainerId', $class->TrainerId ?? '');
        $roomId = old('roomId', $class->RoomId ?? '');
        $typeOfSession = old('typeOfSession', $class->TypeOfSession ?? '');
        $startTime = old('startTime', $class ? str_replace(' ', 'T', substr($class->StartTime, 0, 16)) : '');
        $endTime = old('endTime', $class ? str_replace(' ', 'T', substr($class->EndTime, 0, 16)) : '');
    ?>

    <?php if(session('message')): ?>
        <p role="status"><?php echo e(session('message')); ?></p>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <p role="alert"><?php echo e(session('error')); ?></p>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div role="alert">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <?php if(is_object($class) && property_exists($class, 'ClassId')): ?>
        <form action="/healthManagementSystem/public/class/<?php echo e($class->ClassId); ?>" method="POST">
    <?php else: ?>
        <form action="/healthManagementSystem/public/class" method="POST">
            
    <?php endif; ?>
        <?php echo csrf_field(); ?>
        <?php echo method_field("PUT"); ?>
        <div>
            <label for="trainerId">Trainer</label>
            <select id="trainerId" name="trainerId" required>
                <option value="">Select a trainer</option>
                <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($trainer->ProfileId); ?>" <?php if((string) $trainerId === (string) $trainer->ProfileId): ?> selected <?php endif; ?>>
                        <?php echo e($trainer->FirstName); ?> <?php echo e($trainer->LastName); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label for="roomId">Room</label>
            <select id="roomId" name="roomId" required>
                <option value="">Select a room</option>
                <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($room->RoomId); ?>" <?php if((string) $roomId === (string) $room->RoomId): ?> selected <?php endif; ?>>
                        Room <?php echo e($room->RoomId); ?> (Capacity: <?php echo e($room->Capacity); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label for="typeOfSession">Session Type</label>
            <select id="typeOfSession" name="typeOfSession" required>
                <option value="">Select a session type</option>
                <option value="Personal" <?php if($typeOfSession === 'Personal'): ?> selected <?php endif; ?>>Personal</option>
                <option value="Group" <?php if($typeOfSession === 'Group'): ?> selected <?php endif; ?>>Group</option>
            </select>
        </div>

        <div>
            <label for="startTime">Start Time</label>
            <input type="datetime-local" id="startTime" name="startTime" value="<?php echo e($startTime); ?>" required>
        </div>

        <div>
            <label for="endTime">End Time</label>
            <input type="datetime-local" id="endTime" name="endTime" value="<?php echo e($endTime); ?>" required>
        </div>

        <button type="submit">Create Class</button>
    </form>
</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/class.blade.php ENDPATH**/ ?>