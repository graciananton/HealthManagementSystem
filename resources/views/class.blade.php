<div class="register-class">
    <h2>Create a Class</h2>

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

    <form action="/class" method="POST">
        @csrf
        @method("PUT")
        <div>
            <label for="trainerId">Trainer</label>
            <select id="trainerId" name="trainerId" required>
                <option value="">Select a trainer</option>
                @foreach ($trainers as $trainer)
                    <option value="{{ $trainer->ProfileId }}">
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
                    <option value="{{ $room->RoomId }}">
                        Room {{ $room->RoomId }} (Capacity: {{ $room->Capacity }})
                    </option>
                @endforeach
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
            <input type="datetime-local" id="startTime" name="startTime" value="{{ old('startTime') }}" required>
        </div>

        <div>
            <label for="endTime">End Time</label>
            <input type="datetime-local" id="endTime" name="endTime" value="{{ old('endTime') }}" required>
        </div>

        <button type="submit">Create Class</button>
    </form>
</div>
