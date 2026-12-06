    <?php
    
    $classesById = [];

    foreach ($bookings as $row) {
        $classId = $row->ClassId;

        if (!isset($classesById[$classId])) {
            $classesById[$classId] = [
                'class' => $row,
                'members' => [],
            ];
        }

        if (isset($row->ProfileId)) {
            $classesById[$classId]['members'][] = $row;
        }
    }
    ?>
    
    <?php if (empty($classesById)): ?>
        <p>No classes available to register</p>
    <?php else: ?>
        <?php foreach ($classesById as $classById): ?>
            <?php
            $members = $classById['members'];
            $class = $classById['class'];
            ?>
            <section id="classId_<?php echo e($class->ClassId); ?>">
                <h2>Type Of Session: <?= htmlspecialchars((string) $class->TypeOfSession, ENT_QUOTES, 'UTF-8') ?></h2>
                <div>Time Interval: <?= htmlspecialchars((string) $class->StartTime, ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) $class->EndTime, ENT_QUOTES, 'UTF-8') ?></div>
                <?php
                $existsIn = false;
                if (count($members) > 0) {
                    ?>
                    <div>Member(s):
                    <?php
                    for($i = 0; $i<count($members); $i++)
                        $member = $members[$i];
                        
                        if($member->ProfileId == session()->get('profileId'))
                            $existsIn = true;
                        if($i == count($members) - 1){
                            ?>
                            <span> <?= htmlspecialchars((string) $member->FirstName, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars((string) $member->LastName, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php
                        }  
                        else{
                            ?>
                            <span><?= htmlspecialchars((string) $member->FirstName, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars((string) $member->LastName, ENT_QUOTES, 'UTF-8') ?>, </span>
                            <?php
                        }
                    ?>
                    </div>
                    <div>Filled: 
                        <?php
                        if($class->TypeOfSession == "Group"){
                            ?>
                            <span> <?= (string)count($members) ."/". $class->Capacity ?> </span>
                            <?php
                        }
                        else{
                            ?>
                            <span> <?= (string) count($members) . "/" . (string) 1 ?> </span>
                            <?php
                        }
                }
                else{
                    ?> <div>Member(s): None</div> <?php
                }
                ?>
                <?php if ((string) session('classId') === (string) $class->ClassId) { ?>
                    <?php if (session()->has('error')) { ?>
                        <p class="alert" role="alert" data-booking-message><?= htmlspecialchars((string) session('error'), ENT_QUOTES, 'UTF-8') ?></p>
                    <?php } ?>
                    <?php if (session()->has('message')) { ?>
                        <p role="status" data-booking-message><?= htmlspecialchars((string) session('message'), ENT_QUOTES, 'UTF-8') ?></p>
                    <?php } ?>
                <?php } ?>
                <?php

                if(count($members) < $class->Capacity && ($class->TypeOfSession == "Personal" ? (count($members) < 1 ? true: false): true)){
                    if($existsIn){
                        ?>
                        <form method="POST" action="/healthManagementSystem/public/booking#classId_<?php echo e($class->ClassId); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field("DELETE"); ?>
                            <input type="hidden" name="classId" value="<?= htmlspecialchars((string) $class->ClassId, ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" name="register" value="unregister">Cancel Booking</button>
                        </form>
                        <?php
                    }
                    else{
                        ?>
                        <form method="POST" action="/healthManagementSystem/public/booking#classId_<?php echo e($class->ClassId); ?>">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field("PUT"); ?>
                            <input type="hidden" name="classId" value="<?= htmlspecialchars((string) $class->ClassId, ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" name="register" value="register">Book</button>
                        </form>
                    <?php
                    }
                }
                ?>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
*/
<?php /**PATH C:\gracian\HealthFitnessManagement\resources\views/bookings.blade.php ENDPATH**/ ?>