<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use OwenIt\Auditing\Models\Audit;

class AuditController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(fn($request, $next) =>
                $request->user()->hasPermissionTo('view-audit')
                    ? $next($request)
                    : abort(403, 'Acces non autorise.')
            ),
        ];
    }

    public function index(Request $request)
    {
        $query = Audit::with('user')->orderByDesc('created_at');

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('model')) {
            $query->where('auditable_type', 'like', '%' . $request->model . '%');
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $audits = $query->paginate(50)->withQueryString();

        $events = ['created', 'updated', 'deleted', 'restored'];
        $models = Audit::select('auditable_type')
            ->distinct()
            ->orderBy('auditable_type')
            ->pluck('auditable_type')
            ->map(fn($type) => class_basename($type))
            ->unique()
            ->sort()
            ->values();

        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.audit.index', compact('audits', 'events', 'models', 'users'));
    }
}
