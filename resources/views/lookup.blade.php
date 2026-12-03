<table>
    <thead>
        <tr>
            <th>Profile ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Weight</th>
            <th>Height</th>
            <th>Heart Rate</th>
            <th>Fat Percentage</th>
            <th>Health Metric Date</th>
            <th>Fitness Goal Fat Percentage</th>
            <th>Fitness Goal Weight</th>
            <th>Fitness Goal Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($members as $member)
            <tr>
                <td>{{ $member->ProfileId }}</td>
                <td>{{ $member->FirstName }}</td>
                <td>{{ $member->LastName }}</td>
                <td>{{ $member->Weight }}</td>
                <td>{{ $member->Height }}</td>
                <td>{{ $member->HeartRate }}</td>
                <td>{{ $member->FatPercentage }}</td>
                <td>{{ $member->HealthMetricDate }}</td>
                <td>{{ $member->FitnessFatPercentage }}</td>
                <td>{{ $member->FitnessWeight }}</td>
                <td>{{ $member->FitnessGoalsDate }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="11">No members found.</td>
            </tr>
        @endforelse
    </tbody>
</table>