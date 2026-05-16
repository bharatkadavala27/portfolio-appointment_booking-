<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medicine;

class MedicineFieldController extends Controller
{
    // Suggestion endpoint for any field in medicines table
    public function suggestions(Request $request)
    {
        $field = $request->get('field');
        $query = $request->get('query');
        if (!in_array($field, ['name', 'dosage', 'days', 'instruction'])) {
            return response()->json([]);
        }
        $suggestions = Medicine::where($field, 'like', "%$query%")
            ->distinct()
            ->pluck($field)
            ->filter()
            ->values();
        return response()->json($suggestions);
    }
}
