<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Aplikasi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #ffd4e5 0%, #ffebe5 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .auth-container {
            display: flex;
            width: 95%;
            max-width: 1100px;
            height: 650px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #ffc5d9 0%, #ffb3cc 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 40px;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
            top: -100px;
            left: -100px;
        }

        .auth-left::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -80px;
            right: -80px;
        }

        .auth-left-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .auth-left-content .logo-frame {
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            padding: 18px; /* inner padding so the logo doesn't touch the edges */
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border: 6px solid rgba(255,255,255,0.85);
            overflow: hidden;
        }

        .auth-left-content .logo-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* ensure whole logo is visible */
            display: block;
        }

        .auth-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            overflow-y: auto;
        }

        .auth-form-container {
            width: 100%;
            background: transparent;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
            margin: 0;
        }

        .auth-form-header {
            margin-bottom: 35px;
        }

        .auth-form-header h2 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #ff6b9d;
            margin-bottom: 8px;
            text-align: left;
        }

        .auth-form-header p {
            color: #999;
            font-size: 0.9rem;
            display: none;
        }

        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
            font-size: 0.95rem;
            display: block;
        }

        .form-control {
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            border-color: #ff6b9d;
            background: white;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.15);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            background: #fff5f5;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
            background: linear-gradient(135deg, #ff5588 0%, #ff7ca3 100%);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: white;
            border: 2px solid #ff6b9d;
            border-radius: 10px;
            color: #ff6b9d;
            font-weight: 600;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 12px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-login:hover {
            background: #fff0f7;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.2);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .invalid-feedback {
            font-size: 0.85rem;
            color: #dc3545;
            margin-top: 5px;
            display: block;
        }

        @media (max-width: 992px) {
            .auth-container {
                flex-direction: column;
                height: auto;
            }

            .auth-left {
                min-height: 250px;
                padding: 30px;
            }

            .auth-left-content .logo-frame {
                width: 220px;
                height: 220px;
                padding: 14px;
            }

            .auth-right {
                padding: 40px 30px;
            }

            .auth-form-header h2 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .auth-container {
                width: 100%;
                height: 100%;
                border-radius: 0;
            }

            .auth-left {
                display: none;
            }

            .auth-right {
                padding: 30px 20px;
                justify-content: flex-start;
                padding-top: 50px;
            }

            .auth-form-header h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <!-- Left Side - Illustration -->
        <div class="auth-left">
            <div class="auth-left-content">
                {{-- Use the existing image file in public/img and place it inside a circular frame --}}
                <div class="logo-frame">
                    <img src="{{ asset('img/Logo_Divisi _RPL.png') }}" alt="SMK" class="illustration-img">
                </div>
            </div>
        </div>

        <!-- Right Side - Register Form -->
        <div class="auth-right">
            <div class="auth-form-container">
                <div class="auth-form-header">
                    <h2>Buat Akun Baru</h2>
                    <p>Daftar untuk memulai menggunakan aplikasi</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                            placeholder="Masukkan nama lengkap">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                            name="email" value="{{ old('email') }}" required autocomplete="email"
                            placeholder="nama@email.com">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password"
                            class="form-control @error('password') is-invalid @enderror" name="password" required
                            autocomplete="new-password" placeholder="Minimal 8 karakter">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password-confirm" class="form-label">Konfirmasi Password</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                            required autocomplete="new-password" placeholder="Ulangi password">
                    </div>

                    <button type="submit" class="btn btn-register">
                        <i class="bi bi-person-plus me-2"></i>Daftar
                    </button>

                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-login">
                            Login
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
