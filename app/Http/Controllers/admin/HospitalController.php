<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    public function edit()
    {
        // Get first hospital record, or create a blank one
        $hospital = Hospital::first();
        return view('admin.hospitals.edit', compact('hospital'));
    }
public function update(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'address' => 'required|string | max:500',
        'city' => 'required|string|max:100',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
    ]);

    $hospital = Hospital::first();

    if (!$hospital) {
        $hospital = new Hospital();
    }

    // Fill basic details
    $hospital->fill($request->except('logo'));

    // Handle logo upload
    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/hospitals'), $filename);

        // Delete old logo if exists
        if (!empty($hospital->logo) && file_exists(public_path('uploads/hospitals/' . $hospital->logo))) {
            unlink(public_path('uploads/hospitals/' . $hospital->logo));
        }

        $hospital->logo = $filename;
    }

    $hospital->save();

    return redirect()->back()->with('success', 'Hospital details updated successfully.');
}

public function removeLogo()
{
    $hospital = Hospital::first();

    if (!$hospital || empty($hospital->logo)) {
        return response()->json(['success' => false]);
    }

    $path = public_path('uploads/hospitals/' . $hospital->logo);

    if (file_exists($path)) {
        unlink($path);
    }

    $hospital->logo = null;
    $hospital->save();

    return response()->json(['success' => true]);
}


}
