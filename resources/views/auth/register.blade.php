<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi | EduBridge</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('login.css') }}">
  <style>
    .role-selector {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 15px;
    }

    .role-btn {
      padding: 10px;
      border: 2px solid #ddd;
      background: white;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      font-size: 13px;
      transition: all 0.3s;
      color: #666;
      font-family: 'Montserrat', sans-serif;
    }

    .role-btn:hover {
      border-color: #667eea;
      color: #667eea;
    }

    .role-btn.active {
      background: #667eea;
      color: white;
      border-color: #667eea;
    }

    .hidden-field {
      display: none;
    }

    .form-note {
      font-size: 11px;
      color: #999;
      margin-top: 5px;
    }
  </style>
</head>
<body class="login-page">

  <div id="particles"></div>

  <div class="login-card">

    <div class="login-left">
      <div class="login-left-inner">
        <h2>Mulai<br>Sekarang!</h2>
        <p>Sudah punya akun?</p>
        <a href="{{ route('login') }}" class="btn-register">Login</a>
      </div>
    </div>

    <div class="login-right">

      <h1>Registrasi EduBridge</h1>

      @if ($errors->any())
        <div class="login-error">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="registerForm" action="{{ route('auth.register') }}" method="POST">
        @csrf

        <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px; font-size: 12px;">Pilih Peran</label>
        <div class="role-selector">
          <button type="button" class="role-btn active" data-role="siswa" onclick="selectRole('siswa')">
            👤 Siswa
          </button>
          <button type="button" class="role-btn" data-role="pemateri" onclick="selectRole('pemateri')">
            👨‍🏫 Pemateri
          </button>
        </div>
        <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'siswa') }}">

        <div class="input-group">
  <input
    id="nameInput"
    name="nama"
    type="text"
    placeholder="Nama Lengkap"
    value="{{ old('nama') }}"
    required>
  <span class="input-icon">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
      <circle cx="12" cy="7" r="4"/>
    </svg>
  </span>
</div>

<div class="input-group">
  <input
    id="emailInput"
    name="email"
    type="email"
    placeholder="Email"
    value="{{ old('email') }}"
    required>
  <span class="input-icon">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
      <polyline points="22 6 12 13 2 6"/>
    </svg>
  </span>
</div>

<div class="input-group">
  <input
    id="passwordInput"
    name="password"
    type="password"
    placeholder="Password"
    required>
</div>

<div class="input-group">
  <input
    id="passwordConfirmInput"
    name="password_confirmation"
    type="password"
    placeholder="Konfirmasi Password"
    required>
</div>

<div class="input-group hidden-field" id="referralGroup">
  <input
    id="referralInput"
    name="referral_code"
    type="text"
    placeholder="Kode Referral: EDUBRIDGE2026"
    value="{{ old('referral_code') }}">
  <span class="input-icon">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
    </svg>
  </span>
</div>
        <div class="form-note" id="referralNote" style="display: none;">Gunakan kode referral <strong>EDUBRIDGE2026</strong> untuk pendaftaran pemateri.</div>

        <button type="submit" class="btn-login">Daftar</button>
      </form>

      <div class="login-divider">or register with social platforms</div>

      <div class="social-row">
        <a href="#" class="social-btn" title="Google"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg></a>
        <a href="#" class="social-btn" title="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
        <a href="#" class="social-btn" title="GitHub"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg></a>
        <a href="#" class="social-btn" title="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg></a>
      </div>

    </div>
  </div>

  <script>
    function selectRole(role) {
      document.getElementById('roleInput').value = role;
      document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelector(`[data-role="${role}"]`).classList.add('active');

      const referralGroup = document.getElementById('referralGroup');
      const referralNote = document.getElementById('referralNote');
      const referralInput = document.getElementById('referralInput');

      if (role === 'pemateri') {
        referralGroup.classList.remove('hidden-field');
        referralNote.style.display = 'block';
        referralInput.required = true;
      } else {
        referralGroup.classList.add('hidden-field');
        referralNote.style.display = 'none';
        referralInput.required = false;
      }
    }

    document.addEventListener('DOMContentLoaded', function () {
      const roleInput = document.getElementById('roleInput');
      if (roleInput && roleInput.value === 'pemateri') {
        selectRole('pemateri');
      }
    });
  </script>
</body>
</html>

