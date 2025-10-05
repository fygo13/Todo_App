@extends('layout')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Poppins', sans-serif;
    }

    .login-card {
        width: 400px;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 40px 35px;
        animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    .login-logo {
        text-align: center;
        font-size: 80px;
        color: #2575fc;
        animation: pulse 2s infinite ease-in-out;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.05); opacity: 0.8; }
    }

    .login-title {
        text-align: center;
        font-weight: 700;
        color: #333;
        margin-top: 10px;
        font-size: 22px;
    }

    .info-text {
        text-align: center;
        font-size: 14px;
        color: #666;
        margin-bottom: 25px;
    }

    .form-input {
        position: relative;
        margin-bottom: 20px;
    }

    .form-input label {
        font-weight: 500;
        color: #333;
    }

    .form-input input {
        width: 100%;
        padding: 12px 45px 12px 15px;
        border-radius: 10px;
        border: 1px solid #ccc;
        outline: none;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .form-input input:focus {
        border-color: #2575fc;
        box-shadow: 0 0 8px rgba(37, 117, 252, 0.3);
        transform: scale(1.01);
    }

    .form-input i {
        position: absolute;
        right: 15px;
        top: 42px;
        color: #888;
        transition: color 0.3s;
    }

    .form-input input:focus + i {
        color: #2575fc;
    }

    .login-btn {
        width: 100%;
        background: linear-gradient(90deg, #2575fc, #6a11cb);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(37, 117, 252, 0.3);
    }

    .login-btn:hover {
        transform: scale(1.03);
        box-shadow: 0 6px 18px rgba(37, 117, 252, 0.45);
    }

    .register-link {
        text-align: center;
        margin-top: 18px;
        font-size: 14px;
    }

    .register-link a {
        color: #2575fc;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .register-link a:hover {
        text-decoration: underline;
        color: #6a11cb;
    }

    .alert {
        border-radius: 10px;
        font-size: 14px;
        padding: 10px 15px;
        animation: fadeAlert 0.4s ease;
    }

    @keyframes fadeAlert {
        from {opacity: 0; transform: scale(0.95);}
        to {opacity: 1; transform: scale(1);}
    }

    @media (max-width: 480px) {
        .login-card {
            width: 90%;
            padding: 25px;
        }
    }
</style>

<div class="login-card">
    <div class="login-logo">
        <i class="fas fa-user-circle"></i>
    </div>

    <h3 class="login-title">Login Akun</h3>
    <p class="info-text">Silakan masukkan username dan password Anda untuk melanjutkan</p>

    {{-- ALERT --}}
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if (Session::get('fail'))
        <div class="alert alert-danger">{{ Session::get('fail') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="m-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (Session::get('notAllowed'))
        <div class="alert alert-warning">{{ Session::get('notAllowed') }}</div>
    @endif

    <form method="POST" action="{{ route('login.auth') }}">
        @csrf
        <div class="form-input">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
            <i class="fas fa-user"></i>
        </div>

        <div class="form-input">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            <i class="fas fa-lock"></i>
        </div>

        <button type="submit" class="login-btn">Masuk Sekarang</button>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </form>
</div>
@endsection
