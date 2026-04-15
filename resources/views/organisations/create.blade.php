<x-app-layout>
    @php $title = 'Nouvelle organisation'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Organisations', 'url' => route('organisations.index')],
        ['label' => 'Nouvelle'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-plus-circle-fill me-2 text-ceeac"></i>Nouvelle organisation</h1>
        </div>
        <a href="{{ route('organisations.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('organisations.store') }}">
        @csrf
        @include('organisations._form', ['organisation' => null])
    </form>
</x-app-layout>
