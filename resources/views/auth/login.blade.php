<!DOCTYPE html>
<html lang="en" class="light-style customizer-hide">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Loka Coffee Space - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('sneat/vendor/fonts/boxicons.css') }}" />
    
    <style>
        :root {
            --primary: #8B5E3C;
            --primary-hover: #6F4B30;
            --bg: #F4F2EE;
        }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .login-container {
            width: 100%;
            height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .login-cover {
            background: url("https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=2574&auto=format&fit=crop") center/cover no-repeat;
            position: relative;
        }
        .login-cover::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6));
        }
        .login-cover-content {
            position: absolute;
            bottom: 3rem;
            left: 3rem;
            color: white;
            z-index: 2;
        }
        .login-cover h1 { font-size: 3rem; margin: 0; font-weight: 700; line-height: 1.1; }
        .login-cover p { font-size: 1.2rem; opacity: 0.9; margin-top: 1rem; font-weight: 300; }
        
        .login-form-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            background: white;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; color: #4b5563; font-weight: 500; }
        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.2s;
            box-sizing: border-box;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(139, 94, 60, 0.1);
        }
        .btn {
            width: 100%;
            padding: 0.875rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn:hover { background: var(--primary-hover); transform: translateY(-1px); }
        .error-msg { background: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; }

        @media (max-width: 900px) {
            .login-container { grid-template-columns: 1fr; }
            .login-cover { display: none; }
            .login-form-wrapper { padding: 2rem; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-cover">
            <div class="login-cover-content">
                <h1>Loka Coffee<br>Space</h1>
                <p>Ruang dunia kecil untuk menikmati kopi<br>dan berbagi cerita.</p>
            </div>
        </div>
        <div class="login-form-wrapper">
            <div class="brand"><i class='bx bxs-coffee-bean'></i> Loka Coffee Space</div>
            <h2 style="margin: 0 0 1.5rem 0; font-size: 1.8rem;">Selamat Datang Kembali</h2>
            
            @if(session('error'))
                <div class="error-msg">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@loka.com" value="{{ old('email') }}" autofocus required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button class="btn" type="submit">
                    Login to Account <i class='bx bx-right-arrow-alt'></i>
                </button>
            </form>
            <p style="text-align: center; margin-top: 2rem; color: #9ca3af; font-size: 0.9rem;">
                &copy; {{ date('Y') }} Loka Coffee Space System
            </p>
        </div>
    </div>
</body>
</html>
