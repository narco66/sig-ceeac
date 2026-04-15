<x-app-layout>
    @php $title = "Journal d'audit"; @endphp
    @php $breadcrumbs = [
        ['label' => 'Tableau de bord', 'url' => route('dashboard')],
        ['label' => 'Administration'],
        ['label' => "Journal d'audit"],
    ]; @endphp

    <div class="sig-page-header">
        <div>
            <h1 class="sig-page-title">
                <i class="bi bi-journal-text me-2 text-ceeac"></i>Journal d'audit
            </h1>
            <p class="sig-page-subtitle">Traçabilité complète des actions sur la plateforme</p>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="sig-card mb-4">
        <div class="sig-card-body">
            <form method="GET" action="{{ route('admin.audit.index') }}" class="row g-2 align-items-end">
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Événement</label>
                    <select name="event" class="form-select">
                        <option value="">Tous</option>
                        @foreach($events as $ev)
                        <option value="{{ $ev }}" @selected(request('event') === $ev)>{{ ucfirst($ev) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Modèle</label>
                    <select name="model" class="form-select">
                        <option value="">Tous</option>
                        @foreach($models as $m)
                        <option value="{{ $m }}" @selected(request('model') === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Utilisateur</label>
                    <select name="user_id" class="form-select">
                        <option value="">Tous</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Du</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">Au</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-ceeac w-100">
                        <i class="bi bi-funnel-fill"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Journal --}}
    <div class="sig-card">
        <div class="sig-card-header">
            <h6 class="sig-card-title">
                <i class="bi bi-list-ul me-2 text-ceeac"></i>
                {{ $audits->total() }} événement{{ $audits->total() > 1 ? 's' : '' }}
            </h6>
            <span class="text-muted" style="font-size:12px;">Page {{ $audits->currentPage() }}/{{ $audits->lastPage() }}</span>
        </div>

        @if($audits->isEmpty())
        <div class="sig-card-body text-center py-5 text-muted">
            <i class="bi bi-journal-x fs-1 d-block mb-3 opacity-25"></i>
            <p class="fw-semibold mb-0">Aucun événement trouvé</p>
        </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                <thead style="background:#f8fafc;font-size:11.5px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">
                    <tr>
                        <th class="ps-4">Date / Heure</th>
                        <th>Événement</th>
                        <th>Utilisateur</th>
                        <th>Modèle</th>
                        <th>ID</th>
                        <th class="pe-4">Modifications</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($audits as $audit)
                    @php
                    $eventColor = match($audit->event) {
                        'created'  => 'success',
                        'updated'  => 'primary',
                        'deleted'  => 'danger',
                        'restored' => 'warning',
                        default    => 'secondary'
                    };
                    $eventIcon = match($audit->event) {
                        'created'  => 'bi-plus-circle',
                        'updated'  => 'bi-pencil-square',
                        'deleted'  => 'bi-trash',
                        'restored' => 'bi-arrow-counterclockwise',
                        default    => 'bi-activity'
                    };
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted" style="white-space:nowrap;">
                            {{ $audit->created_at->format('d/m/Y') }}<br>
                            <span style="font-size:11px;">{{ $audit->created_at->format('H:i:s') }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $eventColor }}">
                                <i class="bi {{ $eventIcon }} me-1"></i>{{ $audit->event }}
                            </span>
                        </td>
                        <td>
                            @if($audit->user)
                            <a href="{{ route('admin.users.show', $audit->user) }}" class="text-decoration-none">
                                {{ $audit->user->name }}
                            </a>
                            @elseif($audit->user_id)
                            <span class="text-muted">#{{ $audit->user_id }}</span>
                            @else
                            <span class="text-muted">Système</span>
                            @endif
                        </td>
                        <td>
                            <code style="font-size:11px;">{{ class_basename($audit->auditable_type) }}</code>
                        </td>
                        <td class="text-muted">#{{ $audit->auditable_id }}</td>
                        <td class="pe-4">
                            @if($audit->event === 'updated' && $audit->old_values && $audit->new_values)
                            <div x-data="{ open: false }">
                                <button @click="open = !open"
                                        class="btn btn-sm btn-outline-secondary" style="font-size:11px;">
                                    <i class="bi bi-eye"></i> Diff
                                </button>
                                <div x-show="open" x-cloak class="mt-2 p-2 bg-light rounded border" style="font-size:11px;max-width:400px;">
                                    @foreach($audit->new_values as $field => $new)
                                    @php $old = $audit->old_values[$field] ?? '—'; @endphp
                                    <div class="mb-1">
                                        <strong class="text-muted">{{ $field }}:</strong>
                                        <span class="text-danger text-decoration-line-through">{{ Str::limit((string)$old, 30) }}</span>
                                        →
                                        <span class="text-success">{{ Str::limit((string)$new, 30) }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @elseif($audit->event === 'created' && $audit->new_values)
                            <span class="text-muted" style="font-size:11px;">
                                {{ count($audit->new_values) }} champ(s)
                            </span>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($audits->hasPages())
        <div class="sig-card-body border-top pt-3">{{ $audits->links() }}</div>
        @endif
        @endif
    </div>
</x-app-layout>
