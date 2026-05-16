<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MedicineSuggestion;

class MedicineSuggestionController extends Controller
{
    // Fetch suggestions for a given field and query
    public function suggestions(Request $request)
    {
        $field = $request->get('field');
        $query = $request->get('query');
        if (!in_array($field, ['medicine_name', 'dosage', 'duration', 'instruction'])) {
            return response()->json([]);
        }
        $suggestions = MedicineSuggestion::where($field, 'like', "%$query%")
            ->distinct()
            ->pluck($field)
            ->filter()
            ->values();
        return response()->json($suggestions);
    }
}
