@php
    $title = 'Nouvelle catégorie';
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Catégories', 'url' => route('referentiels.categories.index')],
        ['label' => 'Nouvelle'],
    ];
    $category = null;
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <h1 class="sig-page-title"><i class="bi bi-folder-plus me-2 text-ceeac"></i>Nouvelle catégorie</h1>
    </div>
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-folder me-2 text-ceeac"></i>Informations</h6></div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('referentiels.categories.store') }}">
                        @csrf
                        @include('referentiels.categories._form')
                        <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('referentiels.categories.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn-ceeac"><i class="bi bi-check-lg me-1"></i>Créer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
