@php
    $role = session('role');
@endphp

@if ($role)
    <div class="nav">
        @if ($role === 'member')
            <a href="/healthManagementSystem/public/profile">Profile</a>
            <a href="{{ route('bookings') }}">Bookings</a>
            <a href='/healthManagementSystem/public/subscriptions'>Subscriptions</a>
        @elseif ($role === 'trainer')
            <a href="/healthManagementSystem/public/schedule">Schedule</a>
            <a href="/healthManagementSystem/public/lookup">Member Lookup</a>
        @elseif ($role === 'administrator')
            <a href="/healthManagementSystem/public/classes">Classes</a>
            <a href="/healthManagementSystem/public/class">Register Class</a>
            <a href="/healthManagementSystem/public/equipmentIssues">Equipment Issues</a>
            <a href="/healthManagementSystem/public/billings">Billings</a>
        @endif
        <a href='/healthManagementSystem/public/logout'>Logout</a>
    </div>
@endif
