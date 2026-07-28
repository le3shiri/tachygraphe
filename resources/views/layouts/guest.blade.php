<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion Administration — Chronotachygraphe Detroit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;background:#0A1628;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
        .bg-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(30,95,168,0.1) 1px,transparent 1px),linear-gradient(90deg,rgba(30,95,168,0.1) 1px,transparent 1px);background-size:50px 50px}
        .bg-glow{position:absolute;top:20%;left:30%;width:600px;height:600px;background:radial-gradient(circle,rgba(30,95,168,0.2) 0%,transparent 70%);pointer-events:none}
        .login-card{position:relative;background:rgba(255,255,255,0.03);border:1px solid rgba(200,208,220,0.15);border-radius:20px;padding:48px 44px;width:100%;max-width:440px;backdrop-filter:blur(20px);box-shadow:0 24px 80px rgba(0,0,0,0.4)}
        .login-logo{text-align:center;margin-bottom:36px}
        .login-logo-icon{width:64px;height:64px;background:linear-gradient(135deg,#1E5FA8,#3a8cff);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:1.8rem;color:white}
        .login-logo-name{color:white;font-size:1.25rem;font-weight:800;letter-spacing:0.04em;display:block}
        .login-logo-sub{color:rgba(200,208,220,0.6);font-size:0.75rem;text-transform:uppercase;letter-spacing:0.12em}
        .login-title{color:white;font-size:1.5rem;font-weight:800;text-align:center;margin-bottom:6px}
        .login-desc{color:rgba(200,208,220,0.7);font-size:0.875rem;text-align:center;margin-bottom:32px}
        .form-group{margin-bottom:20px}
        label{display:block;color:rgba(200,208,220,0.8);font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:8px}
        .input-wrap{position:relative}
        .input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(200,208,220,0.4);font-size:0.9rem}
        input[type=email],input[type=password]{width:100%;padding:12px 14px 12px 40px;background:rgba(255,255,255,0.06);border:1.5px solid rgba(200,208,220,0.15);border-radius:10px;color:white;font-size:0.9rem;font-family:inherit;transition:all 0.3s;outline:none}
        input:focus{border-color:#3a8cff;background:rgba(30,95,168,0.1);box-shadow:0 0 0 3px rgba(30,95,168,0.2)}
        input::placeholder{color:rgba(200,208,220,0.3)}
        .remember{display:flex;align-items:center;gap:10px;margin-bottom:28px}
        .remember input{width:16px;height:16px;accent-color:#3a8cff;padding:0;background:none;border:none}
        .remember label{color:rgba(200,208,220,0.7);font-size:0.875rem;text-transform:none;letter-spacing:0;margin:0;font-weight:400}
        .btn-login{width:100%;padding:14px;background:linear-gradient(135deg,#1E5FA8,#3a8cff);color:white;border:none;border-radius:10px;font-size:1rem;font-weight:700;font-family:inherit;cursor:pointer;transition:all 0.3s;display:flex;align-items:center;justify-content:center;gap:10px}
        .btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(30,95,168,0.5)}
        .error-msg{background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);color:#fca5a5;padding:12px 16px;border-radius:10px;font-size:0.875rem;margin-bottom:20px;display:flex;align-items:center;gap:10px}
        .login-footer{text-align:center;margin-top:28px}
        .login-footer a{color:rgba(200,208,220,0.5);font-size:0.8rem;transition:color 0.2s}
        .login-footer a:hover{color:#3a8cff}
        .divider{border:none;border-top:1px solid rgba(200,208,220,0.1);margin:24px 0}
    </style>
</head>
<body>
<div class="bg-grid"></div>
<div class="bg-glow"></div>
<div class="login-card">
    <div class="login-logo">
        <div class="login-logo-icon"><i class="fas fa-tachometer-alt"></i></div>
        <span class="login-logo-name">DETROIT</span>
        <span class="login-logo-sub">Chronotachygraphe</span>
    </div>
    <h1 class="login-title">Connexion Administration</h1>
    <p class="login-desc">Accès réservé au personnel autorisé</p>

    @if ($errors->any())
        <div class="error-msg"><i class="fas fa-exclamation-circle"></i>{{ $errors->first() }}</div>
    @endif
    @if (session('status'))
        <div class="error-msg" style="background:rgba(16,185,129,0.15);border-color:rgba(16,185,129,0.3);color:#6ee7b7"><i class="fas fa-check-circle"></i>{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email">Adresse email</label>
            <div class="input-wrap">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@detroit.ma">
            </div>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <div class="input-wrap">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            </div>
        </div>
        <div class="remember">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Se souvenir de moi</label>
        </div>
        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Se connecter
        </button>
    </form>
    <hr class="divider">
    <div class="login-footer">
        <a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Retour au site web</a>
    </div>
</div>
</body>
</html>
