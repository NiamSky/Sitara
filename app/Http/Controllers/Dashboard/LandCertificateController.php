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
        Log::info('Starting store method for land certificate');
        Log::info('Form data received:', $request->all());

        try {
            // Ubah validasi di sini
            $rules = [
                'no_tanah' => 'required|string|unique:land_certificates,no_tanah',
                'person_id' => 'nullable|exists:persons,id',
                'class' => 'required|string|max:100',
                'pdf_file' => 'required|file|mimes:pdf|max:10240',
            ];

            // Tambahkan validasi name jika person_id kosong
            if (empty($request->input('person_id'))) {
                $rules['name'] = 'required|string|max:255';
            }

            $validated = $request->validate($rules);

            Log::info('Validation passed successfully');

            // Handle file upload
            if ($request->hasFile('pdf_file')) {
                Log::info('PDF file exists in request');

                // Get or create person
                if (!empty($request->input('person_id'))) {
                    // Use existing person if ID provided
                    $person = Person::findOrFail($request->input('person_id'));
                    Log::info('Using existing person with ID: ' . $person->id);
                } else {
                    // Create new person if only name provided
                    Log::info('Creating new person with name: ' . $request->input('name'));
                    $person = Person::firstOrCreate(['name' => $request->input('name')]);
                    Log::info('Person created/found with ID: ' . $person->id);
                }

                // Generate a unique filename
                $fileName = Str::slug($person->name) . '_' . time() . '.pdf';
                Log::info('Generated filename: ' . $fileName);

                // Store the file
                $path = $request->file('pdf_file')->storeAs('land_certificates', $fileName, 'public');
                Log::info('File stored at path: ' . $path);

                // Create the land certificate
                $landCertificateData = [
                    'no_tanah' => $validated['no_tanah'],
                    'person_id' => $person->id,
                    'class' => $validated['class'],
                    'pdf_path' => $path,
                ];

                Log::info('Creating land certificate with data:', $landCertificateData);

                $landCertificate = LandCertificate::create($landCertificateData);

                Log::info('Land certificate created successfully with ID: ' . $landCertificate->id);

                return redirect()->route('landcertificates.index')
                    ->with('success', 'Land Certificate created successfully.');
            } else {
                Log::warning('No PDF file in request');
                return back()->withInput()->with('error', 'Failed to upload file. No file detected in request.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed: ' . $e->getMessage());
            Log::error('Validation errors:', $e->errors());
            return back()->withErrors($e->validator)->withInput();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Model not found: ' . $e->getMessage());
            return back()->withInput()->with('error', 'The selected person does not exist.');
        } catch (\Exception $e) {
            Log::error('Unexpected error in store method: ' . $e->getMessage());
            Log::error('Exception stack trace: ' . $e->getTraceAsString());
            return back()->withInput()->with('error', 'An unexpected error occurred. Please try again.');
        }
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
    /**
     * Update the specified land certificate in storage.
     */
    public function update(Request $request, LandCertificate $landCertificate)
    {
        Log::info('Starting update method for land certificate ID: ' . $landCertificate->id);
        Log::info('Form data received:', $request->all());

        try {
            // Ubah validasi di sini
            $rules = [
                'no_tanah' => 'required|string|unique:land_certificates,no_tanah,' . $landCertificate->id,
                'person_id' => 'nullable|exists:persons,id',
                'class' => 'required|string|max:100',
                'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            ];

            // Tambahkan validasi name jika person_id kosong
            if (empty($request->input('person_id'))) {
                $rules['name'] = 'required|string|max:255';
            }

            $validated = $request->validate($rules);

            Log::info('Validation passed successfully');

            // Get or create person
            if (!empty($request->input('person_id'))) {
                // Use existing person if ID provided
                $person = Person::findOrFail($request->input('person_id'));
                Log::info('Using existing person with ID: ' . $person->id);
            } else {
                // Create new person if only name provided
                Log::info('Creating new person with name: ' . $request->input('name'));
                $person = Person::firstOrCreate(['name' => $request->input('name')]);
                Log::info('Person created/found with ID: ' . $person->id);
            }

            $data = [
                'no_tanah' => $validated['no_tanah'],
                'person_id' => $person->id,
                'class' => $validated['class'],
            ];

            // Handle file upload if a new file is provided
            if ($request->hasFile('pdf_file')) {
                Log::info('New PDF file provided in request');

                // Delete old file if exists
                if ($landCertificate->pdf_path && Storage::disk('public')->exists($landCertificate->pdf_path)) {
                    Storage::disk('public')->delete($landCertificate->pdf_path);
                    Log::info('Deleted old PDF file: ' . $landCertificate->pdf_path);
                }

                // Store new file with unique name
                $fileName = Str::slug($person->name) . '_' . time() . '.pdf';
                $path = $request->file('pdf_file')->storeAs('land_certificates', $fileName, 'public');
                $data['pdf_path'] = $path;
                Log::info('Stored new PDF file at: ' . $path);
            } else {
                Log::info('No new PDF file in request, keeping existing file');
            }

            Log::info('Updating land certificate with data:', $data);
            $landCertificate->update($data);
            Log::info('Land certificate updated successfully');

            return redirect()->route('landcertificates.index')
                ->with('success', 'Land Certificate updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed: ' . $e->getMessage());
            Log::error('Validation errors:', $e->errors());
            return back()->withErrors($e->validator)->withInput();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Model not found: ' . $e->getMessage());
            return back()->withInput()->with('error', 'The selected person does not exist.');
        } catch (\Exception $e) {
            Log::error('Unexpected error in update method: ' . $e->getMessage());
            Log::error('Exception stack trace: ' . $e->getTraceAsString());
            return back()->withInput()->with('error', 'An unexpected error occurred. Please try again.');
        }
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
