<div>
    <p class="text-secondary mb-4">
        Une fois votre compte supprime, toutes les ressources et preferences rattachees a celui-ci seront perdues.
        Saisissez votre mot de passe pour confirmer la suppression.
    </p>

    <form method="post" action="{{ route('profile.destroy') }}" class="row g-3">
        @csrf
        @method('delete')

        <div class="col-12">
            <label for="delete_account_password" class="form-label fw-semibold">Mot de passe</label>
            <input
                id="delete_account_password"
                name="password"
                type="password"
                class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                placeholder="Confirmez votre mot de passe"
            >
            @if ($errors->userDeletion->has('password'))
                <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
            @endif
        </div>

        <div class="col-12">
            <button
                type="submit"
                class="btn btn-danger"
                onclick="return confirm('Confirmer la suppression definitive de votre compte ?');"
            >
                <i class="bi bi-trash3 me-1"></i>Supprimer mon compte
            </button>
        </div>
    </form>
</div>
