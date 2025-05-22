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
        Log::info('Memulai proses penyimpanan sertifikat tanah');
        Log::info('Data formulir diterima:', $request->all());

        try {
            $rules = [
                'no_tanah' => 'required|string|unique:land_certificates,no_tanah',
                'person_id' => 'nullable|exists:persons,id',
                'class' => 'required|string|max:100',
                'pdf_file' => 'required|file|mimes:pdf|max:10240',
            ];

            if (empty($request->input('person_id'))) {
                $rules['name'] = 'required|string|max:255';
            }

            $validated = $request->validate($rules);

            Log::info('Validasi berhasil');

            if ($request->hasFile('pdf_file')) {
                Log::info('File PDF ditemukan dalam request');

                if (!empty($request->input('person_id'))) {
                    $person = Person::findOrFail($request->input('person_id'));
                    Log::info('Menggunakan data pemilik yang sudah ada dengan ID: ' . $person->id);
                } else {
                    Log::info('Membuat data pemilik baru dengan nama: ' . $request->input('name'));
                    $person = Person::firstOrCreate(['name' => $request->input('name')]);
                    Log::info('Data pemilik dibuat/ditemukan dengan ID: ' . $person->id);
                }

                $fileName = Str::slug($person->name) . '_' . time() . '.pdf';
                Log::info('Nama file yang dibuat: ' . $fileName);

                $path = $request->file('pdf_file')->storeAs('land_certificates', $fileName, 'public');
                Log::info('File disimpan di: ' . $path);

                $landCertificateData = [
                    'no_tanah' => $validated['no_tanah'],
                    'person_id' => $person->id,
                    'class' => $validated['class'],
                    'pdf_path' => $path,
                ];

                Log::info('Membuat sertifikat tanah dengan data:', $landCertificateData);

                $landCertificate = LandCertificate::create($landCertificateData);

                Log::info('Sertifikat tanah berhasil dibuat dengan ID: ' . $landCertificate->id);

                return redirect()->route('landcertificates.index')
                    ->with('success', 'Sertifikat tanah berhasil ditambahkan.');
            } else {
                Log::warning('Tidak ada file PDF dalam request');
                return back()->withInput()->with('error', 'Gagal mengunggah file. File PDF tidak ditemukan.');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validasi gagal: ' . $e->getMessage());
            Log::error('Error validasi:', $e->errors());
            return back()->withErrors($e->validator)->withInput();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Model tidak ditemukan: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Data pemilik yang dipilih tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Error tidak terduga dalam method store: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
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
        Log::info('Memulai proses update sertifikat tanah ID: ' . $landCertificate->id);
        Log::info('Data formulir diterima:', $request->all());

        try {
            $rules = [
                'no_tanah' => 'required|string|unique:land_certificates,no_tanah,' . $landCertificate->id,
                'person_id' => 'nullable|exists:persons,id',
                'class' => 'required|string|max:100',
                'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            ];

            if (empty($request->input('person_id'))) {
                $rules['name'] = 'required|string|max:255';
            }

            $validated = $request->validate($rules);

            Log::info('Validasi berhasil');

            if (!empty($request->input('person_id'))) {
                $person = Person::findOrFail($request->input('person_id'));
                Log::info('Menggunakan data pemilik yang sudah ada dengan ID: ' . $person->id);
            } else {
                Log::info('Membuat data pemilik baru dengan nama: ' . $request->input('name'));
                $person = Person::firstOrCreate(['name' => $request->input('name')]);
                Log::info('Data pemilik dibuat/ditemukan dengan ID: ' . $person->id);
            }

            $data = [
                'no_tanah' => $validated['no_tanah'],
                'person_id' => $person->id,
                'class' => $validated['class'],
            ];

            if ($request->hasFile('pdf_file')) {
                Log::info('File PDF baru ditemukan dalam request');

                if ($landCertificate->pdf_path && Storage::disk('public')->exists($landCertificate->pdf_path)) {
                    Storage::disk('public')->delete($landCertificate->pdf_path);
                    Log::info('File PDF lama dihapus: ' . $landCertificate->pdf_path);
                }

                $fileName = Str::slug($person->name) . '_' . time() . '.pdf';
                $path = $request->file('pdf_file')->storeAs('land_certificates', $fileName, 'public');
                $data['pdf_path'] = $path;
                Log::info('File PDF baru disimpan di: ' . $path);
            }

            Log::info('Memperbarui sertifikat tanah dengan data:', $data);
            $landCertificate->update($data);
            Log::info('Sertifikat tanah berhasil diperbarui');

            return redirect()->route('landcertificates.index')
                ->with('success', 'Sertifikat tanah berhasil diperbarui.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validasi gagal: ' . $e->getMessage());
            Log::error('Error validasi:', $e->errors());
            return back()->withErrors($e->validator)->withInput();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Model tidak ditemukan: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Data pemilik yang dipilih tidak ditemukan.');
        } catch (\Exception $e) {
            Log::error('Error tidak terduga dalam method update: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified land certificate from storage.
     */

    public function destroy(LandCertificate $landCertificate)
    {
        if (Storage::disk('public')->exists($landCertificate->pdf_path)) {
            Storage::disk('public')->delete($landCertificate->pdf_path);
        }

        $landCertificate->delete();

        return redirect()->route('landcertificates.index')
            ->with('success', 'Sertifikat tanah berhasil dihapus.');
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

        return back()->with('error', 'File tidak ditemukan.');
    }

    /**
     * Search for a land certificate.
     */
    public function search(Request $request)
    {
        $personId = $request->input('personId');
        $name = $request->input('name');

        try {
            if ($personId) {
                // Cari berdasarkan ID person (exact match)
                $certificates = LandCertificate::with('person')
                    ->whereHas('person', function ($query) use ($personId) {
                        $query->where('id', $personId);
                    })
                    ->get();

                Log::info('Pencarian berdasarkan ID', [
                    'person_id' => $personId,
                    'results_count' => $certificates->count()
                ]);
            } elseif ($name) {
                // Cari berdasarkan nama person (exact match only)
                $certificates = LandCertificate::with('person')
                    ->whereHas('person', function ($query) use ($name) {
                        $query->where('name', '=', $name); // Menggunakan exact match
                    })
                    ->get();

                Log::info('Pencarian berdasarkan nama', [
                    'name' => $name,
                    'results_count' => $certificates->count()
                ]);
            } else {
                Log::info('Tidak ada parameter pencarian yang diberikan');
                return view('index');
            }

            if ($certificates->isEmpty()) {
                Log::info('Tidak ditemukan hasil pencarian', [
                    'search_params' => ['name' => $name, 'person_id' => $personId]
                ]);
                return view('index', [
                    'name' => $name ?? '',
                    'not_found' => true,
                    'message' => 'Data tidak ditemukan. Pastikan nama yang dimasukkan sudah benar dan sesuai dengan database.'
                ]);
            }

            Log::info('Pencarian berhasil', [
                'results_count' => $certificates->count()
            ]);

            return view('index', compact('certificates'));
        } catch (\Exception $e) {
            Log::error('Terjadi kesalahan saat melakukan pencarian', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('index', [
                'error' => 'Terjadi kesalahan saat melakukan pencarian. Silakan coba lagi.'
            ]);
        }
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
