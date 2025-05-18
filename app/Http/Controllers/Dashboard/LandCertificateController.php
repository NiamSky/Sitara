<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\LandCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class LandCertificateController extends Controller
{
    /**
     * Display a listing of the land certificates.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $landCertificates = LandCertificate::when($search, function ($query, $search) {
            $query->where('nik', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('class', 'like', "%{$search}%");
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
        return view('dashboard.page.document.land.create');
    }

    /**
     * Store a newly created land certificate in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:land_certificates,nik',
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:100',
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
        ]);

        // Handle file upload
        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('land_certificates', 'public');

            LandCertificate::create([
                'nik' => $validated['nik'],
                'name' => $validated['name'],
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
        return view('dashboard.page.document.land.show', compact('landCertificate'));
    }

    /**
     * Show the form for editing the specified land certificate.
     */
    public function edit(LandCertificate $landCertificate)
    {
        return view('dashboard.page.document.land.edit', compact('landCertificate'));
    }

    /**
     * Update the specified land certificate in storage.
     */
    public function update(Request $request, LandCertificate $landCertificate)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:land_certificates,nik,' . $landCertificate->id,
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:100',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $data = [
            'nik' => $validated['nik'],
            'name' => $validated['name'],
            'class' => $validated['class'],
        ];

        // Handle file upload if a new file is provided
        if ($request->hasFile('pdf_file')) {
            // Delete old file
            if (Storage::disk('public')->exists($landCertificate->pdf_path)) {
                Storage::disk('public')->delete($landCertificate->pdf_path);
            }

            // Save new file
            $path = $request->file('pdf_file')->store('land_certificates', 'public');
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
        if (Storage::disk('public')->exists($landCertificate->pdf_path)) {
            $filePath = Storage::disk('public')->path($landCertificate->pdf_path);
            return response()->download($filePath, $landCertificate->name . '_sertifikat_tanah.pdf');
        }

        return back()->with('error', 'File not found.');
    }

    public function search(Request $request)
    {
        $nik = $request->input('nik');

        if ($nik) {
            $certificate = LandCertificate::where('nik', $nik)->first();

            if (!$certificate) {
                return view('landing', ['nik' => $nik]);
            }

            return view('landing', compact('certificate'));
        }

        return view('landing');
    }
}
