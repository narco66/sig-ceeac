<x-app-layout>
    @php $title = 'Modifier : ' . $user->name; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Utilisateurs', 'url' => route('admin.users.index')],
        ['label' => $user->name, 'url' => route('admin.users.show', $user)],
        ['label' => 'Modifier'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-pencil-fill me-2 text-ceeac"></i>Modifier l'utilisateur
            </h1>
            <p class="sig-page-subtitle">{{ $user->email }}</p>
        </div>
        <a href="{{ route('admin.users.show', $user) }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf @method('PUT')
        @include('admin.users._form', ['user' => $user])
    </form>
</x-app-layout>
