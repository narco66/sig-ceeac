<x-app-layout>
    @php $title = 'Ajouter un document'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Documents', 'url' => route('documents.index')],
        ['label' => 'Ajouter'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-file-earmark-plus-fill me-2 text-ceeac"></i>Ajouter un document
            </h1>
            <p class="sig-page-subtitle">Bibliothèque documentaire CEEAC</p>
        </div>
        <a href="{{ route('documents.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @csrf
        @include('documents._form', ['document' => null])
    </form>
</x-app-layout>
