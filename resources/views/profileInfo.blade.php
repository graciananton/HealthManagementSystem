<div class='profileInfoUpdate'>
    <form method="POST" action="/healthManagementSystem/public/profile_info">
        @csrf
        @if((session('error') || session('message')))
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
                    <p role="alert">{{ session('message') }}</p>
                @endif

            </div>
        @endif
        <div>
            <label for="firstName">First Name</label><br>
            <input type="text" id="firstName" name="firstName" value="{{ $profile->FirstName }}" required>
        </div>
        <div>
            <label for="lastName">Last Name</label><br>
            <input type="text" id="lastName" name="lastName" value="{{ $profile->LastName }}" required>
        </div>
        <div>
            <label for="dateOfBirth">Date of Birth</label><br>
            <input type="date" id="dateOfBirth" name="dateOfBirth" value="{{ $profile->DateOfBirth }}" required>
        </div>
        <div>
            <label for="emailAddress">Email Address</label><br>
            <input type="email" id="emailAddress" name="emailAddress" value="{{ $profile->EmailAddress }}" required>
        </div>
        <div>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <span>Gender:</span><br>
            <label for="male">Male</label>
            <input type="radio" id="male" name="gender" value="M" {{ $profile->Gender === 'M' ? 'checked' : '' }} required>
            <label for="female">Female</label>
            <input type="radio" id="female" name="gender" value="F" {{ $profile->Gender === 'F' ? 'checked' : '' }} required>
        </div>
        <div>
            <label for="areaCode">Area Code</label><br>
            <input type="tel" id="areaCode" name="areaCode" value="{{ $profile->AreaCode }}" placeholder="123" pattern="[0-9]{3}" maxlength="3" required>
        </div>
        <div>
            <label for="localNumber">Local Number</label><br>
            <input type="tel" id="localNumber" name="localNumber" value="{{ $profile->LocalNumber }}" placeholder="456-7891" pattern="[0-9]{3}-[0-9]{4}" maxlength="8" required>
        </div>
        <div>
            <input type="submit" name="submit" value="Submit">
        </div>
    </form>
</div>