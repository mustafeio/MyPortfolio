<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display all education records.
     */
    public function index()
    {
        $educations = Education::orderByDesc('start_date')->get();

        return view('admin.education.index', compact('educations'));
    }

    /**
     * Show the form to create a new education record.
     */
    public function create()
    {
        return view('admin.education.create');
    }

    /**
     * Store a new education record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:studying,completed',
            'description' => 'nullable|string',
        ]);

        Education::create($validated);

        return redirect()
            ->route('admin.education.index')
            ->with('success', 'Education record added successfully!');
    }

    /**
     * Redirect to the education list.
     */
    public function show(Education $education)
    {
        return redirect()->route('admin.education.index');
    }

    /**
     * Show the form to edit an education record.
     */
    public function edit(Education $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    /**
     * Update an existing education record.
     */
    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:studying,completed',
            'description' => 'nullable|string',
        ]);

        $education->update($validated);

        return redirect()
            ->route('admin.education.index')
            ->with('success', 'Education record updated successfully!');
    }

    /**
     * Delete an education record.
     */
    public function destroy(Education $education)
    {
        $education->delete();

        return redirect()
            ->route('admin.education.index')
            ->with('success', 'Education record deleted successfully!');
    }
}
