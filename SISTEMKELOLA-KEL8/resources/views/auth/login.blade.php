<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Event &amp; Workshop</title>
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
        .btn-toggle { border-radius: 0 10px 10px 0; border-color: #e3e6f3; background: #f6f7fd; color: #4f46e5; font-size: .85rem; }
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
                <h1>Masuk</h1>
                <p class="auth-sub">Masuk untuk membeli tiket dan mengelola pendaftaranmu.</p>

                @if(session('error'))
                    <div class="alert alert-danger py-2">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password"
                                   class="form-control" placeholder="Masukkan password" required>
                            <button type="button" class="btn btn-toggle" data-toggle="#password">Tampilkan</button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-auth w-100">Masuk</button>
                </form>

                <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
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