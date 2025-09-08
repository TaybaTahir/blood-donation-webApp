<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class switchRoleController extends Controller
{
    public function switch(Request $request)
    {
        $user = Auth::user();

        if ($user->role == 0) {
            return back()->with('error', 'Admin cannot switch role.');
        }

        if ($user->role == 1) {
            $user->role = 2;
        } elseif ($user->role == 2) {
            $user->role = 1;
        }

        $user->save();

        if (method_exists($user, 'syncRoles')) {
            if ($user->role == 1) {
                $user->syncRoles(['Donor']);
            } else {
                $user->syncRoles(['Recipient']);
            }
        }

        return back()->with('success', 'Role switched successfully.');
    }
}
