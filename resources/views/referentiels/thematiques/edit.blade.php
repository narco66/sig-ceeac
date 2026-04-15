@php
    $title = 'Modifier — ' . $thematique->name;
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Domaines thématiques', 'url' => route('referentiels.thematiques.index')],
        ['label' => $thematique->name, 'url' => route('referentiels.thematiques.show', $thematique)],
        ['label' => 'Modifier'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <h1 class="sig-page-title"><i class="bi bi-pencil me-2 text-ceeac"></i>Modifier : {{ $thematique->name }}</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="sig-card">
                <div class="sig-card-header">
                    <h6 class="sig-card-title"><i class="bi bi-tags me-2 text-ceeac"></i>Informations du domaine</h6>
                </div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('referentiels.thematiques.update', $thematique) }}">
                        @csrf @method('PUT')
                        @include('referentiels.thematiques._form')
                        <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('referentiels.thematiques.show', $thematique) }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn-ceeac">
                                <i class="bi bi-check-lg me-1"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
