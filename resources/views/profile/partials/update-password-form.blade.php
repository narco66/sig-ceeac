<div>
    <form method="post" action="{{ route('password.update') }}" class="row g-4">
        @csrf
        @method('put')

        <div class="col-12">
            <label for="update_password_current_password" class="form-label fw-semibold">Mot de passe actuel</label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="form-control form-control-lg @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                autocomplete="current-password"
            >
            @if ($errors->updatePassword->has('current_password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="col-12">
            <label for="update_password_password" class="form-label fw-semibold">Nouveau mot de passe</label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                class="form-control form-control-lg @if($errors->updatePassword->has('password')) is-invalid @endif"
                autocomplete="new-password"
            >
            @if ($errors->updatePassword->has('password'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="col-12">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Confirmation du mot de passe</label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control form-control-lg @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                autocomplete="new-password"
            >
            @if ($errors->updatePassword->has('password_confirmation'))
                <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="col-12 d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-ceeac px-4">
                <i class="bi bi-shield-lock me-1"></i>Mettre a jour le mot de passe
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success fw-semibold small">
                    <i class="bi bi-check-circle-fill me-1"></i>Mot de passe mis a jour.
                </span>
            @endif
        </div>
    </form>
</div>
