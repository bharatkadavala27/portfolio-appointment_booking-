<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\MedicineCategory;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::with('category')->latest()->get(); // eager load category

          $medicineCategories = MedicineCategory::where('status', 'active')->get(); // fetch all categories for dropdowns

    return view('admin.medicines.index', compact('medicines', 'medicineCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:medicine_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:tablet,capsule,syrup,injection,ointment',
            'price' => 'required|numeric|min:0'
        ]);

        Medicine::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
            'price' => $request->price
        ]);

        return redirect('admin/medicines/index')->with('success', 'Medicine added successfully.');
    }

    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);

        return response()->json($medicine);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:tablet,capsule,syrup,injection,ointment',
            'category_id' => 'required|exists:medicine_categories,id',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
        ]);

        $medicine = Medicine::findOrFail($id);

        $medicine->update([
            'name' => $request->name,
            'type' => $request->type,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->back()->with('success', 'Medicine updated successfully.');
    }

    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->delete();

        return redirect()->back()->with('success', 'Medicine deleted successfully.');
    }
}
