<div class="equipment-issue">
    <h2>{{ $equipmentIssue === null ? 'Add Equipment Issue' : 'View Equipment Issue' }}</h2>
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

    @if ($equipmentIssue !== null)
        <p>Equipment: {{ $equipmentIssue->Name }}</p>
        <p>Room: {{ $equipmentIssue->RoomId }}</p>
        <form action="/healthManagementSystem/public/index.php/equipmentIssues/{{ $equipmentIssue->IssueId }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="equipmentId" value="{{ $equipmentIssue->EquipmentId }}">
    @else
        <form action="{{ route('equipmentIssue.store') }}" method="POST">
            @csrf
            <div>
                <label for="equipmentId">Equipment</label>
                <select id="equipmentId" name="equipmentId" required>
                    @foreach ($equipment as $item)
                        <option value="{{ $item->EquipmentId }}" {{ (string) old('equipmentId') === (string) $item->EquipmentId ? 'selected' : '' }}>
                            {{ $item->Name }}
                        </option>
                    @endforeach
                </select>
            </div>
    @endif
        <div>
            <label for="issue">Issue</label>
            <textarea id="issue" name="issue" required>{{ old('issue', $equipmentIssue->Issue ?? '') }}</textarea>
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="Open" {{ old('status', $equipmentIssue->Status ?? 'Open') === 'Open' ? 'selected' : '' }}>Open</option>
                <option value="Resolved" {{ old('status', $equipmentIssue->Status ?? '') === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="In Progress" {{ old('status', $equipmentIssue->Status ?? '') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
            </select>
        </div>

        <button type="submit">Submit</button>
    </form>
</div>
