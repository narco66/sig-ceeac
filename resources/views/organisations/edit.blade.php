<x-app-layout>
    @php $title = 'Modifier : ' . $organisation->name; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Organisations', 'url' => route('organisations.index')],
        ['label' => $organisation->name, 'url' => route('organisations.show', $organisation)],
        ['label' => 'Modifier'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-pencil-fill me-2 text-ceeac"></i>Modifier l'organisation</h1>
            <p class="sig-page-subtitle">{{ $organisation->display_name }}</p>
        </div>
        <a href="{{ route('organisations.show', $organisation) }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('organisations.update', $organisation) }}">
        @csrf @method('PUT')
        @include('organisations._form', ['organisation' => $organisation])
    </form>
</x-app-layout>
