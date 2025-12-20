<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Bengkel Saluyu</title>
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

        .register-card {
            width: 100%;
            max-width: 420px;
            background: #fffaf8;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,.2);
        }

        .btn-gradient {
            background: linear-gradient(90deg, #ff9966, #ff5e62);
            border: none;
            color: #fff;
            font-weight: bold;
            border-radius: 12px;
            padding: 10px;
        }

        .btn-gradient:hover {
            opacity: .9;
            color: #fff;
        }

        .password-toggle {
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="register-card">

    {{-- Header --}}
    <div class="text-center mb-4">
        <h4 class="fw-bold text-danger">
            SILAHKAN MEMBUAT AKUN
        </h4>
    </div>

    {{-- Error --}}
    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nama --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text"
                   name="name"
                   class="form-control rounded-3"
                   value="{{ old('name') }}"
                   required autofocus>
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email"
                   name="email"
                   class="form-control rounded-3"
                   value="{{ old('email') }}"
                   required>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control rounded-start-3"
                       required>

                <span class="input-group-text password-toggle"
                      onclick="togglePassword('password','eye1')">
                    <i class="bi bi-eye" id="eye1"></i>
                </span>
            </div>
        </div>

        {{-- Konfirmasi Password --}}
        <div class="mb-4">
            <label class="form-label fw-semibold">Konfirmasi Password</label>
            <div class="input-group">
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control rounded-start-3"
                       required>

                <span class="input-group-text password-toggle"
                      onclick="togglePassword('password_confirmation','eye2')">
                    <i class="bi bi-eye" id="eye2"></i>
                </span>
            </div>
        </div>

        {{-- Button --}}
        <div class="d-grid mb-3">
            <button class="btn btn-gradient">
                DAFTAR SEKARANG
            </button>
        </div>

        {{-- Login --}}
        <div class="text-center small">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-danger fw-semibold">
                Login di sini
            </a>
        </div>

    </form>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>
