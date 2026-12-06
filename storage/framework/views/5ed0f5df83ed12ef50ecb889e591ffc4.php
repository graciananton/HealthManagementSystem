<div>
    <form action="/healthManagementSystem/public/lookup/" method='GET'>
        <?php echo csrf_field(); ?>
        <label for='name'>Name</label>
        <input type='text' id='name' name='name' value="<?php echo e(old('name')); ?>">
        <button type='submit' id='submit'>Submit</button>
    </form>
</div>
<script>
    document.getElementById('submit').addEventListener("click", (event) => {
        event.preventDefault()
        console.log("submitted the form");
        let name = document.getElementById("name");
        console.log(name.value);
        console.log(`http://localhost/healthManagementSystem/public/lookup/${(name.value).trim()}`);

        window.location.href= `http://localhost/healthManagementSystem/public/lookup/${(name.value).trim()}`
    });
</script>
<table>
    <thead>
        <?php if(count($members) > 0): ?>
            <tr>
                <th>Profile ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Weight</th>
                <th>Height</th>
                <th>Heart Rate</th>
                <th>Fat Percentage</th>
                <th>Health Metric Date</th>
                <th>Fitness Goal Fat Percentage</th>
                <th>Fitness Goal Weight</th>
                <th>Fitness Goal Date</th>
            </tr>
        <?php endif; ?>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($member->ProfileId); ?></td>
                <td><?php echo e($member->FirstName); ?></td>
                <td><?php echo e($member->LastName); ?></td>
                <td><?php echo e($member->Weight); ?></td>
                <td><?php echo e($member->Height); ?></td>
                <td><?php echo e($member->HeartRate); ?></td>
                <td><?php echo e($member->FatPercentage); ?></td>
                <td><?php echo e($member->HealthMetricDate); ?></td>
                <td><?php echo e($member->FitnessFatPercentage); ?></td>
                <td><?php echo e($member->FitnessWeight); ?></td>
                <td><?php echo e($member->FitnessGoalsDate); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="11">No members found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table><?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/lookup.blade.php ENDPATH**/ ?>