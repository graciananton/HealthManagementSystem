<div class='profileInfoUpdate'>
    <form method="POST" action="/healthManagementSystem/public/profile_info">
        <?php echo csrf_field(); ?>
        <?php if($errors->any() || session('error') || session('message')): ?>
            <div>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p role="alert"><?php echo e($error); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if(session('error')): ?>
                    <p role="alert"><?php echo e(session('error')); ?></p>
                <?php endif; ?>

                <?php if(session('message')): ?>
                    <p role="status"><?php echo e(session('message')); ?></p>
                <?php endif; ?>

            </div>
        <?php endif; ?>
        <div>
            <label for="firstName">First Name</label><br>
            <input type="text" id="firstName" name="firstName" value="<?php echo e(old('firstName', $profile->FirstName)); ?>" required>
        </div>
        <div>
            <label for="lastName">Last Name</label><br>
            <input type="text" id="lastName" name="lastName" value="<?php echo e(old('lastName', $profile->LastName)); ?>" required>
        </div>
        <div>
            <label for="dateOfBirth">Date of Birth</label><br>
            <input type="date" id="dateOfBirth" name="dateOfBirth" value="<?php echo e(old('dateOfBirth', $profile->DateOfBirth)); ?>" required>
        </div>
        <div>
            <label for="emailAddress">Email Address</label><br>
            <input type="email" id="emailAddress" name="emailAddress" value="<?php echo e(old('emailAddress', $profile->EmailAddress)); ?>" disabled>
        </div>
        <div>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" disabled>
        </div>
        <div>
            <?php ($selectedGender = old('gender', $profile->Gender)); ?>
            <span>Gender:</span><br>
            <label for="male">Male</label>
            <input type="radio" id="male" name="gender" value="M" <?php if($selectedGender === 'M'): echo 'checked'; endif; ?> required>
            <label for="female">Female</label>
            <input type="radio" id="female" name="gender" value="F" <?php if($selectedGender === 'F'): echo 'checked'; endif; ?> required>
        </div>
        <div>
            <label for="areaCode">Area Code</label><br>
            <input type="tel" id="areaCode" name="areaCode" value="<?php echo e(old('areaCode', $profile->AreaCode)); ?>" placeholder="123" pattern="[0-9]{3}" maxlength="3" required>
        </div>
        <div>
            <label for="localNumber">Local Number</label><br>
            <input type="tel" id="localNumber" name="localNumber" value="<?php echo e(old('localNumber', $profile->LocalNumber)); ?>" placeholder="456-7891" pattern="[0-9]{3}-[0-9]{4}" maxlength="8" required>
        </div>
        <div>
            <input type="submit" name="submit" value="Submit">
        </div>
    </form>
</div><?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/profileInfo.blade.php ENDPATH**/ ?>