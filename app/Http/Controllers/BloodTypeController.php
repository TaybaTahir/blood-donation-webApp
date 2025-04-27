<?php

namespace App\Http\Controllers;

use App\Models\BloodType;

class BloodTypeController extends Controller
{
    public function index()
    {
        $bloodTypes = BloodType::all();
        return view('blood_types.index', compact('bloodTypes'));
    }
}
