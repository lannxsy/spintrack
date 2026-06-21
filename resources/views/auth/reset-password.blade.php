<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpinTrack - New Password</title>
    <!-- Bootstrap Icons untuk ikon gembok -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, sans-serif; }
        
        /* Background biru dengan sedikit variasi gradasi/kurva sesuai gambar */
        html, body { 
            height: 100%; 
            width: 100%; 
            overflow: hidden; 
            background: #1e69de;
            background: linear-gradient(135deg, #2171ed 0%, #0d47a1 100%);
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
            margin-bottom: 20px; 
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2)); 
        }

        h1 { 
            color: white; 
            font-size: 40px; 
            font-weight: 800; 
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        p { 
            color: rgba(255, 255, 255, 0.9); 
            font-size: 16px; 
            margin-bottom: 35px; 
        }

        /* Input Group styling sesuai gambar baru */
        .input-group { 
            position: relative; 
            margin-bottom: 15px; 
            width: 100%;
        }

        .input-group i { 
            position: absolute; 
            left: 20px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: white; 
            font-size: 18px; 
        }

        .input-group input { 
            width: 100%; 
            padding: 15px 20px 15px 55px; 
            background: transparent; 
            border: 1.5px solid white; 
            border-radius: 4px; /* Sudut lebih tegas sesuai gambar */
            color: white; 
            font-size: 14px; 
            outline: none;
        }

        .input-group input::placeholder { 
            color: rgba(255, 255, 255, 0.7); 
            letter-spacing: 1px;
            font-size: 13px;
        }

        /* Button CHANGE putih bersih */
        .btn-change { 
            width: 100%; 
            background: white; 
            color: #0d47a1; 
            border: none; 
            padding: 15px; 
            border-radius: 4px; 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
            font-size: 15px; 
            cursor: pointer; 
            transition: all 0.3s;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .btn-change:hover { 
            background: #f8f9fa; 
            transform: scale(1.01);
        }

        /* Error message */
        .alert-error { 
            color: #ffbaba; 
            background: rgba(255,0,0,0.1); 
            padding: 10px; 
            border-radius: 8px; 
            margin-bottom: 15px; 
            font-size: 13px; 
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="container">
        <!-- Logo -->
        <img src="{{ asset('images/logo.png') }}" alt="SpinTrack" class="logo-img">

        <h1>New Password!</h1>
        <p>Please create a new password!</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div><i class="bi bi-exclamation-circle"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <!-- Hidden Token & Email tetap wajib untuk keamanan Laravel -->
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="input-group">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="NEW PASSWORD" required autofocus>
            </div>

            <div class="input-group">
                <i class="bi bi-lock"></i>
                <input type="password" name="password_confirmation" placeholder="CONFIRM PASSWORD" required>
            </div>

            <button type="submit" class="btn-change">CHANGE</button>
        </form>
    </div>

</body>
</html>