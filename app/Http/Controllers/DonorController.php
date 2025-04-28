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
    public function edit($id){
        $donor = User::findOrFail($id);
        return view('donors.edit', compact('donor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'contact_no' => 'required|string|max:15',
            'blood_group' => 'required|string|max:5',
            'gender' => 'required|string|max:10',
            'address' => 'required|string|max:255',
        ]);

        $donor = User::findOrFail($id);

        $donor->name = $request->name;
        $donor->dob = $request->dob;
        $donor->contact_no = $request->contact_no;
        $donor->blood_group = $request->blood_group;
        $donor->gender = $request->gender;
        $donor->address = $request->address;

        $donor->save();

        return redirect()->route('donor')->with('success', 'Donor updated successfully!');
    }

    public function destroy($id)
    {
        $donor = User::findOrFail($id);

        $donor->donor_status = 'inactive';
        $donor->save();

        return redirect()->route('donor')->with('success', 'Donor removed from the donor list.');
    }


}

