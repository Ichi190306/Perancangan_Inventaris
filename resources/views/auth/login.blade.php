@extends('layouts.app')

@section('title', 'Login - Sistem Informasi Inventaris')

@push('styles')
<style>
    body {
        background:
            radial-gradient(circle at 15% 20%, rgba(79, 70, 229, 0.08) 0%, transparent 45%),
            radial-gradient(circle at 85% 80%, rgba(59, 130, 246, 0.08) 0%, transparent 45%),
            #f1f5f9;
    }
    main.p-4 {
        padding: 0 !important;
    }
    .login-wrapper {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 1.5rem;
    }
    .demo-fill {
        border-radius: 999px;
        font-size: 0.78rem;
        padding: 0.35rem 0.75rem;
        border-color: rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.08);
        transition: all 0.15s ease;
    }
    .demo-fill:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="login-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card overflow-hidden shadow-lg border-0" style="border-radius: 1.1rem;">
                    <div class="row g-0">
                        <div class="col-md-5 text-white p-4 p-lg-5 d-flex flex-column justify-content-between"
                             style="background: linear-gradient(155deg, #0f172a 0%, #312e81 55%, #4f46e5 100%);">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-4">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-3"
                                         style="width: 44px; height: 44px; background: rgba(255,255,255,0.14);">
                                        <i class="bi bi-box-seam fs-4 text-white"></i>
                                    </div>
                                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25">
                                        Inventaris &amp; Unit
                                    </span>
                                </div>
                                <h3 class="fw-bold mb-2 lh-sm">Sistem Informasi Inventaris</h3>
                                <p class="small text-white-50 mb-4 lh-base">
                                    Kelola stok gudang, mutasi barang masuk &amp; keluar, serta pengajuan permintaan barang antar unit kerja secara akurat dan terukur.
                                </p>
                            </div>

                            <div class="small pt-3 border-top border-white border-opacity-10">
                                <div class="text-white-50 mb-2 fw-semibold">Klik akun demo untuk mengisi otomatis:</div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm text-white demo-fill" data-user="admin">
                                        <i class="bi bi-shield-check me-1"></i> Admin Gudang
                                    </button>
                                    <button type="button" class="btn btn-sm text-white demo-fill" data-user="kabag">
                                        <i class="bi bi-person-check me-1"></i> Kepala Bagian
                                    </button>
                                    <button type="button" class="btn btn-sm text-white demo-fill" data-user="staf_it">
                                        <i class="bi bi-person me-1"></i> Staf IT
                                    </button>
                                    <button type="button" class="btn btn-sm text-white demo-fill" data-user="staf_keu">
                                        <i class="bi bi-person me-1"></i> Staf Keuangan
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7 p-4 p-lg-5 bg-white d-flex flex-column justify-content-center">
                            <div class="mb-4">
                                <h4 class="fw-bold mb-1">Selamat Datang</h4>
                                <p class="text-muted small mb-0">Masuk menggunakan username atau email yang terdaftar.</p>
                            </div>

                            <form method="POST" action="{{ route('login.post') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold small">Username atau Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0 @error('username') is-invalid @enderror"
                                               id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username atau email" required autofocus>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold small">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control border-start-0 border-end-0" id="password" name="password" placeholder="Masukkan password" required>
                                        <button type="button" class="input-group-text bg-white border-start-0 text-muted" id="toggle-password" title="Tampilkan/Sembunyikan password">
                                            <i class="bi bi-eye" id="toggle-password-icon"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-4 d-flex justify-content-between align-items-center">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input border-secondary" id="remember" name="remember">
                                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                                    </div>
                                    <span class="small text-muted">Password demo: <code>password</code></span>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3 small text-muted">
                    Sistem Informasi Inventaris &amp; Permintaan Barang Unit &bull; Kelompok Pemrograman Web 2 (01PT5)
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.demo-fill').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('username').value = this.dataset.user;
        document.getElementById('password').value = 'password';
    });
});

document.getElementById('toggle-password')?.addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon = document.getElementById('toggle-password-icon');
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
});
</script>
@endpush
