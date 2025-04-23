<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function index(){
        $donors = User::where('role', '1')->get();
        return view('donors.index', compact('donors'));
    }
    public function edit(){
        $donors = User::where('role', '1')->get();
        return view('donors.edit', compact('donors'));
    }

}

