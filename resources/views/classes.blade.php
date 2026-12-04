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
                </tr>
            @empty
                <tr>
                    <td colspan="7">No upcoming classes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
</div>
