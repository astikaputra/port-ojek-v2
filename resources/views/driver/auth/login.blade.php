<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Driver</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Simple & clean style --}}
    <style>
        body {
            background: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background: #fff;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0,0,0,.1);
        }
        .login-card h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-size: 14px;
            margin-bottom: 5px;
            display: block;
        }
        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .error {
            color: #d63031;
            font-size: 13px;
            margin-top: 5px;
        }
        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #0d6efd;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0b5ed7;
        }
        .footer-text {
            margin-top: 15px;
            text-align: center;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <h2>Login Driver</h2>

        {{-- ERROR GLOBAL --}}
        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('driver.login') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="********"
                    required
                >
            </div>

            <button type="submit">
                Masuk
            </button>
        </form>

        <div class="footer-text">
            © {{ date('Y') }} Sistem Antrian Driver
        </div>
    </div>
</div>

</body>
</html>
