<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(fn($request, $next) =>
                $request->user()->hasPermissionTo('manage-roles')
                    ? $next($request)
                    : abort(403, 'Acces non autorise.')
            ),
        ];
    }

    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])->orderBy('name')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function show(Role $role)
    {
        $role->load('permissions');
        $users = User::role($role->name)->with('organisation')->orderBy('name')->get();

        // Grouper les permissions par prefixe (view, create, edit...)
        $permsByGroup = $role->permissions->groupBy(function ($perm) {
            $parts = explode('-', $perm->name);

            return $parts[count($parts) - 1];
        })->sortKeys();

        return view('admin.roles.show', compact('role', 'users', 'permsByGroup'));
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'super-admin') {
            return back()->with('error', 'Le role super-admin ne peut pas etre modifie.');
        }

        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->syncPermissions($request->input('permissions', []));

        return back()->with('success', "Permissions du role « {$role->name} » mises a jour.");
    }
}
