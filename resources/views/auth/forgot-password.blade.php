<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpinTrack - Forgot Password</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, sans-serif; }
        
        /* Background gradient biru sesuai gambar */
        html, body { 
            height: 100%; 
            width: 100%; 
            overflow: hidden; 
            background: #1565c0;
            background: linear-gradient(135deg, #1e69de 0%, #0d47a1 100%);
        }

        body { display: flex; justify-content: center; align-items: center; }

        .container { 
            width: 100%; 
            max-width: 480px; 
            padding: 20px; 
            text-align: center; 
        }

        /* Logo SpinTrack */
        .logo-img { 
            max-width: 280px; 
            margin-bottom: 25px; 
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2)); 
        }

        h1 { 
            color: white; 
            font-size: 42px; 
            font-weight: 800; 
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        p { 
            color: rgba(255, 255, 255, 0.9); 
            font-size: 17px; 
            margin-bottom: 35px; 
        }

        /* Input Group styling mirip gambar */
        .input-group { 
            position: relative; 
            margin-bottom: 25px; 
            width: 100%;
        }

        .input-group i { 
            position: absolute; 
            left: 20px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: rgba(255, 255, 255, 0.9); 
            font-size: 18px; 
        }

        .input-group input { 
            width: 100%; 
            padding: 16px 20px 16px 55px; 
            background: transparent; 
            border: 1.5px solid rgba(255, 255, 255, 0.7); 
            border-radius: 8px; 
            color: white; 
            font-size: 15px; 
            outline: none;
            transition: all 0.3s;
        }

        .input-group input::placeholder { 
            color: rgba(255, 255, 255, 0.6); 
            letter-spacing: 1px;
            font-size: 13px;
        }

        .input-group input:focus {
            border-color: white;
            background: rgba(255, 255, 255, 0.05);
        }

        /* Button Continue putih bersih */
        .btn-continue { 
            width: 100%; 
            background: white; 
            color: #0d47a1; 
            border: none; 
            padding: 18px; 
            border-radius: 8px; 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            font-size: 15px; 
            cursor: pointer; 
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .btn-continue:hover { 
            transform: translateY(-2px); 
            background: #f8f9fa; 
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }

        /* Alerts */
        .alert { 
            padding: 12px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            font-size: 14px; 
            text-align: left;
        }
        .alert-success { background: rgba(76, 175, 80, 0.2); color: #d4edda; border: 1px solid #c3e6cb; }
        .alert-danger { background: rgba(244, 67, 54, 0.2); color: #f8d7da; border: 1px solid #f5c6cb; }

        .back-login {
            display: inline-block;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 14px;
        }
        .back-login:hover { color: white; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="container">
        <!-- Pastikan logo.png ada di public/images/ -->
        <img src="{{ asset('images/logo.png') }}" alt="SpinTrack" class="logo-img">

        <h1>Forgot Password!</h1>
        <p>Enter your email address</p>

        @if (session('status'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p><i class="bi bi-exclamation-triangle"></i> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="input-group">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" placeholder="EMAIL" value="{{ old('email') }}" required autofocus>
            </div>

            <button type="submit" class="btn-continue">CONTINUE</button>
        </form>

        <a href="{{ route('login') }}" class="back-login">Back to Login</a>
    </div>

</body>
</html>