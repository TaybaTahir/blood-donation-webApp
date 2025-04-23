<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all(); // eager load to prevent N+1
        $permissions = Permission::all();

        return view('roles', compact('roles', 'permissions'));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        // Validate input (optional)
         $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        // Sync permissions
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->back()->with('success', 'Permissions updated successfully for role: ' . $role->name);
    }
}
