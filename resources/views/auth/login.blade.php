<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — GPIC School Portal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #0f2440 0%, #1a365d 50%, #2b4c7e 100%);
        }

        .login-left {
            flex: 1;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            color: #fff;
            padding: 2rem;
        }

        .login-left img {
            width: 120px; height: 120px; border-radius: 50%;
            border: 4px solid rgba(255,255,255,.2);
            margin-bottom: 1.5rem;
        }

        .login-left h1 {
            font-size: 1.6rem; font-weight: 800; text-align: center;
            line-height: 1.3;
        }

        .login-left p {
            font-size: .85rem; opacity: .7; margin-top: .5rem;
            text-align: center;
        }

        .login-right {
            width: 420px;
            background: #fff;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem;
        }

        .login-form {
            width: 100%; max-width: 320px;
        }

        .login-form h2 {
            font-size: 1.4rem; font-weight: 800;
            color: #1a365d;
            margin-bottom: .3rem;
        }

        .login-form p.sub {
            font-size: .82rem; color: #94a3b8;
            margin-bottom: 2rem;
        }

        .field { margin-bottom: 1.2rem; }

        .field label {
            display: block; font-size: .75rem;
            font-weight: 600; color: #64748b;
            margin-bottom: .4rem;
        }

        .field input {
            width: 100%; padding: .65rem .9rem;
            border: 1px solid #e2e8f0; border-radius: 10px;
            font-size: .88rem; font-family: inherit;
            transition: border-color .15s;
        }

        .field input:focus {
            outline: none;
            border-color: #1a365d;
            box-shadow: 0 0 0 3px rgba(26,54,93,.1);
        }

        .remember-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: .78rem;
        }

        .remember-row label {
            display: flex; align-items: center; gap: .4rem;
            color: #64748b; cursor: pointer;
        }

        .remember-row a {
            color: #1a365d; text-decoration: none; font-weight: 600;
        }

        .btn-login {
            width: 100%; padding: .7rem;
            background: #1a365d; color: #fff;
            border: none; border-radius: 10px;
            font-size: .9rem; font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background .15s;
        }

        .btn-login:hover { background: #2b4c7e; }

        .login-footer {
            margin-top: 2rem; font-size: .68rem;
            color: #94a3b8; text-align: center;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: .6rem .9rem;
            border-radius: 8px;
            font-size: .82rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .login-left {
                padding: 2rem 1.5rem 1.5rem;
            }
            .login-left img { width: 80px; height: 80px; }
            .login-left h1 { font-size: 1.1rem; }
            .login-right {
                width: 100%;
                border-radius: 24px 24px 0 0;
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-left">
        <img src="{{ asset('images/gpic-logo.jpg') }}" alt="School Logo">
        <h1>School Portal</h1>
        <p>Manage your school efficiently</p>
    </div>

    <div class="login-right">
        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            <h2>Sign In</h2>
            <p class="sub">Admin / Staff / Student / Parent</p>

            @if($errors->any())
            <div class="error-box">{{ $errors->first() }}</div>
            @endif

            <div class="field">
                <label for="email">Email / Mobile No / Admission No</label>
                <input type="text" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Enter email, mobile or admission no">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter password">
            </div>

            <div class="remember-row">
                <label><input type="checkbox" name="remember"> Remember me</label>
                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" class="btn-login">Sign In</button>

            <div class="login-footer">
                &copy; {{ date('Y') }} School Portal
            </div>
        </form>
    </div>
</body>
</html>
