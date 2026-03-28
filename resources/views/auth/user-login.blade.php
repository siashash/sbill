<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <section class="auth-side">
                <div class="brand">
                    <div class="brand-dot"></div>
                    <div>SBill Workspace</div>
                </div>
                <h1 class="headline">Welcome back, keep billing smooth.</h1>
                <p class="subtext">Login to view invoices, track payments, and manage your profile.</p>
                <div class="role-pill">Role: <span>User</span></div>
            </section>
            <section class="auth-form">
                <h2 class="form-title">User Login</h2>
                <form action="{{ route('user.login.submit') }}" method="post">
                    @csrf
                    @if (session('success'))
                        <div class="status">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="status error">{{ $errors->first() }}</div>
                    @endif
                    <div class="field">
                        <label for="user-username">Username</label>
                        <input id="user-username" name="username" type="text" placeholder="username" value="{{ old('username') }}" required>
                    </div>
                    <div class="field password-wrap">
                        <label for="user-password">Password</label>
                        <input id="user-password" name="password" type="password" placeholder="••••••••" required>
                        <button class="toggle-btn" type="button" data-toggle="password" data-target="#user-password">Show</button>
                    </div>
                    <div class="row">
                        <label>
                            <input type="checkbox" name="remember"> Keep me signed in
                        </label>
                        <a href="#">Forgot password?</a>
                    </div>
                    <button class="btn" type="submit">Login</button>
                </form>
                <div class="switch-links">
                    <span>New user? Please contact the admin for an account.</span>
                    <span>Need admin access? <a href="{{ route('admin.login') }}">Admin login</a></span>
                </div>
            </section>
        </div>
    </div>
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
