<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Country;
use App\Models\Organisation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Str;
use OwenIt\Auditing\Models\Audit;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(fn($request, $next) =>
                $request->user()->hasPermissionTo('manage-users')
                    ? $next($request)
                    : abort(403, 'Acces non autorise.')
            ),
        ];
    }

    public function index(Request $request)
    {
        $query = User::with(['organisation', 'country'])
            ->orderBy('name');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'ilike', "%{$s}%")
                    ->orWhere('email', 'ilike', "%{$s}%")
                    ->orWhere('job_title', 'ilike', "%{$s}%");
            });
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        if ($request->has('inactive') && $request->boolean('inactive')) {
            $query->where('is_active', false);
        } else {
            $query->where('is_active', true);
        }

        $users = $query->paginate(25)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        return view('admin.users.create', $this->formData());
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $role = $data['role'];
        $data['is_active'] = $request->boolean('is_active', true);
        unset($data['role'], $data['password_confirmation']);

        $generatedPassword = null;

        if (empty($data['password'])) {
            $generatedPassword = Str::password(16);
            $data['password'] = $generatedPassword;
        }

        $user = User::create($data);
        $user->syncRoles([$role]);

        $redirect = redirect()->route('admin.users.show', $user)
            ->with('success', "Utilisateur « {$user->name} » cree.");

        if ($generatedPassword !== null) {
            $redirect->with('generated_password', $generatedPassword);
        }

        return $redirect;
    }

    public function show(User $user)
    {
        $user->load(['organisation', 'country']);
        $audits = Audit::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return view('admin.users.show', compact('user', 'audits'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', array_merge(['user' => $user], $this->formData()));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();
        $role = $data['role'];
        unset($data['role'], $data['password_confirmation']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        $user->update($data);
        $user->syncRoles([$role]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', "Utilisateur « {$user->name} » mis a jour.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur « {$name} » supprime.");
    }

    public function toggleActive(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Impossible de desactiver votre propre compte.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        $label = $user->is_active ? 'active' : 'desactive';

        return back()->with('success', "Compte de « {$user->name} » {$label}.");
    }

    private function formData(): array
    {
        return [
            'roles' => Role::orderBy('name')->get(),
            'organisations' => Organisation::active()->orderBy('name')->get(),
            'countries' => Country::members()->orderBy('name')->get(),
            'languages' => ['fr' => 'Francais', 'en' => 'English', 'pt' => 'Portugues', 'ar' => 'Arabic'],
        ];
    }
}
