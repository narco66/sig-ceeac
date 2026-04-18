<x-app-layout>
    @php $title = 'Importer un jeu de données'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Jeux de données', 'url' => route('datasets.index')],
        ['label' => 'Importer'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-plus-circle-fill me-2 text-ceeac"></i>Importer un jeu de données
            </h1>
            <p class="sig-page-subtitle">Renseignez les métadonnées du nouveau jeu de données</p>
        </div>
        <a href="{{ route('datasets.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('datasets.store') }}" enctype="multipart/form-data">
        @csrf
        @include('datasets._form', ['dataset' => null])
    </form>
</x-app-layout>
