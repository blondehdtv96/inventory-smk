@extends('layouts.ios16')

@section('title', 'Edit Pengguna - Inventory TKJ')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 32px;
        color: white;
        margin-bottom: 32px;
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    }
    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .user-info-card {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
        border: 2px solid rgba(99, 102, 241, 0.2);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 32px;
    }
    .user-avatar-large {
        width: 80px;
        height: 80px;
        border-radius: 16px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        font-weight: 700;
        color: white;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    .form-section {
        margin-bottom: 32px;
        padding-bottom: 32px;
        border-bottom: 2px solid var(--ios-separator);
    }
    .form-section:last-child {
        border-bottom: none;
    }
    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--ios-label);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .section-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: linear-gradient(135deg, var(--ios-blue), var(--ios-teal));
        color: white;
    }
    .form-label {
        font-weight: 600;
        color: var(--ios-label);
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    .form-label .required {
        color: #ef4444;
        margin-left: 4px;
    }
    .ios-form-control {
        border: 2px solid var(--ios-separator);
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: var(--ios-grouped-background);
    }
    .ios-form-control:focus {
        border-color: var(--ios-blue);
        box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        background: white;
        transform: translateY(-2px);
    }
    .form-text {
        font-size: 0.875rem;
        color: var(--ios-secondary-label);
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .role-card {
        background: white;
        border: 2px solid var(--ios-separator);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        height: 100%;
    }
    .role-card:hover {
        border-color: var(--ios-blue);
        box-shadow: 0 4px 12px rgba(0, 122, 255, 0.15);
        transform: translateY(-3px);
    }
    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 12px;
    }
    .role-card ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .role-card ul li {
        padding: 6px 0;
        color: var(--ios-secondary-label);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .role-card ul li:before {
        content: "✓";
        color: var(--ios-green);
        font-weight: 700;
        font-size: 1.1rem;
    }
    .input-group-btn {
        border: 2px solid var(--ios-separator);
        border-left: none;
        border-radius: 0 12px 12px 0;
        background: var(--ios-grouped-background);
        padding: 14px 16px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .input-group-btn:hover {
        background: var(--ios-blue);
        color: white;
        border-color: var(--ios-blue);
    }
    .input-group .ios-form-control {
        border-radius: 12px 0 0 12px;
    }
    .custom-checkbox {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        background: var(--ios-grouped-background);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    .custom-checkbox:hover {
        background: white;
        border-color: var(--ios-blue);
    }
    .custom-checkbox input[type="checkbox"] {
        width: 24px;
        height: 24px;
        cursor: pointer;
    }
    .custom-checkbox label {
        margin: 0;
        cursor: pointer;
        flex: 1;
    }
    .btn-action {
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }
    .btn-success-gradient {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }
    .info-card {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
        border: 2px solid rgba(99, 102, 241, 0.15);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .warning-card {
        background: rgba(245, 158, 11, 0.05);
        border: 2px solid rgba(245, 158, 11, 0.2);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    .alert-modern {
        border: none;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        border-left: 4px solid;
    }
    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        border-left-color: #ef4444;
    }
</style>
@endpush

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="bi bi-person-gear me-3"></i>Edit Pengguna</h1>
                <p class="mb-0" style="opacity: 0.95; font-size: 1.05rem;">Perbarui informasi dan pengaturan akun pengguna</p>
            </div>
            <div>
                <a href="{{ route('admin.users.show', $user) }}" class="btn-action" style="background: rgba(255,255,255,0.2); color: white;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="user-info-card">
        <div class="d-flex align-items-center gap-4">
            <div class="user-avatar-large">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="flex-grow-1">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <h4 class="mb-0" style="font-weight: 700; color: var(--ios-label);">{{ $user->name }}</h4>
                    <span class="ios-badge" style="background: rgba(99, 102, 241, 0.15); color: #6366f1; padding: 6px 12px; font-weight: 600;">
                        {{ ucfirst($user->role) }}
                    </span>
                    @if($user->id == auth()->id())
                        <span class="ios-badge" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b; padding: 6px 12px; font-weight: 600;">
                            <i class="bi bi-star-fill me-1"></i>Akun Anda
                        </span>
                    @endif
                </div>
                <div style="color: var(--ios-secondary-label);">
                    <i class="bi bi-envelope me-2"></i>{{ $user->email }}
                    @if($user->kelas)
                        <span class="mx-2">•</span>
                        <i class="bi bi-building me-2"></i>{{ $user->kelas }}
                    @endif
                </div>
            </div>
            <div>
                <i class="bi bi-pencil-square" style="font-size: 3rem; color: rgba(99, 102, 241, 0.2);"></i>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="ios-card" style="border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <div class="ios-card-body" style="padding: 40px;">
                    @if($errors->any())
                        <div class="alert alert-danger alert-modern">
                            <h6 style="color: #ef4444; font-weight: 700; margin-bottom: 12px;">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi Kesalahan
                            </h6>
                            <ul class="mb-0" style="padding-left: 20px;">
                                @foreach($errors->all() as $error)
                                    <li style="color: #ef4444;">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Section: Informasi Dasar -->
                        <div class="form-section">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                                <span>Informasi Dasar</span>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="name" class="form-label">
                                        Nama Lengkap<span class="required">*</span>
                                    </label>
                                    <input type="text" class="ios-form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required 
                                           placeholder="Masukkan nama lengkap">
                                    <div class="form-text">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Nama akan ditampilkan di seluruh sistem</span>
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label">
                                        Alamat Email<span class="required">*</span>
                                    </label>
                                    <input type="email" class="ios-form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required 
                                           placeholder="contoh@email.com">
                                    <div class="form-text">
                                        <i class="bi bi-envelope"></i>
                                        <span>Email digunakan untuk login ke sistem</span>
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Role & Akses -->
                        <div class="form-section">
                            <div class="section-title">
                                <div class="section-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <span>Role & Hak Akses</span>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="role" class="form-label">
                                        Pilih Role<span class="required">*</span>
                                    </label>
                                    <select class="ios-form-control @error('role') is-invalid @enderror" id="role" name="role" required 
                                            {{ $user->id == auth()->id() ? 'disabled' : '' }}>
                                        <option value="">-- Pilih Role Pengguna --</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                        <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                                    </select>
                                    @if($user->id == auth()->id())
                                        <div class="form-text" style="color: #f59e0b;">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            <span>Anda tidak dapat mengubah role akun sendiri</span>
                                        </div>
                                        <input type="hidden" name="role" value="{{ $user->role }}">
                                    @else
                                        <div class="form-text">
                                            <i class="bi bi-key"></i>
                                            <span>Tentukan hak akses pengguna dalam sistem</span>
                                        </div>
                                    @endif
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6" id="kelas-field" style="display: {{ old('role', $user->role) == 'siswa' ? 'block' : 'none' }};">
                                    <label for="kelas" class="form-label">
                                        Kelas<span class="required">*</span>
                                    </label>
                                    <input type="text" class="ios-form-control @error('kelas') is-invalid @enderror" 
                                           id="kelas" name="kelas" value="{{ old('kelas', $user->kelas) }}" 
                                           placeholder="Contoh: XII TKJ 1">
                                    <div class="form-text">
                                        <i class="bi bi-building"></i>
                                        <span>Masukkan kelas siswa (contoh: XII TKJ 1)</span>
                                    </div>
                                    @error('kelas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Role Information Cards -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="role-card">
                                        <div class="role-badge" style="background: rgba(239, 68, 68, 0.1); color: #ef4444;">
                                            <i class="bi bi-shield-fill-check"></i>
                                            <span>Administrator</span>
                                        </div>
                                        <ul>
                                            <li>Mengelola semua data alat</li>
                                            <li>Verifikasi peminjaman</li>
                                            <li>Melihat dan mengunduh laporan</li>
                                            <li>Mengelola pengguna sistem</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="role-card">
                                        <div class="role-badge" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                                            <i class="bi bi-person-fill"></i>
                                            <span>Siswa</span>
                                        </div>
                                        <ul>
                                            <li>Melihat daftar alat tersedia</li>
                                            <li>Mengajukan peminjaman alat</li>
                                            <li>Melihat riwayat peminjaman</li>
                                            <li>Mengelola profil pribadi</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Email Verification -->
                            <div class="custom-checkbox">
                                <input class="form-check-input" type="checkbox" id="email_verified" name="email_verified" value="1" 
                                       {{ $user->email_verified_at ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_verified">
                                    <div style="font-weight: 600; margin-bottom: 4px;">
                                        <i class="bi bi-patch-check-fill me-2" style="color: var(--ios-green);"></i>Tandai Email Terverifikasi
                                    </div>
                                    <small style="color: var(--ios-secondary-label);">
                                        @if($user->email_verified_at)
                                            Terverifikasi pada {{ $user->email_verified_at->format('d/m/Y H:i') }}
                                        @else
                                            Pengguna perlu memverifikasi email mereka
                                        @endif
                                    </small>
                                </label>
                            </div>
                        </div>

                        <!-- Section: Keamanan -->
                        <div class="form-section">
                            <div class="section-title">
                                <div class="section-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                                    <i class="bi bi-lock-fill"></i>
                                </div>
                                <span>Keamanan Akun (Opsional)</span>
                            </div>

                            <div class="custom-checkbox mb-4">
                                <input class="form-check-input" type="checkbox" id="change_password" onchange="togglePasswordFields()">
                                <label class="form-check-label" for="change_password">
                                    <div style="font-weight: 600; margin-bottom: 4px;">
                                        <i class="bi bi-key-fill me-2" style="color: var(--ios-orange);"></i>Ubah Password Pengguna
                                    </div>
                                    <small style="color: var(--ios-secondary-label);">Centang untuk mengubah password akun ini</small>
                                </label>
                            </div>

                            <div id="password-fields" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="password" class="form-label">
                                            Password Baru<span class="required">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="ios-form-control @error('password') is-invalid @enderror" 
                                                   id="password" name="password" 
                                                   placeholder="Masukkan password baru">
                                            <span class="input-group-btn" onclick="togglePassword('password')">
                                                <i class="bi bi-eye" id="password-icon"></i>
                                            </span>
                                        </div>
                                        <div class="form-text">
                                            <i class="bi bi-shield-lock"></i>
                                            <span>Password minimal 8 karakter</span>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="password_confirmation" class="form-label">
                                            Konfirmasi Password<span class="required">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="password" class="ios-form-control" 
                                                   id="password_confirmation" name="password_confirmation" 
                                                   placeholder="Ulangi password baru">
                                            <span class="input-group-btn" onclick="togglePassword('password_confirmation')">
                                                <i class="bi bi-eye" id="password_confirmation-icon"></i>
                                            </span>
                                        </div>
                                        <div class="form-text">
                                            <i class="bi bi-check-circle"></i>
                                            <span>Masukkan ulang password untuk konfirmasi</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="auto_generate" onchange="toggleAutoGenerate()">
                                    <label class="form-check-label" for="auto_generate">
                                        <div style="font-weight: 600; margin-bottom: 4px;">
                                            <i class="bi bi-magic me-2" style="color: var(--ios-blue);"></i>Generate Password Otomatis
                                        </div>
                                        <small style="color: var(--ios-secondary-label);">Sistem akan membuat password acak yang aman</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Warning for Self Edit -->
                        @if($user->id == auth()->id())
                        <div class="warning-card">
                            <h6 style="font-weight: 700; color: #f59e0b; margin-bottom: 16px;">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Perhatian
                            </h6>
                            <ul style="list-style: none; padding: 0; margin: 0;">
                                <li style="padding: 6px 0; color: var(--ios-secondary-label); display: flex; align-items: start; gap: 10px;">
                                    <i class="bi bi-check-circle-fill" style="color: #f59e0b; margin-top: 2px;"></i>
                                    <span>Anda sedang mengedit akun Anda sendiri</span>
                                </li>
                                <li style="padding: 6px 0; color: var(--ios-secondary-label); display: flex; align-items: start; gap: 10px;">
                                    <i class="bi bi-check-circle-fill" style="color: #f59e0b; margin-top: 2px;"></i>
                                    <span>Role tidak dapat diubah untuk keamanan</span>
                                </li>
                                <li style="padding: 6px 0; color: var(--ios-secondary-label); display: flex; align-items: start; gap: 10px;">
                                    <i class="bi bi-check-circle-fill" style="color: #f59e0b; margin-top: 2px;"></i>
                                    <span>Jika mengubah password, Anda akan logout otomatis</span>
                                </li>
                            </ul>
                        </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center" style="margin-top: 32px;">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn-action" style="background: var(--ios-gray3); color: var(--ios-label);">
                                <i class="bi bi-x-circle"></i>
                                <span>Batal</span>
                            </a>
                            <button type="submit" class="btn-action btn-success-gradient">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function togglePasswordFields() {
    const checkbox = document.getElementById('change_password');
    const fields = document.getElementById('password-fields');
    const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('password_confirmation');
    
    if (checkbox.checked) {
        fields.style.display = 'block';
        passwordField.required = true;
        confirmField.required = true;
    } else {
        fields.style.display = 'none';
        passwordField.required = false;
        confirmField.required = false;
        passwordField.value = '';
        confirmField.value = '';
        document.getElementById('auto_generate').checked = false;
        passwordField.readOnly = false;
        confirmField.readOnly = false;
    }
}

function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

function generatePassword() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
    let password = '';
    for (let i = 0; i < 12; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return password;
}

function toggleAutoGenerate() {
    const checkbox = document.getElementById('auto_generate');
    const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('password_confirmation');
    
    if (checkbox.checked) {
        const newPassword = generatePassword();
        passwordField.value = newPassword;
        confirmField.value = newPassword;
        passwordField.readOnly = true;
        confirmField.readOnly = true;
        alert('Password yang dibuat: ' + newPassword + '\n\nSilakan catat password ini untuk diberikan kepada pengguna.');
    } else {
        passwordField.value = '';
        confirmField.value = '';
        passwordField.readOnly = false;
        confirmField.readOnly = false;
    }
}

// Show/hide kelas field based on role selection
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const kelasField = document.getElementById('kelas-field');
    const kelasInput = document.getElementById('kelas');
    
    function toggleKelasField() {
        if (roleSelect.value === 'siswa') {
            kelasField.style.display = 'block';
            kelasInput.required = true;
        } else {
            kelasField.style.display = 'none';
            kelasInput.required = false;
            kelasInput.value = '';
        }
    }
    
    if (!roleSelect.disabled) {
        roleSelect.addEventListener('change', toggleKelasField);
    }
});
</script>
@endpush
@endsection
