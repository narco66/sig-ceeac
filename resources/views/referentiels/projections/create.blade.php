@php
    $title = 'Nouveau SRC';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'SRC', 'url' => route('referentiels.projections.index')],
        ['label' => 'Nouveau'],
    ];
    $projection = null;
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <h1 class="sig-page-title"><i class="bi bi-plus-circle me-2 text-ceeac"></i>Nouveau système de coordonnées</h1>
    </div>
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-crosshair me-2 text-ceeac"></i>Paramètres techniques</h6></div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('referentiels.projections.store') }}">
                        @csrf
                        @include('referentiels.projections._form')
                        <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('referentiels.projections.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn-ceeac"><i class="bi bi-check-lg me-1"></i>Créer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
