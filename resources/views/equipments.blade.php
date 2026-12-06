<div class="equipments">
    <h2>Equipment Issues</h2>
    @if (session('message'))
        <p role="status">{{ session('message') }}</p>
    @endif
    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p role="alert">{{ $error }}</p>
        @endforeach
    @endif
    <p><a href="{{ route('equipmentIssue.create') }}">Add Equipment Issue</a></p>
    <table>
        <thead>
            <tr>
                <th>Equipment ID</th>
                <th>Name</th>
                <th>Explanation</th>
                <th>Room ID</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipmentIssues as $equipmentIssue)
                <tr>
                    <td>{{ $equipmentIssue->Name }}</td>
                    <td>{{ $equipmentIssue->Category }}</td>
                    <td>{{ $equipmentIssue->Issue }}</td>
                    <td>{{ $equipmentIssue->RoomId }}</td>
                    <td>{{ $equipmentIssue->Status }}</td>
                    <td>
                        <form action="{{ route('equipmentIssue', $equipmentIssue->IssueId) }}" method="GET">
                            <button type="submit">Update Issue</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No equipment issues found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
