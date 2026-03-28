<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        .chooser-grid {
            display: grid;
            gap: 14px;
            margin-top: 20px;
        }

        .chooser-link {
            display: block;
            padding: 16px 18px;
            border-radius: 16px;
            border: 1px solid rgba(148, 163, 184, 0.2);
            background: rgba(15, 23, 42, 0.8);
            color: var(--text);
            text-decoration: none;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .chooser-link:hover {
            transform: translateY(-2px);
            border-color: rgba(34, 211, 238, 0.45);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.25);
        }

        .chooser-link strong {
            display: block;
            margin-bottom: 6px;
            font-size: 16px;
        }

        .chooser-link span {
            display: block;
            color: var(--muted);
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <div class="auth-card">
            <section class="auth-side">
                <div class="brand">
                    <div class="brand-dot"></div>
                    <div>SBill Access</div>
                </div>
                <h1 class="headline">Choose how you want to sign in.</h1>
                <p class="subtext">Open the correct login page for daily billing work or admin management.</p>
                <div class="role-pill">Access: <span>User or Admin</span></div>
            </section>

            <section class="auth-form">
                <h2 class="form-title">Select Login Page</h2>

                @if (session('success'))
                    <div class="status">{{ session('success') }}</div>
                @endif

                <div class="chooser-grid">
                    <a class="chooser-link" href="{{ route('user.login') }}">
                        <strong>User Login</strong>
                        <span>For billing, invoices, payments, and normal workspace access.</span>
                    </a>

                    <a class="chooser-link" href="{{ route('admin.login') }}">
                        <strong>Admin Login</strong>
                        <span>For user management, controls, and admin-only operations.</span>
                    </a>
                </div>

                <div class="switch-links">
                    <span>Use this page whenever the project opens or after you log out.</span>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
