@php
    $role = session('role');
@endphp

@if ($role)
    <div class="nav">
        @if ($role === 'member')
            <a href="/healthManagementSystem/public/profile">Profile</a>
            <a href="/healthManagementSystem/public/classes">Classes</a>
            <a href='/healthManagementSystem/public/subscriptions'>Subscriptions</a>
        @elseif ($role === 'trainer')
        @elseif ($role === 'administrator')
        @endif
    </div>
@endif
