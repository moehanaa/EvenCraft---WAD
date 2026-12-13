@extends('layouts.app')

@section('title', 'Pengaturan Akun & Password')

@section('content')
<div class="page-header">
  <div>
    <h1 class="page-title">Pengaturan Akun Saya</h1>
    <p class="page-subtitle">Ubah alamat email, nama lengkap, atau perbarui kata sandi akun EventCraft Anda.</p>
  </div>
  <div>
    <a href="{{ route('tickets.index') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
      <span>Kembali ke Modul Tiket</span>
    </a>
  </div>
</div>

<div style="max-width: 680px; margin: 0 auto;">
  <div class="table-card" style="padding: 28px; border-radius: 16px;">
    
    <div style="display: flex; align-items: center; gap: 16px; padding-bottom: 20px; margin-bottom: 24px; border-bottom: 1px solid var(--slate-100);">
      <div class="user-avatar" style="width: 56px; height: 56px; font-size: 1.3rem; border-radius: 14px; background: {{ $user->role === 'admin' ? 'linear-gradient(135deg, #ef4444, #b91c1c)' : 'linear-gradient(135deg, #4f46e5, #9333ea)' }}; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 700;">
        {{ strtoupper(substr($user->name, 0, 2)) }}
      </div>
      <div>
        <h3 style="margin: 0 0 4px; font-size: 1.15rem; color: var(--slate-800);">{{ $user->name }}</h3>
        <div style="display: flex; align-items: center; gap: 8px;">
          <span style="font-size: 0.8rem; color: var(--slate-500);">{{ $user->email }}</span>
          <span>•</span>
          @if($user->role === 'admin')
            <span class="badge" style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; font-weight: 700; padding: 2px 8px; border-radius: 9999px; font-size: 0.725rem;">Administrator</span>
          @else
            <span class="badge" style="background: #e0e7ff; color: #3730a3; border: 1px solid #c7d2fe; font-weight: 700; padding: 2px 8px; border-radius: 9999px; font-size: 0.725rem;">Staff Tiket</span>
          @endif
        </div>
      </div>
    </div>

    <!-- Form Ganti Email & Password -->
    <form action="{{ route('profile.update') }}" method="POST">
      @csrf
      @method('PUT')

      <!-- 1. Nama Lengkap -->
      <div class="form-group" style="margin-bottom: 20px;">
        <label class="form-label" for="name" style="font-size: 0.85rem; font-weight: 600; color: var(--slate-700); display: block; margin-bottom: 6px;">
          Nama Lengkap
        </label>
        <input type="text" id="name" name="name" class="input-control" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid var(--slate-200); font-size: 0.9rem;">
      </div>

      <!-- 2. Alamat Email -->
      <div class="form-group" style="margin-bottom: 24px;">
        <label class="form-label" for="email" style="font-size: 0.85rem; font-weight: 600; color: var(--slate-700); display: block; margin-bottom: 6px;">
          Alamat Email Baru
        </label>
        <input type="email" id="email" name="email" class="input-control" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid var(--slate-200); font-size: 0.9rem;">
        <small style="display: block; margin-top: 5px; font-size: 0.75rem; color: var(--slate-400);">
          Email ini digunakan untuk masuk (login) ke dalam sistem EventCraft.
        </small>
      </div>

      <div style="padding: 18px; background: var(--slate-50); border: 1px solid var(--slate-200); border-radius: 12px; margin-bottom: 24px;">
        <h4 style="margin: 0 0 4px; font-size: 0.9rem; color: var(--slate-800); display: flex; align-items: center; gap: 6px;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          Ubah Password (Opsional)
        </h4>
        <p style="margin: 0 0 14px; font-size: 0.775rem; color: var(--slate-500);">
          Kosongkan kolom password di bawah ini jika Anda <strong>hanya ingin mengganti email</strong> dan tidak ingin mengubah password.
        </p>

        <!-- Password Baru -->
        <div class="form-group" style="margin-bottom: 14px;">
          <label class="form-label" for="password" style="font-size: 0.825rem; font-weight: 600; color: var(--slate-700); display: block; margin-bottom: 6px;">
            Password Baru
          </label>
          <input type="password" id="password" name="password" class="input-control" placeholder="Minimal 6 karakter..." style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid var(--slate-200); font-size: 0.9rem; background: #ffffff;">
        </div>

        <!-- Ulangi Password Baru -->
        <div class="form-group" style="margin-bottom: 0;">
          <label class="form-label" for="password_confirmation" style="font-size: 0.825rem; font-weight: 600; color: var(--slate-700); display: block; margin-bottom: 6px;">
            Ulangi Password Baru
          </label>
          <input type="password" id="password_confirmation" name="password_confirmation" class="input-control" placeholder="Ketik ulang password baru..." style="width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid var(--slate-200); font-size: 0.9rem; background: #ffffff;">
        </div>
      </div>

      <div style="display: flex; justify-content: flex-end; gap: 10px;">
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>

  </div>
</div>
@endsection
