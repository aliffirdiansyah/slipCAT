<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PT CAT | SLIPKU</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/CAT_Logo.ico') }}">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        html, body {
            background: whitesmoke;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            height: 100%;
        }

        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 16px;
        }

        .login-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
        }

        .login-title {
            font-size: 2rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 24px;
            color: #333;
        }

        .form-label {
            font-weight: 600;
            font-size: 1rem;
        }

        .form-control {
            font-size: 1.1rem;
            padding: 14px;
        }

        .btn-primary {
            background-color: #ea2334;
            border-color: #ea2334;
            font-weight: 600;
            width: 100%;
            padding: 14px;
            font-size: 1.1rem;
        }

        .btn-primary:hover {
            background-color: #0f6eb6;
        }

        .btn-link {
            display: block;
            margin-top: 10px;
            text-align: center;
            color: #764ba2;
            font-size: 1rem;
        }

        .btn-toggle {
            padding: 0 16px;
            font-size: 1.1rem;
        }

        @media (max-width: 767.98px) {
            .login-card {
                padding: 32px 20px;
            }

            .login-title {
                font-size: 1.75rem;
            }

            .form-label {
                font-size: 1.05rem;
            }

            .form-control {
                font-size: 1.15rem;
                padding: 14px;
            }

            .btn-primary {
                font-size: 1.15rem;
                padding: 14px;
            }

            .btn-toggle {
                padding: 0 14px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <main>
            <div class="login-wrapper">
                <div class="login-card">
                    <div class="login-title">SLIPKU</div>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="IdKaryawan" class="form-label">ID Karyawan</label>
                            <input id="IdKaryawan" type="text" class="form-control @error('IdKaryawan') is-invalid @enderror" name="IdKaryawan" value="{{ old('IdKaryawan') }}" required autofocus>
                            @error('IdKaryawan')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                                <button type="button" class="btn btn-outline-success btn-toggle" id="togglePassword">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                            @error('password')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            const isHidden = password.type === 'password';

            password.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>
