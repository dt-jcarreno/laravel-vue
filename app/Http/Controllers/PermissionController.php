<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(): Response
    {
        $users = User::with('permissions')->get()->map(fn(User $user) => [
            'id'          => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'permissions' => $user->permissions->pluck('name'),
        ]);

        $permissions = Permission::pluck('name');

        return Inertia::render('permissions/Index', [
            'users'       => $users,
            'permissions' => $permissions,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'permissions'   => 'array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        $user->syncPermissions($validated['permissions'] ?? []);

        return back();
    }
}
