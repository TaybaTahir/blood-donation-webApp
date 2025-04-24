<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
// View all roles and permissions
    public function index()
    {
        $roles = Role::all();
        $permissions = Permission::all();

        return view('roles', compact('roles', 'permissions'));
    }

// Update permissions for multiple roles
    public function updatePermissions(Request $request)
    {
        foreach ($request->permissions ?? [] as $roleId => $permissionNames) {
            $role = Role::find($roleId);
            if ($role) {
                $role->syncPermissions($permissionNames);
            }
        }

        return redirect()->back()->with('success', 'Permissions updated successfully.');
    }
}
