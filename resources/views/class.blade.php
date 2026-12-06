<div class="register-class">
    <h2>Create a Class</h2>

    @php
        $class = $class[0] ?? null;
        $trainerId = old('trainerId', $class->TrainerId ?? '');
        $roomId = old('roomId', $class->RoomId ?? '');
        $typeOfSession = old('typeOfSession', $class->TypeOfSession ?? '');
        $startTime = old('startTime', $class ? str_replace(' ', 'T', substr($class->StartTime, 0, 16)) : '');
        $endTime = old('endTime', $class ? str_replace(' ', 'T', substr($class->EndTime, 0, 16)) : '');
    @endphp

    @if (session('message'))
        <p role="status">{{ session('message') }}</p>
    @endif

    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (is_object($class) && property_exists($class, 'ClassId'))
        <form action="/healthManagementSystem/public/index.php/class/{{ $class->ClassId }}" method="POST">
    @else
        <form action="/healthManagementSystem/public/index.php/class" method="POST">
            
    @endif
        @csrf
        @method("PUT")
        <div>
            <label for="trainerId">Trainer</label>
            <select id="trainerId" name="trainerId" required>
                <option value="">Select a trainer</option>
                @foreach ($trainers as $trainer)
                    <option value="{{ $trainer->ProfileId }}" @if ((string) $trainerId === (string) $trainer->ProfileId) selected @endif>
                        {{ $trainer->FirstName }} {{ $trainer->LastName }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="roomId">Room</label>
            <select id="roomId" name="roomId" required>
                <option value="">Select a room</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->RoomId }}" @if ((string) $roomId === (string) $room->RoomId) selected @endif>
                        Room {{ $room->RoomId }} (Capacity: {{ $room->Capacity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="typeOfSession">Session Type</label>
            <select id="typeOfSession" name="typeOfSession" required>
                <option value="">Select a session type</option>
                <option value="Personal" @if ($typeOfSession === 'Personal') selected @endif>Personal</option>
                <option value="Group" @if ($typeOfSession === 'Group') selected @endif>Group</option>
            </select>
        </div>

        <div>
            <label for="startTime">Start Time</label>
            <input type="datetime-local" id="startTime" name="startTime" value="{{ $startTime }}" required>
        </div>

        <div>
            <label for="endTime">End Time</label>
            <input type="datetime-local" id="endTime" name="endTime" value="{{ $endTime }}" required>
        </div>

        <button type="submit">Create Class</button>
    </form>
</div>
