<?php
    $role = session('role');
?>

<?php if($role): ?>
    <div class="nav">
        <?php if($role === 'member'): ?>
            <a href="/healthManagementSystem/public/index.php/profile">Profile</a>
            <a href="<?php echo e(route('bookings')); ?>">Bookings</a>
            <a href='/healthManagementSystem/public/index.php/subscriptions'>Subscriptions</a>
        <?php elseif($role === 'trainer'): ?>
            <a href="/healthManagementSystem/public/index.php/schedule">Schedule</a>
            <a href="/healthManagementSystem/public/index.php/lookup">Member Lookup</a>
        <?php elseif($role === 'administrator'): ?>
            <a href="/healthManagementSystem/public/index.php/classes">Classes</a>
            <a href="/healthManagementSystem/public/index.php/class">Register Class</a>
            <a href="/healthManagementSystem/public/index.php/trainer">Register Trainer</a>
            <a href="/healthManagementSystem/public/index.php/equipmentIssues">Equipment Issues</a>
            <a href="/healthManagementSystem/public/index.php/billings">Billings</a>
        <?php endif; ?>
        <a href='/healthManagementSystem/public/index.php/logout'>Logout </a>(<?php echo e($role); ?>)
    </div>
<?php endif; ?>
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/nav.blade.php ENDPATH**/ ?>