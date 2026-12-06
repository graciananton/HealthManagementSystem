<?php
    $healthMetricsHasError = session('page') === 'healthMetrics' && ($errors->any() || session()->has('error'));
    $fitnessGoalsHasError = session('page') === 'fitnessGoals' && ($errors->any() || session()->has('error'));
?>
<div class='profile'>
    <div class='profile_info' id='profile_info'>
        <h2>Profile Information</h2>
        <table>
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email Address</th>
                    <th>Date of Birth</th>
                    <th>Gender</th>
                    <th>Area Code</th>
                    <th>Local Number</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo e($profile->FirstName); ?></td>
                    <td><?php echo e($profile->LastName); ?></td>
                    <td><?php echo e($profile->EmailAddress); ?></td>
                    <td><?php echo e($profile->DateOfBirth); ?></td>
                    <td><?php echo e($profile->Gender); ?></td>
                    <td><?php echo e($profile->AreaCode); ?></td>
                    <td><?php echo e($profile->LocalNumber); ?></td>
                    <td><?php echo e($profile->Role); ?></td>
                </tr>
            </tbody>
        </table>
        <a href='/healthManagementSystem/public/profile_info#profile_info'>Update Profile Info</a>
    </div>
    <div class='upcoming_bookings' id='upcoming_bookings'>
        <h2>Upcoming Bookings</h2>
        <?php if(count($upcomingBookings) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Type Of Session</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $upcomingBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $upcomingBooking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($upcomingBooking->TypeOfSession); ?></td>
                            <td><?php echo e($upcomingBooking->StartTime); ?></td>
                            <td><?php echo e($upcomingBooking->EndTime); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php else: ?>
            <div>No upcoming bookings</div>
        <?php endif; ?>
    </div>
    <div class='health_metrics' id='health_metrics'>
        <h2>Health Metrics</h2>
                <div>- Each entry must be a multiple of 0.1</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Weight</th>
                    <th>Height</th>
                    <th>Heart Rate</th>
                    <th>Fat Percentage</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $healthMetrics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($metric->Date); ?></td>
                        <td><?php echo e($metric->Weight); ?></td>
                        <td><?php echo e($metric->Height); ?></td>
                        <td><?php echo e($metric->HeartRate); ?></td>
                        <td><?php echo e($metric->FatPercentage); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5">No health metrics recorded.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class='profileHealthMetricsUpdate' >
            <?php if($healthMetricsHasError || (session('page') === 'healthMetrics' && session('message'))): ?>
                <div>
                    <?php if($errors->any()): ?>
                        <div role="alert">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <p><?php echo e($error); ?></p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <p role="alert"><?php echo e(session('error')); ?></p>
                    <?php endif; ?>

                    <?php if(session('message')): ?>
                        <p role="message"><?php echo e(session('message')); ?></p>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <form method='POST' style='display:flex; gap:20px;' action='/healthManagementSystem/public/profile_health_metrics#health_metrics'>
                <?php echo csrf_field(); ?>
                <div>
                    <label for="metricWeight">Weight</label>
                    <input type="number" id="metricWeight" name="weight" step="0.1" <?php if($healthMetricsHasError): ?> value="<?php echo e(old('weight')); ?>" <?php endif; ?> required>
                </div>
                <div>
                    <label for="metricHeight">Height</label>
                    <input type="number" id="metricHeight" name="height" step="0.1" <?php if($healthMetricsHasError): ?> value="<?php echo e(old('height')); ?>" <?php endif; ?> required>
                </div>
                <div>
                    <label for="metricHeartRate">Heart Rate</label>
                    <input type="number" id="metricHeartRate" name="heartRate" step="1" min="1" <?php if($healthMetricsHasError): ?> value="<?php echo e(old('heartRate')); ?>" <?php endif; ?> required>
                </div>
                <div>
                    <label for="metricFatPercentage">Fat Percentage</label>
                    <input type="number" id="metricFatPercentage" name="fatPercentage" step="0.1" <?php if($healthMetricsHasError): ?> value="<?php echo e(old('fatPercentage')); ?>" <?php endif; ?> required>
                </div>
                <div>
                    <input type="submit" value="Add Health Metric">
                </div>
            </form>
        </div>
    </div>
    <div class='fitness_goals' id='fitness_goals'>
        <h2>Fitness Goals</h2>
                        <div>- Each entry must be a multiple of 0.1</div>

        <table>
            <thead>
                <tr>
                    <th>Date Set</th>
                    <th>Goal Date</th>
                    <th>Weight</th>
                    <th>Fat Percentage</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $fitnessGoals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $goal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($goal->DateSet); ?></td>
                        <td><?php echo e($goal->DateGoal); ?></td>
                        <td><?php echo e($goal->Weight); ?></td>
                        <td><?php echo e($goal->FatPercentage); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4">No fitness goals recorded.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <div class='profileFitnessGoalsUpdate' >
           
            <?php if($fitnessGoalsHasError || (session('page') === 'fitnessGoals' && session('message'))): ?>
                <div>
                    <?php if($errors->any()): ?>
                        <div class="alert">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <p><?php echo e($error); ?></p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <p class="alert"><?php echo e(session('error')); ?></p>
                    <?php endif; ?>

                    <?php if(session('message')): ?>
                        <p class="message"><?php echo e(session('message')); ?></p>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <form method='POST' style='display:flex; gap:20px;' action='/healthManagementSystem/public/profile_fitness_goals#fitness_goals'>
                <?php echo csrf_field(); ?>
                <div>
                    <label for="goalDateSet">Date Set</label>
                    <input type="hidden" name="dateSet" value="<?php echo e(now()->setTimezone('America/Toronto')->toDateString()); ?>">
                    <input type="date" id="goalDateSet" value="<?php echo e(now()->setTimezone('America/Toronto')->toDateString()); ?>" disabled required>
                </div>
                <div>
                    <label for="goalDateGoal">Goal Date</label>
                    <input type="date" id="goalDateGoal" name="dateGoal" <?php if($fitnessGoalsHasError): ?> value="<?php echo e(old('dateGoal')); ?>" <?php endif; ?> required>
                </div>
                <div>
                    <label for="goalWeight">Weight</label>
                    <input type="number" id="goalWeight" name="weight" step="0.1" <?php if($fitnessGoalsHasError): ?> value="<?php echo e(old('weight')); ?>" <?php endif; ?> required>
                </div>
                <div>
                    <label for="goalFatPercentage">Fat Percentage</label>
                    <input type="number" id="goalFatPercentage" name="fatPercentage" step="0.1" <?php if($fitnessGoalsHasError): ?> value="<?php echo e(old('fatPercentage')); ?>" <?php endif; ?> required>
                </div>
                <div>
                    <input type="submit" value="Add Fitness Goal">
                </div>
            </form>
        </div>
    </div>
</div><?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/profile.blade.php ENDPATH**/ ?>