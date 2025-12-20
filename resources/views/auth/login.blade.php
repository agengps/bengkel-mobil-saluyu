<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Bengkel Saluyu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ff9966, #ff5e62);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,.2);
            background: #fff7f3;
        }

        .btn-gradient {
            background: linear-gradient(90deg, #ff9966, #ff5e62);
            color: #fff;
            border: none;
        }

        .btn-gradient:hover {
            opacity: .9;
            color: #fff;
        }

        .btn-gradient-purple {
            background: linear-gradient(90deg, #6a11cb, #ec4899);
            color: #fff;
            border: none;
        }

        .btn-gradient-purple:hover {
            opacity: .9;
            color: #fff;
        }

        .password-toggle {
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="login-card p-4">

    <div class="text-center mb-4">
        <h4 class="fw-bold text-danger">Selamat Datang!</h4>
        <p class="text-muted mb-0">
            Masuk ke <strong>Bengkel Saluyu</strong> untuk lanjut.
        </p>
    </div>

    {{-- ✅ SUCCESS REGISTER --}}
    @if (session('success'))
        <div class="alert alert-success text-center small">
            {{ session('success') }}
        </div>
    @endif

    {{-- ❌ ERROR LOGIN --}}
    @if ($errors->any())
        <div class="alert alert-danger small">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- FORM LOGIN --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Masukkan Email"
                   value="{{ old('email') }}"
                   required autofocus>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>

            <div class="input-group">
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Masukkan Password"
                       required>

                <span class="input-group-text password-toggle"
                      onclick="togglePassword()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </span>
            </div>
        </div>

        {{-- BUTTON LOGIN --}}
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-gradient fw-bold">
                Masuk Sekarang
            </button>
        </div>

        <div class="text-center text-muted small mb-2">
            Belum Punya Akun?
        </div>

        {{-- REGISTER --}}
        <div class="d-grid">
            <a href="{{ route('register') }}"
               class="btn btn-gradient-purple fw-bold">
                Daftar di sini
            </a>
        </div>

    </form>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>
