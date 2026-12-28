<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with(['permissions' => fn ($query) => $query->where('key', '!=', 'dashboard')])
            ->orderBy('name')
            ->get();

        return view('permissions.index', compact('users'));
    }

    public function edit(User $user): View
    {
        $modules = Permission::query()
            ->where('key', '!=', 'dashboard')
            ->orderBy('id')
            ->get();
        $assignedPermissions = $user->permissions()->get()->keyBy('id');
        $moduleStates = $modules->mapWithKeys(function (Permission $module) use ($assignedPermissions): array {
            $permission = $assignedPermissions->get($module->id);

            return [$module->id => [
                'enabled' => $permission !== null,
                'can_read' => (bool) ($permission?->pivot->can_read ?? false),
                'can_edit' => (bool) ($permission?->pivot->can_edit ?? false),
                'can_delete' => (bool) ($permission?->pivot->can_delete ?? false),
            ]];
        });

        return view('permissions.edit', compact('user', 'modules', 'moduleStates'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role === 'admin', 403, 'Admin module access cannot be changed.');

        $validated = $request->validate([
            'modules' => ['nullable', 'array'],
            'modules.*.id' => ['required', 'integer', 'distinct', 'exists:permissions,id'],
            'modules.*.enabled' => ['nullable', 'boolean'],
            'modules.*.can_read' => ['nullable', 'boolean'],
            'modules.*.can_edit' => ['nullable', 'boolean'],
            'modules.*.can_delete' => ['nullable', 'boolean'],
        ]);

        $syncData = [];
        $editablePermissions = Permission::query()
            ->where('key', '!=', 'dashboard')
            ->whereIn('id', collect($validated['modules'] ?? [])->pluck('id'))
            ->pluck('key', 'id');

        foreach ($validated['modules'] ?? [] as $module) {
            if (! $editablePermissions->has($module['id'])) {
                continue;
            }

            if (! filter_var($module['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                continue;
            }

            $syncData[$module['id']] = [
                'can_read' => filter_var($module['can_read'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'can_edit' => filter_var($module['can_edit'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'can_delete' => filter_var($module['can_delete'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }

        $user->permissions()->sync($syncData);

        return redirect()->route('permissions.index')->with('success', 'Permissions updated for '.$user->name.'.');
    }
}
