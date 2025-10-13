<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MongoDB\Product as MongoProduct;

class VehicleSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $results = collect();
        
        if (strlen($query) >= 2) {
            $results = MongoProduct::where(function($q) use ($query) {
                    $q->where('brand', 'like', "%{$query}%")
                      ->orWhere('model', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->orderBy('brand')
                ->orderBy('model')
                ->get();
        }
        
        return view('search.results', [
            'query' => $query,
            'results' => $results,
            'resultsCount' => $results->count()
        ]);
    }
}