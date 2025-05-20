<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\LandCertificate;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class LandCertificateController extends Controller
{
    /**
     * Display a listing of the land certificates.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $landCertificates = LandCertificate::with('person')
            ->when($search, function ($query, $search) {
                $query->where('no_tanah', 'like', "%{$search}%")
                    ->orWhere('class', 'like', "%{$search}%")
                    ->orWhereHas('person', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.page.document.land.index', compact('landCertificates', 'search'));
    }

    /**
     * Show the form for creating a new land certificate.
     */
    public function create()
    {
        // Get all persons for dropdown
        $persons = Person::orderBy('name')->get();

        return view('dashboard.page.document.land.create', compact('persons'));
    }

    /**
     * Store a newly created land certificate in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_tanah' => 'required|string|unique:land_certificates,no_tanah',
            'name' => 'required|string|max:255',
            'person_id' => 'nullable|exists:persons,id',
            'class' => 'required|string|max:100',
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        // Handle file upload
        if ($request->hasFile('pdf_file')) {
            // Get or create person
            if (!empty($request->input('person_id'))) {
                // Use existing person if ID provided
                $person = Person::findOrFail($request->input('person_id'));
            } else {
                // Create new person if only name provided
                $person = Person::firstOrCreate(['name' => $validated['name']]);
            }

            $path = $request->file('pdf_file')->store('land_certificates', 'public');

            LandCertificate::create([
                'no_tanah' => $validated['no_tanah'],
                'person_id' => $person->id,
                'class' => $validated['class'],
                'pdf_path' => $path,
            ]);

            return redirect()->route('landcertificates.index')
                ->with('success', 'Land Certificate created successfully.');
        }

        return back()->withInput()->with('error', 'Failed to upload file.');
    }

    /**
     * Display the specified land certificate.
     */
    public function show(LandCertificate $landCertificate)
    {
        $landCertificate->load('person');
        return view('dashboard.page.document.land.show', compact('landCertificate'));
    }

    /**
     * Show the form for editing the specified land certificate.
     */
    public function edit(LandCertificate $landCertificate)
    {
        $landCertificate->load('person');

        // Get all persons for dropdown
        $persons = Person::orderBy('name')->get();

        return view('dashboard.page.document.land.edit', compact('landCertificate', 'persons'));
    }

    /**
     * Update the specified land certificate in storage.
     */
    public function update(Request $request, LandCertificate $landCertificate)
    {
        $validated = $request->validate([
            'no_tanah' => 'required|string|unique:land_certificates,no_tanah,' . $landCertificate->id,
            'name' => 'required|string|max:255',
            'person_id' => 'nullable|exists:persons,id',
            'class' => 'required|string|max:100',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        // Get or create person
        if (!empty($request->input('person_id'))) {
            // Use existing person if ID provided
            $person = Person::findOrFail($request->input('person_id'));
        } else {
            // Create new person if only name provided
            $person = Person::firstOrCreate(['name' => $validated['name']]);
        }

        $data = [
            'no_tanah' => $validated['no_tanah'],
            'person_id' => $person->id,
            'class' => $validated['class'],
        ];

        // Handle file upload if a new file is provided
        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            if ($landCertificate->pdf_path && Storage::disk('public')->exists($landCertificate->pdf_path)) {
                Storage::disk('public')->delete($landCertificate->pdf_path);
            }

            // Store new file with unique name
            $fileName = Str::slug($person->name) . '_' . time() . '.pdf';
            $path = $request->file('pdf_file')->storeAs('land_certificates', $fileName, 'public');
            $data['pdf_path'] = $path;
        }

        $landCertificate->update($data);

        return redirect()->route('landcertificates.index')
            ->with('success', 'Land Certificate updated successfully.');
    }

    /**
     * Remove the specified land certificate from storage.
     */
    public function destroy(LandCertificate $landCertificate)
    {
        // Delete file
        if (Storage::disk('public')->exists($landCertificate->pdf_path)) {
            Storage::disk('public')->delete($landCertificate->pdf_path);
        }

        $landCertificate->delete();

        return redirect()->route('landcertificates.index')
            ->with('success', 'Land Certificate deleted successfully.');
    }

    /**
     * Download the PDF file.
     */
    public function downloadPdf(LandCertificate $landCertificate)
    {
        if ($landCertificate && !empty($landCertificate->pdf_path) && Storage::disk('public')->exists($landCertificate->pdf_path)) {
            $filePath = Storage::disk('public')->path($landCertificate->pdf_path);
            $fileName = $landCertificate->person->name . '_' . $landCertificate->no_tanah . '.pdf';

            return response()->download($filePath, $fileName);
        }

        return back()->with('error', 'File not found.');
    }

    /**
     * Search for a land certificate.
     */
    public function search(Request $request)
    {
        $personId = $request->input('personId');
        $name = $request->input('name');

        if ($personId) {
            // Cari berdasarkan ID person
            $certificate = LandCertificate::with('person')
                ->whereHas('person', function ($query) use ($personId) {
                    $query->where('id', $personId);
                })
                ->first();
        } elseif ($name) {
            // Cari berdasarkan nama person
            $certificate = LandCertificate::with('person')
                ->whereHas('person', function ($query) use ($name) {
                    $query->where('name', 'like', "%{$name}%");
                })
                ->first();
        } else {
            // Tidak ada parameter pencarian
            return view('index');
        }

        if (!$certificate) {
            return view('index', ['name' => $name ?? '', 'not_found' => true]);
        }

        return view('index', compact('certificate'));
    }

    /**
     * API endpoint for name autocomplete
     */
    public function autocomplete(Request $request)
    {
        $term = $request->input('term');

        // Debug di log
        Log::info('Autocomplete called with term: ' . $term);

        $persons = Person::where('name', 'like', "%{$term}%")
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        // Log hasil pencarian
        Log::info('Found ' . $persons->count() . ' persons');

        return response()->json($persons);
    }
}
