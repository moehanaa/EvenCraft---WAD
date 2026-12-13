<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun Baru - EventCraft (Laravel 11)</title>
  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- Stylesheet EventCraft (Mendukung localhost, IP WiFi, maupun Cloudflare Tunnel) -->
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
      padding: 24px;
      font-family: 'Inter', sans-serif;
    }
    .register-container {
      width: 100%;
      max-width: 500px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.1);
      animation: fadeIn 0.4s ease;
      margin: 20px 0;
    }
    .register-header {
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
      padding: 28px 24px;
      text-align: center;
      color: #ffffff;
    }
    .register-header .logo-badge {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(8px);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 10px;
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .register-header h1 {
      font-size: 1.35rem;
      font-weight: 700;
      margin: 0 0 4px;
      letter-spacing: -0.02em;
    }
    .register-header p {
      font-size: 0.825rem;
      opacity: 0.9;
      margin: 0;
    }
    .register-body {
      padding: 28px;
    }
    .form-group {
      margin-bottom: 16px;
    }
    .form-label {
      display: block;
      font-size: 0.825rem;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
    }
    .input-wrapper {
      position: relative;
    }
    .input-wrapper svg {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
      width: 18px;
      height: 18px;
    }
    .input-control {
      width: 100%;
      padding: 10px 14px 10px 38px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      font-size: 0.9rem;
      color: #1e293b;
      background: #f8fafc;
      transition: all 0.2s ease;
      box-sizing: border-box;
    }
    .input-control:focus {
      outline: none;
      border-color: #6366f1;
      background: #ffffff;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }
    .role-selection-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-top: 6px;
    }
    .role-card {
      border: 2px solid #e2e8f0;
      border-radius: 10px;
      padding: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      background: #f8fafc;
      position: relative;
    }
    .role-card:hover {
      border-color: #a5b4fc;
      background: #ffffff;
    }
    .role-card input[type="radio"] {
      position: absolute;
      top: 12px;
      right: 12px;
      accent-color: #4f46e5;
    }
    .role-card.selected, .role-card:has(input[type="radio"]:checked) {
      border-color: #4f46e5;
      background: #eef2ff;
    }
    .role-title {
      font-size: 0.85rem;
      font-weight: 700;
      color: #1e293b;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 4px;
    }
    .role-desc {
      font-size: 0.725rem;
      color: #64748b;
      line-height: 1.35;
    }
    .btn-register {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
      color: #ffffff;
      border: none;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.25);
      margin-top: 20px;
    }
    .btn-register:hover {
      background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%);
      transform: translateY(-1px);
      box-shadow: 0 6px 12px -2px rgba(79, 70, 229, 0.35);
    }
    .alert-error {
      background-color: #fef2f2;
      border: 1px solid #fecaca;
      color: #991b1b;
      padding: 12px 14px;
      border-radius: 8px;
      font-size: 0.825rem;
      margin-bottom: 18px;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="register-container">
    <!-- Header -->
    <div class="register-header">
      <div class="logo-badge">E</div>
      <h1>Daftar Akun Baru</h1>
      <p>Pilih Role & Buat Akun Sistem EventCraft</p>
    </div>

    <!-- Body -->
    <div class="register-body">

      @if ($errors->any())
        <div class="alert-error">
          <strong>Pendaftaran Gagal:</strong>
          <ul style="margin: 4px 0 0 16px; padding: 0;">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Form Register -->
      <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <!-- 1. Nama Lengkap -->
        <div class="form-group">
          <label class="form-label" for="name">Nama Lengkap</label>
          <div class="input-wrapper">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
            <input type="text" id="name" name="name" class="input-control" value="{{ old('name') }}" placeholder="Contoh: Alwan Rifky" required autofocus>
          </div>
        </div>

        <!-- 2. Email -->
        <div class="form-group">
          <label class="form-label" for="email">Alamat Email</label>
          <div class="input-wrapper">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            <input type="email" id="email" name="email" class="input-control" value="{{ old('email') }}" placeholder="email@eventcraft.com" required>
          </div>
        </div>

        <!-- 3. Pilihan Role (Admin vs Staff) -->
        <div class="form-group">
          <label class="form-label">Pilih Role / Hak Akses Akun</label>
          <div class="role-selection-grid">
            <!-- Pilihan Staff -->
            <label class="role-card" for="role_staff">
              <input type="radio" name="role" id="role_staff" value="staff" {{ old('role', 'staff') === 'staff' ? 'checked' : '' }}>
              <div class="role-title" style="color: #4338ca;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Role Staff
              </div>
              <div class="role-desc">Lihat, Tambah, Ubah data. <strong>Tidak bisa Hapus.</strong></div>
            </label>

            <!-- Pilihan Admin -->
            <label class="role-card" for="role_admin">
              <input type="radio" name="role" id="role_admin" value="admin" {{ old('role') === 'admin' ? 'checked' : '' }}>
              <div class="role-title" style="color: #b91c1c;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Role Admin
              </div>
              <div class="role-desc"><strong>Full Akses:</strong> Lihat, Tambah, Ubah, & <strong>Hapus</strong>.</div>
            </label>
          </div>
        </div>

        <!-- 4. Password -->
        <div class="form-group">
          <label class="form-label" for="password">Password (Minimal 6 karakter)</label>
          <div class="input-wrapper">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <input type="password" id="password" name="password" class="input-control" placeholder="••••••••" required>
          </div>
        </div>

        <!-- 5. Konfirmasi Password -->
        <div class="form-group">
          <label class="form-label" for="password_confirmation">Ulangi Password</label>
          <div class="input-wrapper">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <input type="password" id="password_confirmation" name="password_confirmation" class="input-control" placeholder="••••••••" required>
          </div>
        </div>

        <!-- Tombol Submit -->
        <button type="submit" class="btn-register">
          <span>Daftar Akun & Langsung Masuk</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
      </form>

      <!-- Link ke Login -->
      <div style="text-align: center; margin-top: 20px; font-size: 0.85rem; color: #64748b;">
        Sudah memiliki akun? 
        <a href="{{ route('login') }}" style="color: #4f46e5; font-weight: 600; text-decoration: none;">Masuk di sini</a>
      </div>

    </div>
  </div>

</body>
</html>
