<x-guest-layout>

    @if(session('status'))
    <div class="alert alert-info mb-3 py-2 px-3" style="font-size:13px;">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="sig-label">
                <i class="bi bi-envelope me-1"></i>Adresse e-mail
            </label>
            <input id="email" type="email" name="email"
                   class="sig-input @error('email') border-danger @enderror"
                   value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="votre.nom@organisation.org">
            @error('email')
            <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="sig-label">
                <i class="bi bi-lock me-1"></i>Mot de passe
            </label>
            <input id="password" type="password" name="password"
                   class="sig-input @error('password') border-danger @enderror"
                   required autocomplete="current-password"
                   placeholder="••••••••">
            @error('password')
            <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me" style="font-size:13px;">
                    Se souvenir de moi
                </label>
            </div>
            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="font-size:12.5px;">
                Mot de passe oublié ?
            </a>
            @endif
        </div>

        <button type="submit" class="btn-ceeac w-100 justify-content-center py-2" style="font-size:14px;">
            <i class="bi bi-box-arrow-in-right"></i>
            Se connecter
        </button>

    </form>

</x-guest-layout>
