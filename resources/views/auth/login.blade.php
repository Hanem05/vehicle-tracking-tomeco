<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in · TOMECO Parking Monitor</title>@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/tomeco-theme.css'])</head>
<body class="login-body">
<div class="login-wrap">
    <header class="login-intro">
        <img class="login-emblem" src="{{ asset('images/tomeco-emblem.png') }}" alt="">
        <div><p class="eyebrow light">TOMECO · Tacloban City</p><h1>Parking Monitor</h1></div>
    </header>
    <main class="login-panel"><div class="login-card"><h2>Staff sign-in</h2><p class="muted">Use your office email and password.</p>
        @if($errors->any())<div class="alert error" role="alert">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('login.submit') }}" class="form-stack">@csrf
            <label>Email address<input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
            <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
            <button class="btn primary full">Sign in</button>
        </form>
        <p class="login-help">Need an account? Ask your system administrator.</p>
        <div class="login-driver-link">
            <h3>Driver lookup</h3>
            <a class="btn secondary full" href="{{ route('driver.scan') }}">Scan a vehicle QR code</a>
        </div>
    </div></main>
</div>
</body></html>
