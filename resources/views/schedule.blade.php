<table>
    <thead>
        <tr>
            <th>Type Of Session</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Room Capacity</th>
        </tr>
    </thead>
    <tbody>
        @if(count($schedule) < 1)
            <div>No Classes Available for you to train</div>
        @endif
        @foreach ($schedule as $class)
            <tr>
                <td>{{ $class->TypeOfSession }}</td>
                <td>{{ $class->StartTime }}</td>
                <td>{{ $class->EndTime }}</td>
                <td>{{ $class->Capacity }}</td>
            </tr>
        @endforeach
    </tbody>
</table>