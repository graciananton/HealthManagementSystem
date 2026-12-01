@php
    $role = session('role');
@endphp

@if ($role)
    <div class="nav">
        @if ($role === 'member')
            <a href="/profile">Profile</a>
            <a href="/register">Register</a>
        @elseif ($role === 'trainer')
        @elseif ($role === 'administrator')
        @endif
    </div>
@endif
