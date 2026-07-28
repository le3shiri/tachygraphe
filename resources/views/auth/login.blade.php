<x-guest-layout>
    @if (session('status'))
        <div style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#6ee7b7;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:0.875rem">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Adresse email</label>
            <div class="input-wrap">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@detroit.ma">
            </div>
            @error('email')
                <p style="color:#fca5a5;font-size:0.8rem;margin-top:6px">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <div class="input-wrap">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            </div>
            @error('password')
                <p style="color:#fca5a5;font-size:0.8rem;margin-top:6px">{{ $message }}</p>
            @enderror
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
</x-guest-layout>
