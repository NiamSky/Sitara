<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $persons = Person::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        })
            ->withCount('landCertificates')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.page.owner.index', compact('persons', 'search'));
    }

    /**
     * Show the form for creating a new person.
     */
    public function create()
    {
        return view('dashboard.page.owner.create');
    }

    /**
     * Store a newly created person in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Person::create([
            'name' => $validated['name'],
        ]);

        return redirect()->route('persons.index')
            ->with('success', 'Person created successfully.');
    }

    /**
     * Display the specified person.
     */
    public function show(Person $person)
    {
        $person->load('landCertificates');
        return view('dashboard.page.owner.show', compact('person'));
    }

    /**
     * Show the form for editing the specified person.
     */
    public function edit(Person $person)
    {
        return view('dashboard.page.owner.edit', compact('person'));
    }

    /**
     * Update the specified person in storage.
     */
    public function update(Request $request, Person $person)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $person->update([
            'name' => $validated['name'],
        ]);

        return redirect()->route('persons.index')
            ->with('success', 'Person updated successfully.');
    }

    /**
     * Remove the specified person from storage.
     */
    public function destroy(Person $person)
    {
        // Delete all related land certificates
        $person->landCertificates()->delete();

        // Then delete the person
        $person->delete();

        return redirect()->route('persons.index')
            ->with('success', 'Person and all related land certificates deleted successfully.');
    }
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
