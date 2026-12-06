<div class='profileInfoUpdate'>
    <form method="POST" action="/healthManagementSystem/public/index.php/profile_info">
        @csrf
        @if ($errors->any() || session('error') || session('message'))
            <div>
                @foreach ($errors->all() as $error)
                    <p role="alert">{{ $error }}</p>
                @endforeach
                @if (session('error'))
                    <p role="alert">{{ session('error') }}</p>
                @endif

                @if (session('message'))
                    <p role="status">{{ session('message') }}</p>
                @endif

            </div>
        @endif
        <div>
            <label for="firstName">First Name</label><br>
            <input type="text" id="firstName" name="firstName" value="{{ old('firstName', $profile->FirstName) }}" required>
        </div>
        <div>
            <label for="lastName">Last Name</label><br>
            <input type="text" id="lastName" name="lastName" value="{{ old('lastName', $profile->LastName) }}" required>
        </div>
        <div>
            <label for="dateOfBirth">Date of Birth</label><br>
            <input type="date" id="dateOfBirth" name="dateOfBirth" value="{{ old('dateOfBirth', $profile->DateOfBirth) }}" required>
        </div>
        <div>
            <label for="emailAddress">Email Address</label><br>
            <input type="email" id="emailAddress" name="emailAddress" value="{{ old('emailAddress', $profile->EmailAddress) }}" disabled>
        </div>
        <div>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" disabled>
        </div>
        <div>
            @php($selectedGender = old('gender', $profile->Gender))
            <span>Gender:</span><br>
            <label for="male">Male</label>
            <input type="radio" id="male" name="gender" value="M" @checked($selectedGender === 'M') required>
            <label for="female">Female</label>
            <input type="radio" id="female" name="gender" value="F" @checked($selectedGender === 'F') required>
        </div>
        <div>
            <label for="areaCode">Area Code</label><br>
            <input type="tel" id="areaCode" name="areaCode" value="{{ old('areaCode', $profile->AreaCode) }}" placeholder="123" pattern="[0-9]{3}" maxlength="3" required>
        </div>
        <div>
            <label for="localNumber">Local Number</label><br>
            <input type="tel" id="localNumber" name="localNumber" value="{{ old('localNumber', $profile->LocalNumber) }}" placeholder="456-7891" pattern="[0-9]{3}-[0-9]{4}" maxlength="8" required>
        </div>
        <div>
            <input type="submit" name="submit" value="Submit">
        </div>
    </form>
</div>