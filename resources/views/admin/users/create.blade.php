<x-app-layout>
    @php $title = 'Nouvel utilisateur'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Utilisateurs', 'url' => route('admin.users.index')],
        ['label' => 'Nouveau'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-person-plus-fill me-2 text-ceeac"></i>Nouvel utilisateur
            </h1>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        @include('admin.users._form', ['user' => null])
    </form>
</x-app-layout>
