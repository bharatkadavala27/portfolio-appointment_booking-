<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MedicineCategory;

class MedicineCategoryController extends Controller
{
    public function index()
    {
        $medicineCategories = MedicineCategory::all();
        return view('admin.medicine_categories.index', compact('medicineCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:medicine_categories,name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        \App\Models\MedicineCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('admin/medicine-categories/index')->with('success', 'Medicine category added successfully.');
    }

    public function edit($id)
    {
        $medicineCategory = MedicineCategory::find($id);

        if (!$medicineCategory) {
            return response()->json(['message' => 'Medicine Category not found.'], 404);
        }

        return response()->json([
            'id' => $medicineCategory->id,
            'name' => $medicineCategory->name,
            'description' => $medicineCategory->description,
            'status' => $medicineCategory->status,
        ]);
    }

    public function update(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        // Find the medicine category
        $medicineCategory = MedicineCategory::find($id);

        if (!$medicineCategory) {
            return redirect()->back()->with('error', 'Medicine category not found.');
        }

        // Update fields
        $medicineCategory->name = $request->name;
        $medicineCategory->description = $request->description;
        $medicineCategory->status = $request->status;
        $medicineCategory->save();

        return redirect()->back()->with('success', 'Medicine category updated successfully.');

    }

    public function destroy($id)
    {
        $medicineCategory = MedicineCategory::find($id);

        if (!$medicineCategory) {
            return redirect()->back()->with('error', 'Medicine Category not found.');
        }

        $medicineCategory->delete();

        return redirect()->back()->with('success', 'Medicine Category deleted successfully.');
    }

}
