<div class="register-class">
    <h2>Create a Class</h2>

    <?php if (session('message')): ?>
        <p role="status"><?= htmlspecialchars((string) session('message'), ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (session('error')): ?>
        <p role="alert"><?= htmlspecialchars((string) session('error'), ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($errors->any()): ?>
        <div role="alert">
            <?php foreach ($errors->all() as $error): ?>
                <p><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/class" method="POST">
        <?= csrf_field() ?>
        <?= method_field('PUT') ?>
        <div>
            <label for="trainerId">Trainer</label>
            <select id="trainerId" name="trainerId" required>
                <option value="">Select a trainer</option>
                <?php foreach ($trainers as $trainer): ?>
                    <option value="<?= htmlspecialchars((string) $trainer->ProfileId, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($trainer->FirstName . ' ' . $trainer->LastName, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="roomId">Room</label>
            <select id="roomId" name="roomId" required>
                <option value="">Select a room</option>
                <?php foreach ($rooms as $room): ?>
                    <option value="<?= htmlspecialchars((string) $room->RoomId, ENT_QUOTES, 'UTF-8') ?>">
                        Room <?= htmlspecialchars((string) $room->RoomId, ENT_QUOTES, 'UTF-8') ?>
                        (Capacity: <?= htmlspecialchars((string) $room->Capacity, ENT_QUOTES, 'UTF-8') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="typeOfSession">Session Type</label>
            <select id="typeOfSession" name="typeOfSession" required>
                <option value="">Select a session type</option>
                <option value="Personal">Personal</option>
                <option value="Group">Group</option>
            </select>
        </div>

        <div>
            <label for="startTime">Start Time</label>
            <input type="datetime-local" id="startTime" name="startTime" required>
        </div>

        <div>
            <label for="endTime">End Time</label>
            <input type="datetime-local" id="endTime" name="endTime" required>
        </div>

        <button type="submit">Create Class</button>
    </form>
</div>
