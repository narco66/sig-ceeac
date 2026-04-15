@php
    $title = 'Nouveau domaine thématique';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Domaines thématiques', 'url' => route('referentiels.thematiques.index')],
        ['label' => 'Nouveau'],
    ];
    $thematique = null;
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <h1 class="sig-page-title"><i class="bi bi-plus-circle me-2 text-ceeac"></i>Nouveau domaine thématique</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-tags me-2 text-ceeac"></i>Informations du domaine</h6>
                </div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('referentiels.thematiques.store') }}">
                        @csrf
                        @include('referentiels.thematiques._form')
                        <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('referentiels.thematiques.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn-ceeac">
                                <i class="bi bi-check-lg me-1"></i>Créer le domaine
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
