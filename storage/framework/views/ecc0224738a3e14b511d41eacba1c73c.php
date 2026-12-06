<div class="register-class">
    <h2>Register Trainer</h2>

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

    <form method="POST" action="<?php echo e(url('/trainer')); ?>">
        <?php echo csrf_field(); ?>
        <div>
            <label for="firstName">First Name</label>
            <input type="text" id="firstName" name="firstName" value="<?php echo e(old('firstName')); ?>" required>
        </div>
        <div>
            <label for="lastName">Last Name</label>
            <input type="text" id="lastName" name="lastName" value="<?php echo e(old('lastName')); ?>" required>
        </div>
        <div>
            <label for="dateOfBirth">Date of Birth</label>
            <input type="date" id="dateOfBirth" name="dateOfBirth" value="<?php echo e(old('dateOfBirth')); ?>" required>
        </div>
        <div>
            <label for="emailAddress">Email Address</label>
            <input type="email" id="emailAddress" name="emailAddress" value="<?php echo e(old('emailAddress')); ?>" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <span>Gender:</span>
            <label for="male">Male</label>
            <input type="radio" id="male" name="gender" value="M" <?php if(old('gender') === 'M'): echo 'checked'; endif; ?> required>
            <label for="female">Female</label>
            <input type="radio" id="female" name="gender" value="F" <?php if(old('gender') === 'F'): echo 'checked'; endif; ?> required>
        </div>
        <div>
            <label for="areaCode">Area Code</label>
            <input type="tel" id="areaCode" name="areaCode" value="<?php echo e(old('areaCode')); ?>" placeholder="123" pattern="[0-9]{3}" maxlength="3" required>
        </div>
        <div>
            <label for="localNumber">Local Number</label>
            <input type="tel" id="localNumber" name="localNumber" value="<?php echo e(old('localNumber')); ?>" placeholder="456-7891" pattern="[0-9]{3}-[0-9]{4}" maxlength="8" required>
        </div>
        <button type="submit">Register Trainer</button>
    </form>
</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/trainerRegistration.blade.php ENDPATH**/ ?>