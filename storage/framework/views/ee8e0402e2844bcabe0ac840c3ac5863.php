<!DOCTYPE html>
<html>
    <head>
        <title>Health Management System</title>
        <link rel='stylesheet' href='/healthManagementSystem/resources/css/styles.css'>
        
    </head>
    <body>
        <div class='root'>
            <?php if($req !== 'login' && $req !== 'signup'): ?>
                <?php echo $__env->make("nav", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
            <?php echo $__env->make($req, array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
        </div>
        <br/><br/><br/><br/>
        <script src='/healthManagementSystem/resources/js/script.js'></script>
    </body>
</html><?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/app.blade.php ENDPATH**/ ?>