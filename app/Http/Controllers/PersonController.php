<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    /**
     * API untuk auto-complete nama orang
     */
    public function search(Request $request)
    {
        $search = $request->input('term');
        
        $persons = Person::where('name', 'LIKE', "%{$search}%")
                        ->orderBy('name')
                        ->limit(10)
                        ->get(['id', 'name']);
        
        return response()->json($persons);
    }
}