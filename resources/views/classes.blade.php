<div class="classes">
    <h2>Upcoming Classes</h2>
    <table>
        <thead>
            <tr>
                <th>Type Of Session</th>
                <th>Trainer Name</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Room Capacity</th>
                <th>Update Class</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classes as $class)
                <tr>
                    <td>{{ $class->TypeOfSession }}</td>
                    <td>{{ $class->FirstName . " " . $class->LastName }}</td>
                    <td>{{ $class->StartTime }}</td>
                    <td>{{ $class->EndTime }}</td>
                    <td>{{ $class->Capacity }}</td>
                    <td>
                        <form action="/healthManagementSystem/public/class/{{ $class->ClassId ?? null }}" method="POST">
                            @csrf
                            @method("PUT")
                            <button type="submit">Update Class</button>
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
