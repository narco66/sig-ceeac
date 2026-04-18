<x-app-layout>
    @php $title = 'Modifier : ' . $dataset->title; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Jeux de données', 'url' => route('datasets.index')],
        ['label' => $dataset->title, 'url' => route('datasets.show', $dataset)],
        ['label' => 'Modifier'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-pencil-fill me-2 text-ceeac"></i>Modifier le jeu de données
            </h1>
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $dataset->code }}</p>
        </div>
        <a href="{{ route('datasets.show', $dataset) }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('datasets.update', $dataset) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('datasets._form', ['dataset' => $dataset])
    </form>
</x-app-layout>
