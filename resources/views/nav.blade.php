@php
    $role = session('role');
@endphp

@if ($role)
    <div class="nav">
        @if ($role === 'member')
            <a href="/healthManagementSystem/public/index.php/profile">Profile</a>
            <a href="{{ route('bookings') }}">Bookings</a>
            <a href='/healthManagementSystem/public/index.php/subscriptions'>Subscriptions</a>
        @elseif ($role === 'trainer')
            <a href="/healthManagementSystem/public/index.php/schedule">Schedule</a>
            <a href="/healthManagementSystem/public/index.php/lookup">Member Lookup</a>
        @elseif ($role === 'administrator')
            <a href="/healthManagementSystem/public/index.php/classes">Classes</a>
            <a href="/healthManagementSystem/public/index.php/class">Register Class</a>
            <a href="/healthManagementSystem/public/index.php/trainer">Register Trainer</a>
            <a href="/healthManagementSystem/public/index.php/equipmentIssues">Equipment Issues</a>
            <a href="/healthManagementSystem/public/index.php/billings">Billings</a>
        @endif
        <a href='/healthManagementSystem/public/index.php/logout'>Logout </a>({{$role}})
    </div>
@endif
