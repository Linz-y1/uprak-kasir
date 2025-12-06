<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Kasir</title>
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

        .login-container {
            display: flex;
            width: 95%;
            max-width: 1000px;
            height: 600px;
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #ffc5d9 0%, #ffb3cc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
            top: -100px;
            left: -100px;
        }

        .login-left::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -80px;
            right: -80px;
        }

        .illustration {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .illustration img {
            /* make the logo circular and keep a consistent size */
            width: 280px;
            height: 280px;
            max-width: 100%;
            object-fit: cover; /* crop if aspect ratio differs */
            border-radius: 50%;
            filter: drop-shadow(0 10px 30px rgba(0,0,0,0.12));
            border: 6px solid rgba(255,255,255,0.85);
            background: #fff;
            display: block;
            margin: 0 auto;
        }

        .login-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
        }

        .login-form-wrapper {
            width: 100%;
        }

        .login-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #ff6b9d;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
            font-size: 0.95rem;
            display: block;
        }

        .form-control {
            width: 100%;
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
            outline: none;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            background: #fff5f5;
        }

        .form-check {
            margin-bottom: 15px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            cursor: pointer;
            accent-color: #ff6b9d;
        }

        .form-check-label {
            margin-left: 8px;
            color: #666;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .forgot-password-link {
            text-align: right;
            margin-bottom: 20px;
        }

        .forgot-password-link a {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password-link a:hover {
            color: #ff6b9d;
        }

        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
            background: linear-gradient(135deg, #ff5588 0%, #ff7ca3 100%);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-register {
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
        }

        .btn-register:hover {
            background: #fff0f7;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.2);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .button-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .social-login {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .social-login p {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .social-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-btn {
            width: 45px;
            height: 45px;
            border: 2px solid #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            color: #333;
            text-decoration: none;
            font-size: 1.2rem;
        }

        .social-btn:hover {
            border-color: #ff6b9d;
            color: #ff6b9d;
            transform: translateY(-3px);
        }

        .presented-by {
            text-align: right;
            margin-top: 20px;
            font-size: 0.85rem;
            color: #999;
        }

        .presented-by a {
            color: #ff6b9d;
            text-decoration: none;
        }

        .invalid-feedback {
            font-size: 0.85rem;
            color: #dc3545;
            margin-top: 5px;
            display: block;
        }

        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
                height: auto;
            }

            .login-left {
                min-height: 250px;
                padding: 30px;
            }

            .illustration img {
                max-width: 250px;
            }

            .login-right {
                padding: 40px 30px;
            }

            .login-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .login-container {
                width: 100%;
                height: 100%;
                border-radius: 0;
            }

            .login-left {
                display: none;
            }

            .login-right {
                padding: 30px 20px;
                justify-content: flex-start;
                padding-top: 80px;
            }

            .login-title {
                font-size: 1.5rem;
                margin-bottom: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Illustration -->
        <div class="login-left">
            <div class="illustration">
                {{-- Use existing image from public/img (smk.jpg) --}}
                <img src="{{ asset('img/smk.jpg') }}" alt="SMK" class="illustration-img">
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-form-wrapper">
                <div class="login-title">Login</div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input id="email"
                               type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autocomplete="email"
                               autofocus
                               placeholder="Masukkan email Anda">
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input id="password"
                               type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan password">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="remember"
                               id="remember"
                               {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Ingat saya
                        </label>
                    </div>

                    <div class="forgot-password-link">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-login">
                        Log In
                    </button>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-register">
                            Daftar Akun Baru
                        </a>
                    @endif

                   
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
