<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    // Display all certificates
    public function index()
    {
        $certificates = Certificate::latest()->get();

        return view('admin.certificates.index', compact('certificates'));
    }



    // Display the create form
    public function create()
    {
        return view('admin.certificates.create');
    }



    // Save a new certificate
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'issue_date' => 'nullable|date',
            'credential_id' => 'nullable|string|max:255',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'verification_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('certificate_file')) {
            $validated['certificate_file'] = $request->file('certificate_file')
                ->store('certificates', 'public');
        }

        Certificate::create($validated);

        return redirect()
            ->route('admin.certificates.index')
            ->with('success', 'Certificate added successfully!');
    }



    // Show the edit form
    public function edit(Certificate $certificate)
    {
        return view('admin.certificates.edit', compact('certificate'));
    }



    // Update an existing certificate
    public function update(Request $request, Certificate $certificate)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'issue_date' => 'nullable|date',
            'credential_id' => 'nullable|string|max:255',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'verification_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('certificate_file')) {

            if ($certificate->certificate_file) {
                Storage::disk('public')->delete($certificate->certificate_file);
            }

            $validated['certificate_file'] = $request->file('certificate_file')
                ->store('certificates', 'public');
        }

        $certificate->update($validated);

        return redirect()
            ->route('admin.certificates.index')
            ->with('success', 'Certificate updated successfully!');
    }

    
    // Delete a certificate
    public function destroy(Certificate $certificate)
    {
        if ($certificate->certificate_file) {
            Storage::disk('public')->delete($certificate->certificate_file);
        }

        $certificate->delete();

        return redirect()
            ->route('admin.certificates.index')
            ->with('success', 'Certificate deleted successfully!');
    }
}
