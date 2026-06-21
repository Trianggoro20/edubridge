<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | EduBridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('login.css') }}">
</head>
<body class="login-page">

  <div id="particles"></div>

  <div class="login-card">

    <div class="login-left">
      <div class="login-left-inner">
        <h2>Hello,<br>Welcome!</h2>
        <p>Belum punya akun?</p>
        <a href="{{ route('register') }}" class="btn-register">Register</a>
      </div>
    </div>

    <div class="login-right">

      <h1>Login EduBridge</h1>

      @if (session('success'))
        <div class="login-success">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div id="loginError" class="login-error show">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @else
        <div id="loginError" class="login-error"></div>
      @endif

      <form id="loginForm" action="{{ route('auth.login') }}" method="POST">
        @csrf

        <div class="input-group">
          <input id="emailInput" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required autocomplete="email">
          <span class="input-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
            </svg>
          </span>
        </div>

        <div class="input-group">
          <input id="passwordInput" name="password" type="password" placeholder="Password" required autocomplete="current-password">
          <button type="button" class="toggle-pw" id="togglePw">
            <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>

        <button type="submit" class="btn-login">Login</button>
      </form>

      <div class="login-divider">atau login dengan sosial</div>

      <div class="social-row">
        <a href="#" class="social-btn" title="Google"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg></a>
        <a href="#" class="social-btn" title="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="#" class="social-btn" title="GitHub"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg></a>
        <a href="#" class="social-btn" title="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg></a>
      </div>

    </div>
  </div>

  <script>
    document.getElementById('togglePw')?.addEventListener('click', function() {
      const input = document.getElementById('passwordInput');
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
    });
  </script>
  <script src="{{ asset('login.js') }}"></script>
</body>
</html>
