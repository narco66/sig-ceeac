<x-app-layout>
    @php $title = 'Nouveau projet'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Projets', 'url' => route('projects.index')],
        ['label' => 'Nouveau'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-plus-circle-fill me-2 text-ceeac"></i>Nouveau projet</h1>
        </div>
        <a href="{{ route('projects.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        @include('projects._form', ['project' => null])
    </form>
</x-app-layout>
