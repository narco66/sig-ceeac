<x-app-layout>
    @php $title = 'Mon profil'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Mon profil'],
    ]; @endphp

    @push('styles')
    <style>
        .profile-shell {
            max-width: 1120px;
            margin: 0 auto;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(320px, 0.7fr);
            gap: 1.5rem;
        }

        .profile-panel {
            border: 1px solid rgba(12, 62, 92, 0.08);
            border-radius: 22px;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.98), rgba(246,250,252,0.98));
            box-shadow: 0 18px 44px rgba(12, 62, 92, 0.08);
            overflow: hidden;
        }

        .profile-panel-header {
            padding: 1.25rem 1.5rem 0.5rem;
        }

        .profile-panel-body {
            padding: 1rem 1.5rem 1.5rem;
        }

        .profile-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 1.75rem;
            color: #fff;
            background:
                radial-gradient(circle at top right, rgba(255,255,255,0.22), transparent 30%),
                linear-gradient(135deg, #0d5c78 0%, #1c8f7f 55%, #d7a33d 130%);
            box-shadow: 0 22px 48px rgba(8, 62, 92, 0.18);
        }

        .profile-hero::after {
            content: "";
            position: absolute;
            inset: auto -40px -70px auto;
            width: 220px;
            height: 220px;
            border-radius: 999px;
            background: rgba(255,255,255,0.12);
        }

        .profile-avatar {
            width: 74px;
            height: 74px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.2);
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .profile-stat {
            border-radius: 18px;
            padding: 1rem 1.1rem;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.12);
        }

        .profile-stat-label {
            display: block;
            font-size: 0.8rem;
            opacity: 0.82;
            margin-bottom: 0.25rem;
        }

        .profile-stat-value {
            font-size: 1rem;
            font-weight: 700;
        }

        .profile-muted {
            color: #6c7a86;
        }

        .profile-danger {
            background: linear-gradient(180deg, #fff, #fff7f6);
            border: 1px solid rgba(179, 52, 32, 0.14);
        }

        @media (max-width: 991.98px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @endpush

    <div class="profile-shell">
        <div class="sig-page-header">
            <div>
                <h1 class="sig-page-title">
                    <i class="bi bi-person-vcard-fill me-2 text-ceeac"></i>Mon profil
                </h1>
                <p class="sig-page-subtitle">Gerez vos informations personnelles, votre mot de passe et la securite de votre compte.</p>
            </div>
        </div>

        <div class="profile-grid">
            <div class="d-flex flex-column gap-4">
                <div class="profile-panel">
                    <div class="profile-panel-header">
                        <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                            <div>
                                <h2 class="h4 mb-1">Informations du compte</h2>
                                <p class="profile-muted mb-0">Mettez a jour votre nom et votre adresse email utilisee pour vous connecter.</p>
                            </div>
                            <span class="badge text-bg-light border">Compte actif</span>
                        </div>
                    </div>
                    <div class="profile-panel-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="profile-panel">
                    <div class="profile-panel-header">
                        <h2 class="h4 mb-1">Mot de passe</h2>
                        <p class="profile-muted mb-0">Choisissez un mot de passe robuste pour proteger l'acces a votre espace.</p>
                    </div>
                    <div class="profile-panel-body">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column gap-4">
                <section class="profile-hero">
                    <div class="position-relative" style="z-index:1;">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="profile-avatar">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 2)) }}
                            </div>
                            <div>
                                <div class="small text-white-50 text-uppercase fw-semibold">Espace personnel</div>
                                <h2 class="h3 mb-1">{{ $user->name }}</h2>
                                <div class="opacity-75">{{ $user->email }}</div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="profile-stat">
                                    <span class="profile-stat-label">Role principal</span>
                                    <span class="profile-stat-value">{{ $user->getRoleNames()->first() ?? 'Utilisateur' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-stat">
                                    <span class="profile-stat-label">Email verifie</span>
                                    <span class="profile-stat-value">{{ $user->hasVerifiedEmail() ? 'Oui' : 'En attente' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="profile-stat">
                                    <span class="profile-stat-label">Compte cree le</span>
                                    <span class="profile-stat-value">{{ optional($user->created_at)->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="profile-panel profile-danger">
                    <div class="profile-panel-header">
                        <h2 class="h4 mb-1 text-danger">Zone sensible</h2>
                        <p class="mb-0 profile-muted">La suppression du compte est definitive. Cette action effacera vos acces et vos donnees associees.</p>
                    </div>
                    <div class="profile-panel-body">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
