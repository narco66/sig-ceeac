<x-app-layout>
    @php $title = 'Notifications'; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Notifications'],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-bell-fill me-2 text-ceeac"></i>Notifications
            </h1>
            <p class="sig-page-subtitle">Historique des alertes et transitions de workflow</p>
        </div>
        <div class="d-flex gap-2">
            @if($notifications->isNotEmpty())
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="btn-ceeac-outline">
                    <i class="bi bi-check2-all"></i> Tout marquer lu
                </button>
            </form>
            <form method="POST" action="{{ route('notifications.destroyAll') }}"
                  onsubmit="return confirm('Supprimer toutes les notifications ?')">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash"></i> Tout supprimer
                </button>
            </form>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-list-ul me-2 text-ceeac"></i>
                {{ $notifications->total() }} notification{{ $notifications->total() > 1 ? 's' : '' }}
            </h6>
        </div>

        @if($notifications->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-bell-slash fs-1 d-block mb-3 opacity-25"></i>
            <p class="mb-1 fw-semibold">Aucune notification</p>
            <p style="font-size:13px;">Les alertes de workflow apparaîtront ici.</p>
        </div>
        @else
        <div class="list-group list-group-flush">
            @foreach($notifications as $notif)
            @php $data = $notif->data; $isUnread = is_null($notif->read_at); @endphp
            <div class="list-group-item px-4 py-3 {{ $isUnread ? 'bg-primary bg-opacity-5 border-start border-primary border-3' : '' }}"
                 style="border-radius:0;">
                <div class="d-flex align-items-start gap-3">

                    {{-- Icône --}}
                    <div class="flex-shrink-0 mt-1">
                        <span class="badge bg-{{ $data['color'] ?? 'secondary' }}"
                              style="width:34px;height:34px;display:flex;align-items:center;justify-content:center;border-radius:50%;font-size:14px;">
                            <i class="bi {{ $data['icon'] ?? 'bi-bell' }}"></i>
                        </span>
                    </div>

                    {{-- Contenu --}}
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold" style="font-size:13px;{{ $isUnread ? 'color:var(--ceeac-blue-dark);' : '' }}">
                            {{ $data['message'] ?? '' }}
                        </div>
                        @if(!empty($data['comment']))
                        <div class="text-muted mt-1 fst-italic" style="font-size:12px;">
                            <i class="bi bi-chat-quote me-1"></i>« {{ $data['comment'] }} »
                        </div>
                        @endif
                        <div class="d-flex align-items-center gap-3 mt-1" style="font-size:11px;color:#9ca3af;">
                            <span title="{{ $notif->created_at->format('d/m/Y H:i:s') }}">
                                <i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}
                            </span>
                            @if(!empty($data['entity_type']))
                            <span>
                                <i class="bi bi-tag me-1"></i>
                                {{ match($data['entity_type']) {
                                    'layer'    => 'Couche SIG',
                                    'dataset'  => 'Dataset',
                                    'document' => 'Document',
                                    default    => ucfirst($data['entity_type']),
                                } }}
                            </span>
                            @endif
                            @if($isUnread)
                            <span class="badge bg-primary" style="font-size:9px;padding:2px 6px;">Non lu</span>
                            @endif
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex gap-2 flex-shrink-0">
                        @if(!empty($data['url']))
                        <a href="{{ $data['url'] }}" class="btn btn-sm btn-outline-primary" title="Voir la ressource">
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $notif->id) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        @if($notifications->hasPages())
        <div class="sig-card-body border-top pt-3">
            {{ $notifications->links() }}
        </div>
        @endif
        @endif
    </div>

</x-app-layout>
