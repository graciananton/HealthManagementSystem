<div>
    @php
        $currentClassId = null;
        $currentClassIsGroup = false;
        $filledCounts = [];

        foreach ($classes as $row) {
            $filledCounts[$row->ClassId] = ($filledCounts[$row->ClassId] ?? 0) + 1;
        }
    @endphp

    @forelse ($classes as $class)
        @if ($currentClassId === $class->ClassId)
            @if ($currentClassIsGroup)
                <li>{{ $class->FirstName }} {{ $class->LastName }}</li>
            @endif

            @if ($loop->last)
                @if ($currentClassIsGroup)
                    </ul>
                @endif
                </section>
            @endif

            @continue
        @endif

        @if ($currentClassId !== null)
            @if ($currentClassIsGroup)
                </ul>
            @endif
            </section>
        @endif

        @php
            $currentClassId = $class->ClassId;
            $currentClassIsGroup = strtolower($class->TypeOfSession) === 'group';
        @endphp

        <section>
            <h2>{{ $class->TypeOfSession }}</h2>
            <p>Start: {{ $class->StartTime }}</p>
            <p>End: {{ $class->EndTime }}</p>
            <p>
                Filled: {{ $filledCounts[$class->ClassId] }} /
                {{ $currentClassIsGroup ? $class->Capacity : 1 }}
            </p>

            @if ($currentClassIsGroup)
                <form method="POST" action="/healthManagementSystem/public/class">
                    @csrf
                    <input type="hidden" name="classId" value="{{ $class->ClassId }}">
                    @if ((string) session('classId') === (string) $class->ClassId)
                        @if (session()->has('error'))
                            <p class="alert" role="alert">{{ session('error') }}</p>
                        @endif
                        @if (session()->has('message'))
                            <p role="status">{{ session('message') }}</p>
                        @endif
                    @endif
                    <button type="submit">Register for this class</button>
                </form>
                <h3>Members</h3>
                <ul>
                    <li>{{ $class->FirstName }} {{ $class->LastName }}</li>
            @endif

        @if ($loop->last)
            @if ($currentClassIsGroup)
                </ul>
            @endif
            </section>
        @endif
    @empty
        <p>No classes found.</p>
    @endforelse
</div>
