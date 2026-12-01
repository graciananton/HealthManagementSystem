<div>
    @php
        $classesById = [];

        foreach ($classes as $row) {
            $classId = $row->ClassId;

            if (!isset($classesById[$classId])) {
                $classesById[$classId] = [
                    'class' => $row,
                    'members' => [],
                ];
            }

            $classesById[$classId]['members'][] = $row;
        }
    @endphp

    @if (empty($classesById))
        <p>No classes found.</p>
    @else
        @foreach ($classesById as $classData)
            @php
                $class = $classData['class'];
                $members = $classData['members'];
                $isGroup = strtolower($class->TypeOfSession) === 'group';
                $existsIn = false;

                foreach ($members as $member) {
                    if (isset($member->ProfileId) && (string) $member->ProfileId === (string) session('profileId')) {
                        $existsIn = true;
                    }
                }
            @endphp

            <section>
                <h2>{{ $class->TypeOfSession }}</h2>
                <p>Start: {{ $class->StartTime }}</p>
                <p>End: {{ $class->EndTime }}</p>
                <p>
                    Filled: {{ count($members) }} /
                    {{ $isGroup ? $class->Capacity : 1 }}
                </p>

                @if ($isGroup)
                    <h3>Members</h3>
                    <ul>
                        @foreach ($members as $member)
                            <li>{{ $member->FirstName }} {{ $member->LastName }}</li>
                        @endforeach
                    </ul>

                    @if ((string) session('classId') === (string) $class->ClassId)
                        @if (session()->has('error'))
                            <p class="alert" role="alert">{{ session('error') }}</p>
                        @endif
                        @if (session()->has('message'))
                            <p role="status">{{ session('message') }}</p>
                        @endif
                    @endif

                    @if ($existsIn)
                        <form method="POST" action="/healthManagementSystem/public/class">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="classId" value="{{ $class->ClassId }}">
                            <button type="submit" name="register" value="unregister">Unregister for this class</button>
                        </form>
                    @else
                        <form method="POST" action="/healthManagementSystem/public/class">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="classId" value="{{ $class->ClassId }}">
                            <button type="submit" name="register" value="register">Register for this class</button>
                        </form>
                    @endif
                @endif
            </section>
        @endforeach
    @endif
</div>
