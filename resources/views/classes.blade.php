<div class="classes">
    <h2>Upcoming Classes</h2>

    @if (session('message'))
        <p role="status">{{ session('message') }}</p>
    @endif

    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Type Of Session</th>
                <th>Trainer Name</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Room Id</th>
                <th>Room Capacity</th>
                <th>Update Class</th>
                <th>Delete Class</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classes as $class)
                <tr>
                    <td>{{ $class->TypeOfSession }}</td>
                    <td>{{ $class->FirstName . " " . $class->LastName }}</td>
                    <td>{{ $class->StartTime }}</td>
                    <td>{{ $class->EndTime }}</td>
                    <td>{{$class->RoomId}}</td>
                    <td>{{ $class->Capacity }}</td>
                    <td>
                        <form action="/healthManagementSystem/public/index.php/class/{{ $class->ClassId ?? null }}" method="GET">
                            @csrf
                            @method("GET")
                            <button type="submit">Update Class</button>
                        </form>
                    </td>
                    <td>
                        <form action="/healthManagementSystem/public/index.php/class/{{ $class->ClassId }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button type="submit">Delete Class</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No upcoming classes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
</div>
