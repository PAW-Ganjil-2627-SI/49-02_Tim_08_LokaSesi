<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar · Event &amp; Workshop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #f4f5fb; color: #1e1b4b; }
        .auth-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
        .auth-box { width: 100%; max-width: 420px; }
        .auth-brand { display: block; text-align: center; margin-bottom: 20px; font-size: 1.35rem; font-weight: 700; color: #1e1b4b; text-decoration: none; }
        .auth-card { background: #fff; border-radius: 16px; padding: 32px 28px; box-shadow: 0 8px 30px rgba(30, 27, 75, .08); }
        .auth-card h1 { font-size: 1.5rem; font-weight: 700; margin: 0 0 6px; }
        .auth-sub { color: #6b7280; font-size: .95rem; margin-bottom: 24px; }
        .auth-card .form-label { font-weight: 500; font-size: .9rem; }
        .auth-card .form-control { padding: 10px 14px; border-radius: 10px; background: #f6f7fd; border-color: #e3e6f3; }
        .auth-card .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 .2rem rgba(79, 70, 229, .15); background: #fff; }
        .auth-card .input-group .form-control { border-radius: 10px 0 0 10px; }
        .btn-toggle { border-radius: 0 10px 10px 0; border-color: #e3e6f3; background: #f6f7fd; color: #4f46e5; font-size: .85rem; }
        .form-hint { color: #6b7280; font-size: .82rem; margin-top: 4px; }
        .btn-auth { background: #4f46e5; border-color: #4f46e5; border-radius: 10px; padding: 11px; font-weight: 600; color: #fff; }
        .btn-auth:hover { background: #4338ca; border-color: #4338ca; color: #fff; }
        .auth-foot { text-align: center; margin: 20px 0 0; color: #6b7280; font-size: .92rem; }
        .auth-foot a, .auth-back a { color: #4f46e5; font-weight: 600; text-decoration: none; }
        .auth-foot a:hover, .auth-back a:hover { text-decoration: underline; }
        .auth-back { text-align: center; margin-top: 18px; font-size: .9rem; }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="auth-box">

            <a href="{{ route('events.index') }}" class="auth-brand">Event &amp; Workshop</a>

            <div class="auth-card">
                <h1>Daftar Akun</h1>
                <p class="auth-sub">Buat akun untuk membeli tiket event dan workshop.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nama lengkap" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter" required>
                            <button type="button" class="btn btn-toggle" data-toggle="#password">Tampilkan</button>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-hint">Minimal 6 karakter.</div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-auth w-100">Daftar</button>
                </form>

                <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>

            <p class="auth-back"><a href="{{ route('events.index') }}">&larr; Lihat daftar event</a></p>

        </div>
    </div>

    <script>
        document.querySelectorAll('[data-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.querySelector(btn.dataset.toggle);
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
            });
        });
    </script>
</body>
</html>