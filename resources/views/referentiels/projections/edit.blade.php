@php
    $title = 'Modifier — ' . $projection->name;
    $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'SRC', 'url' => route('referentiels.projections.index')],
        ['label' => $projection->name, 'url' => route('referentiels.projections.show', $projection)],
        ['label' => 'Modifier'],
    ];
@endphp

<x-app-layout>
    <div class="sig-page-header">
        <h1 class="sig-page-title"><i class="bi bi-pencil me-2 text-ceeac"></i>Modifier : {{ $projection->name }}</h1>
    </div>
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="sig-card">
                <div class="sig-card-header"><h6 class="sig-card-title"><i class="bi bi-crosshair me-2 text-ceeac"></i>Paramètres techniques</h6></div>
                <div class="sig-card-body">
                    <form method="POST" action="{{ route('referentiels.projections.update', $projection) }}">
                        @csrf @method('PUT')
                        @include('referentiels.projections._form')
                        <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('referentiels.projections.show', $projection) }}" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit" class="btn-ceeac"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
