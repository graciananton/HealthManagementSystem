<div class="loginPage">
    <div class="login">
        <div>Signup</div>
        <div>
            <form method="POST" action="/healthManagementSystem/public/signup">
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
                    </div>
                @endif
                <div>
                    <label for="firstName">First Name</label><br>
                    <input type="text" id="firstName" name="firstName" required>
                </div>
                <div>
                    <label for="lastName">Last Name</label><br>
                    <input type="text" id="lastName" name="lastName" required>
                </div>
                <div>
                    <label for="dateOfBirth">Date of Birth</label><br>
                    <input type="date" id="dateOfBirth" name="dateOfBirth" required>
                </div>
                <div>
                    <label for="emailAddress">Email Address</label><br>
                    <input type="email" id="emailAddress" name="emailAddress" required>
                </div>
                <div>
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" required>
                </div>
                <div>
                    <span>Gender:</span><br>
                    <label for="male">Male</label>
                    <input type="radio" id="male" name="gender" value="M" required>
                    <label for="female">Female</label>
                    <input type="radio" id="female" name="gender" value="F" required>
                </div>
                <div>
                    <label for="areaCode">Area Code</label><br>
                    <input type="tel" id="areaCode" name="areaCode" placeholder="123" pattern="[0-9]{3}" maxlength="3" required>
                </div>
                <div>
                    <label for="localNumber">Local Number</label><br>
                    <input type="tel" id="localNumber" name="localNumber" placeholder="456-7891" pattern="[0-9]{3}-[0-9]{4}" maxlength="8" required>
                </div>
                <div>
                    <input type="submit" name="submit" value="Submit">
                </div>
            </form>
        </div>
    </div>
</div>
