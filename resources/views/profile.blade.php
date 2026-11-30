<div class='profile'>
    <div class='profile_info'>
        <h2>Profile Information</h2>
        <table>
            <thead>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email Address</th>
                    <th>Date of Birth</th>
                    <th>Gender</th>
                    <th>Area Code</th>
                    <th>Local Number</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{$profile->FirstName}}</td>
                    <td>{{$profile->LastName}}</td>
                    <td>{{$profile->EmailAddress}}</td>
                    <td>{{$profile->DateOfBirth}}</td>
                    <td>{{$profile->Gender}}</td>
                    <td>{{$profile->AreaCode}}</td>
                    <td>{{$profile->LocalNumber}}</td>
                    <td>{{$profile->Role}}</td>
                </tr>
            </tbody>
        </table>
        <form method="post">
            @csrf
            <label for="FirstName">First Name</label>
            <input id="FirstName" name="FirstName" type="text" maxlength="100" required>

            <label for="LastName">Last Name</label>
            <input id="LastName" name="LastName" type="text" maxlength="100" required>

            <label for="EmailAddress">Email Address</label>
            <input id="EmailAddress" name="EmailAddress" type="email" maxlength="100" required>

            <label for="DateOfBirth">Date of Birth</label>
            <input id="DateOfBirth" name="DateOfBirth" type="date" required>

            <label for="Gender">Gender</label>
            <input id="Gender" name="Gender" type="text" maxlength="1" required>

            <label for="AreaCode">Area Code</label>
            <input id="AreaCode" name="AreaCode" type="text" maxlength="3" required>

            <label for="LocalNumber">Local Number</label>
            <input id="LocalNumber" name="LocalNumber" type="text" maxlength="7" required>

            <label for="Role">Role</label>
            <input id="Role" name="Role" type="text" readonly>

            <button type="submit">Update Profile</button>
        </form>
    </div>
    <div class='health_metrics'>
        <h2>Health Metrics</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Weight</th>
                    <th>Height</th>
                    <th>Heart Rate</th>
                    <th>Fat Percentage</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($healthMetrics as $metric)
                    <tr>
                        <td>{{ $metric->Date }}</td>
                        <td>{{ $metric->Weight }}</td>
                        <td>{{ $metric->Height }}</td>
                        <td>{{ $metric->HeartRate }}</td>
                        <td>{{ $metric->FatPercentage }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No health metrics recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class='fitness_goals'>
        <h2>Fitness Goals</h2>
        <table>
            <thead>
                <tr>
                    <th>Date Set</th>
                    <th>Goal Date</th>
                    <th>Weight</th>
                    <th>Fat Percentage</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fitnessGoals as $goal)
                    <tr>
                        <td>{{ $goal->DateSet }}</td>
                        <td>{{ $goal->DateGoal }}</td>
                        <td>{{ $goal->Weight }}</td>
                        <td>{{ $goal->FatPercentage }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No fitness goals recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>