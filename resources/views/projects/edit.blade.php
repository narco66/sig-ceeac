<x-app-layout>
    @php $title = 'Modifier : ' . $project->title; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Projets', 'url' => route('projects.index')],
        ['label' => Str::limit($project->title, 40), 'url' => route('projects.show', $project)],
        ['label' => 'Modifier'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title"><i class="bi bi-pencil-fill me-2 text-ceeac"></i>Modifier le projet</h1>
            <p class="sig-page-subtitle" style="font-family:monospace;">{{ $project->code }}</p>
        </div>
        <a href="{{ route('projects.show', $project) }}" class="btn-ceeac-outline">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf @method('PUT')
        @include('projects._form', ['project' => $project])
    </form>
</x-app-layout>
