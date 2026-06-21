<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpinTrack - Dashboard Register</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            background-color: #2e3135;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .top-bar {
            position: absolute;
            top: 20px;
            left: 30px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 14px;
            z-index: 10;
            font-weight: 500;
        }

        .register-card {
            width: 100vw;
            height: 100vh;
            display: flex;
            position: relative;
            background-color: #0d47a1;
            background-image: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%);
        }

        /* BAGIAN KIRI: Form Register */
        .left-side {
            flex: 1.2;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px;
            position: relative;
        }

        .left-content {
            z-index: 3;
            width: 100%;
            max-width: 380px;
            text-align: center;
        }

        .logo-img {
            max-width: 220px;
            margin-bottom: 40px;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.2));
        }

        /* Input Styling */
        .input-group {
            position: relative;
            margin-bottom: 20px;
            width: 100%;
        }

        .input-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 18px 20px 18px 55px;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            font-size: 16px;
            transition: all 0.3s;
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 12px;
        }

        .input-group input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.8);
            background-color: rgba(255, 255, 255, 0.15);
        }

        .btn-register-submit {
            width: 100%;
            background-color: white;
            color: #0d47a1;
            border: none;
            padding: 18px;
            border-radius: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register-submit:hover {
            background-color: #f0f0f0;
            transform: scale(1.02);
        }

        /* BAGIAN KANAN: Welcome */
        .right-side {
            flex: 1;
            background-image: linear-gradient(135deg, #64b5f6 0%, #2196f3 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 5%;
            border-top-left-radius: 200px;
            border-bottom-left-radius: 200px;
            z-index: 2;
            box-shadow: -10px 0 30px rgba(0,0,0,0.2);
        }

        .right-side h1 {
            color: white;
            font-size: clamp(32px, 5vw, 64px);
            font-weight: 800;
            margin-bottom: 20px;
            text-align: center;
        }

        .right-side p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
            margin-bottom: 40px;
        }

        .btn-login-link {
            background-color: white;
            color: #1565c0;
            padding: 15px 80px;
            border-radius: 10px;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: none;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .btn-login-link:hover {
            transform: translateY(-2px);
            background-color: #f8f9fa;
        }

        .alert-error {
            color: #ffbaba;
            margin-bottom: 20px;
            text-align: left;
            font-size: 14px;
            background: rgba(255, 0, 0, 0.1);
            padding: 10px;
            border-radius: 8px;
        }

        @media (max-width: 850px) {
            html, body { overflow: auto; }
            .register-card { flex-direction: column-reverse; height: auto; min-height: 100vh; }
            .right-side { 
                border-radius: 0 0 50px 50px; 
                padding: 80px 20px; 
                width: 100%;
            }
            .left-side { padding: 60px 20px; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="top-bar">Dashboard Register</div>

    <div class="register-card">
        
        <!-- BAGIAN KIRI (FORM) -->
        <div class="left-side">
            <div class="left-content">
                <img src="{{ asset('images/logo.png') }}" alt="SpinTrack Logo" class="logo-img">
                
                @if ($errors->any())
                    <div class="alert-error">
                        @foreach ($errors->all() as $error)
                            <p><i class="bi bi-exclamation-circle"></i> {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    
                    <div class="input-group">
                        <i class="bi bi-person-fill"></i>
                        <input type="text" name="username" placeholder="USERNAME" value="{{ old('username') }}" required autofocus>
                    </div>

                    <div class="input-group">
                        <i class="bi bi-envelope-fill"></i>
                        <input type="email" name="email" placeholder="EMAIL ADDRESS" value="{{ old('email') }}" required>
                    </div>

                    <div class="input-group">
                        <i class="bi bi-lock-fill"></i>
                        <input type="password" name="password" placeholder="PASSWORD" required>
                    </div>

                    <button type="submit" class="btn-register-submit">REGISTER</button>
                </form>
            </div>
        </div>

        <!-- BAGIAN KANAN (WELCOME) -->
        <div class="right-side">
            <h1>Welcome Back!</h1>
            <p>Already have an account?</p>
            <a href="{{ route('login') }}" class="btn-login-link">LOGIN</a>
        </div>

    </div>

</body>
</html>