<x-app-layout>
    @php $title = 'Modifier : ' . Str::limit($document->title, 50); @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Documents', 'url' => route('documents.index')],
        ['label' => Str::limit($document->title, 40), 'url' => route('documents.show', $document)],
        ['label' => 'Modifier'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-pencil-fill me-2 text-ceeac"></i>Modifier le document
            </h1>
            @if($document->reference)
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $document->reference }}</p>
            @endif
        </div>
        <a href="{{ route('documents.show', $document) }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('documents._form', ['document' => $document])
    </form>
</x-app-layout>
