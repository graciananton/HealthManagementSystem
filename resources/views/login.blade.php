<div class="loginPage">
    <div class="login">
        <div>Login</div>
        <div>
            <form method="POST" action="/healthManagementSystem/public/index.php/login">
                @csrf
                @if((session('error') || session('message')))
                    <div>
                        @if (session('error'))
                            <p role="alert">{{ session('error') }}</p>
                        @endif

                        @if (session('message'))
                            <p role="status">{{ session('message') }}</p>
                        @endif
                    </div>
                @endif
                <div>
                    <label for="emailAddress">Email Address</label><br>
                    <input type="email" id="emailAddress" name="emailAddress" required>
                </div>
                <div>
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" required>
                </div>
                <div>
                    <input type="submit" name="submit" value="Submit">
                </div>
            </form>
        </div>
    </div>
</div>
