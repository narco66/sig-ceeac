<div>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="row g-4">
        @csrf
        @method('patch')

        <div class="col-12">
            <label for="name" class="form-label fw-semibold">Nom complet</label>
            <input
                id="name"
                name="name"
                type="text"
                class="form-control form-control-lg @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label for="email" class="form-label fw-semibold">Adresse email</label>
            <input
                id="email"
                name="email"
                type="email"
                class="form-control form-control-lg @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
            >
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-4 border border-warning-subtle bg-warning-subtle bg-opacity-25 p-3">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-envelope-exclamation text-warning-emphasis"></i>
                        <div>
                            <div class="fw-semibold mb-1">Adresse email non verifiee</div>
                            <p class="mb-2 small text-secondary">Votre adresse email n'est pas encore verifiee. Vous pouvez renvoyer un lien de confirmation.</p>
                            <button form="send-verification" class="btn btn-sm btn-outline-warning" type="submit">
                                <i class="bi bi-send me-1"></i>Renvoyer l'email de verification
                            </button>

                            @if (session('status') === 'verification-link-sent')
                                <div class="small text-success mt-2">Un nouveau lien de verification a ete envoye.</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-12 d-flex align-items-center gap-3 flex-wrap">
            <button type="submit" class="btn btn-ceeac px-4">
                <i class="bi bi-floppy me-1"></i>Enregistrer les modifications
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success fw-semibold small">
                    <i class="bi bi-check-circle-fill me-1"></i>Profil mis a jour.
                </span>
            @endif
        </div>
    </form>
</div>
