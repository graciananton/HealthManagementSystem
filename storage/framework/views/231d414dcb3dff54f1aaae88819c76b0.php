<div class="loginPage">
    <div class="login">
        <div>Login</div>
        <div>
            <form method="POST" action="/healthManagementSystem/public/index.php/login">
                <?php echo csrf_field(); ?>
                <?php if((session('error') || session('message'))): ?>
                    <div>
                        <?php if(session('error')): ?>
                            <p role="alert"><?php echo e(session('error')); ?></p>
                        <?php endif; ?>

                        <?php if(session('message')): ?>
                            <p role="status"><?php echo e(session('message')); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div>
                    <label for="emailAddress">Email Address</label><br>
                    <input type="email" id="emailAddress" name="emailAddress" required>
                </div>
                <div>
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" required>
                </div>
                <div>
                    <input type="submit" name="submit" value="Submit">
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/login.blade.php ENDPATH**/ ?>