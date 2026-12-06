<div class="register-class">
    <h2>Register Trainer</h2>

    @if (session('message'))
        <p role="status">{{ session('message') }}</p>
    @endif

    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/healthManagementSystem/public/index.php/trainer">
        @csrf
        <div>
            <label for="firstName">First Name</label>
            <input type="text" id="firstName" name="firstName" value="{{ old('firstName') }}" required>
        </div>
        <div>
            <label for="lastName">Last Name</label>
            <input type="text" id="lastName" name="lastName" value="{{ old('lastName') }}" required>
        </div>
        <div>
            <label for="dateOfBirth">Date of Birth</label>
            <input type="date" id="dateOfBirth" name="dateOfBirth" value="{{ old('dateOfBirth') }}" required>
        </div>
        <div>
            <label for="emailAddress">Email Address</label>
            <input type="email" id="emailAddress" name="emailAddress" value="{{ old('emailAddress') }}" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <span>Gender:</span>
            <label for="male">Male</label>
            <input type="radio" id="male" name="gender" value="M" @checked(old('gender') === 'M') required>
            <label for="female">Female</label>
            <input type="radio" id="female" name="gender" value="F" @checked(old('gender') === 'F') required>
        </div>
        <div>
            <label for="areaCode">Area Code</label>
            <input type="tel" id="areaCode" name="areaCode" value="{{ old('areaCode') }}" placeholder="123" pattern="[0-9]{3}" maxlength="3" required>
        </div>
        <div>
            <label for="localNumber">Local Number</label>
            <input type="tel" id="localNumber" name="localNumber" value="{{ old('localNumber') }}" placeholder="456-7891" pattern="[0-9]{3}-[0-9]{4}" maxlength="8" required>
        </div>
        <button type="submit">Register Trainer</button>
    </form>
</div>
