<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <section class="auth-side">
                <div class="brand">
                    <div class="brand-dot"></div>
                    <div>SBill Console</div>
                </div>
                <h1 class="headline">Admin access, with extra control.</h1>
                <p class="subtext">Manage billing, users, and audit trails from a secure admin space.</p>
                <div class="role-pill">Role: <span>Admin</span></div>
            </section>
            <section class="auth-form">
                <h2 class="form-title">Admin Login</h2>
                <form action="{{ route('admin.login.submit') }}" method="post">
                    @csrf
                    @if (session('success'))
                        <div class="status">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="status error">{{ $errors->first() }}</div>
                    @endif
                    <div class="field">
                        <label for="admin-username">Username</label>
                        <input id="admin-username" name="username" type="text" placeholder="siva" value="{{ old('username') }}" required>
                    </div>
                    <div class="field password-wrap">
                        <label for="admin-password">Password</label>
                        <input id="admin-password" name="password" type="password" placeholder="••••••••" required>
                        <button class="toggle-btn" type="button" data-toggle="password" data-target="#admin-password">Show</button>
                    </div>
                    <div class="row">
                        <label>
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                        <a href="#">Forgot password?</a>
                    </div>
                    <button class="btn" type="submit">Login</button>
                </form>
                <div class="switch-links">
                    <span>Admin access is provisioned by the system owner.</span>
                    <span>Login as user instead? <a href="{{ route('user.login') }}">User login</a></span>
                </div>
            </section>
        </div>
    </div>
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
