<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RecipientController extends Controller
{
    public function index(){
        $recipients = User::where('role', '2')->get();
        return view('recipients.index', compact('recipients'));
    }
    public function edit(){
        $recipients = User::where('role', '2')->get();
        return view('recipients.edit', compact('recipients'));
    }
}
