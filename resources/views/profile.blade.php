@php
    $healthMetricsHasError = session('page') === 'healthMetrics' && ($errors->any() || session()->has('error'));
    $fitnessGoalsHasError = session('page') === 'fitnessGoals' && ($errors->any() || session()->has('error'));
@endphp
<div class='profile'>
    <div class='profile_info' id='profile_info'>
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
        <a href='/healthManagementSystem/public/index.php/profile_info#profile_info'>Update Profile Info</a>
    </div>
    <div class='upcoming_bookings' id='upcoming_bookings'>
        <h2>Upcoming Bookings</h2>
        @if(count($upcomingBookings) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Type Of Session</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($upcomingBookings as $upcomingBooking)
                        <tr>
                            <td>{{$upcomingBooking->TypeOfSession}}</td>
                            <td>{{ $upcomingBooking->StartTime }}</td>
                            <td>{{ $upcomingBooking->EndTime }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div>No upcoming bookings</div>
        @endif
    </div>
    <div class='health_metrics' id='health_metrics'>
        <h2>Health Metrics</h2>
                <div>- Each entry must be a multiple of 0.1</div>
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
        <div class='profileHealthMetricsUpdate' >
            @if ($healthMetricsHasError || (session('page') === 'healthMetrics' && session('message')))
                <div>
                    @if ($errors->any())
                        <div role="alert">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (session('error'))
                        <p role="alert">{{ session('error') }}</p>
                    @endif

                    @if (session('message'))
                        <p role="message">{{ session('message') }}</p>
                    @endif

                </div>
            @endif

            <form method='POST' style='display:flex; gap:20px;' action='/healthManagementSystem/public/index.php/profile_health_metrics#health_metrics'>
                @csrf
                <div>
                    <label for="metricWeight">Weight</label>
                    <input type="number" id="metricWeight" name="weight" step="0.1" @if ($healthMetricsHasError) value="{{ old('weight') }}" @endif required>
                </div>
                <div>
                    <label for="metricHeight">Height</label>
                    <input type="number" id="metricHeight" name="height" step="0.1" @if ($healthMetricsHasError) value="{{ old('height') }}" @endif required>
                </div>
                <div>
                    <label for="metricHeartRate">Heart Rate</label>
                    <input type="number" id="metricHeartRate" name="heartRate" step="1" min="1" @if ($healthMetricsHasError) value="{{ old('heartRate') }}" @endif required>
                </div>
                <div>
                    <label for="metricFatPercentage">Fat Percentage</label>
                    <input type="number" id="metricFatPercentage" name="fatPercentage" step="0.1" @if ($healthMetricsHasError) value="{{ old('fatPercentage') }}" @endif required>
                </div>
                <div>
                    <input type="submit" value="Add Health Metric">
                </div>
            </form>
        </div>
    </div>
    <div class='fitness_goals' id='fitness_goals'>
        <h2>Fitness Goals</h2>
                        <div>- Each entry must be a multiple of 0.1</div>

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
        <div class='profileFitnessGoalsUpdate' >
           
            @if ($fitnessGoalsHasError || (session('page') === 'fitnessGoals' && session('message')))
                <div>
                    @if ($errors->any())
                        <div class="alert">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    @if (session('error'))
                        <p class="alert">{{ session('error') }}</p>
                    @endif

                    @if (session('message'))
                        <p class="message">{{ session('message') }}</p>
                    @endif

                </div>
            @endif

            <form method='POST' style='display:flex; gap:20px;' action='/healthManagementSystem/public/index.php/profile_fitness_goals#fitness_goals'>
                @csrf
                <div>
                    <label for="goalDateSet">Date Set</label>
                    <input type="hidden" name="dateSet" value="{{ now()->setTimezone('America/Toronto')->toDateString() }}">
                    <input type="date" id="goalDateSet" value="{{ now()->setTimezone('America/Toronto')->toDateString() }}" disabled required>
                </div>
                <div>
                    <label for="goalDateGoal">Goal Date</label>
                    <input type="date" id="goalDateGoal" name="dateGoal" @if ($fitnessGoalsHasError) value="{{ old('dateGoal') }}" @endif required>
                </div>
                <div>
                    <label for="goalWeight">Weight</label>
                    <input type="number" id="goalWeight" name="weight" step="0.1" @if ($fitnessGoalsHasError) value="{{ old('weight') }}" @endif required>
                </div>
                <div>
                    <label for="goalFatPercentage">Fat Percentage</label>
                    <input type="number" id="goalFatPercentage" name="fatPercentage" step="0.1" @if ($fitnessGoalsHasError) value="{{ old('fatPercentage') }}" @endif required>
                </div>
                <div>
                    <input type="submit" value="Add Fitness Goal">
                </div>
            </form>
        </div>
    </div>
</div>