<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\VotingSetting;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::all();
        $votingSetting = VotingSetting::current();

        return view('admin.candidates.index', compact('candidates', 'votingSetting'));
    }

    public function create()
    {
        return view('admin.candidates.create');
    }

    public function store(Request $request)
    {
        $votingSetting = VotingSetting::current();
        
        if ($votingSetting->is_active) {
            return redirect()->route('admin.candidates.index')
                ->with('error', 'Tidak dapat menambah kandidat saat voting berlangsung!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:20|unique:candidates,nis',
            'class' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/candidates'), $filename);
            $validated['photo'] = $filename;
        }

        Candidate::create($validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Kandidat berhasil ditambahkan!');
    }

    public function edit(Candidate $candidate)
    {
        return view('admin.candidates.edit', compact('candidate'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        $votingSetting = VotingSetting::current();
        
        if ($votingSetting->is_active) {
            return redirect()->route('admin.candidates.index')
                ->with('error', 'Tidak dapat mengedit kandidat saat voting berlangsung!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:20|unique:candidates,nis,' . $candidate->id,
            'class' => 'required|string|max:50',
            'academic_year' => 'required|string|max:20',
            'vision' => 'required|string',
            'mission' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($candidate->photo && file_exists(public_path('uploads/candidates/' . $candidate->photo))) {
                unlink(public_path('uploads/candidates/' . $candidate->photo));
            }

            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/candidates'), $filename);
            $validated['photo'] = $filename;
        }

        $candidate->update($validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Kandidat berhasil diupdate!');
    }

    public function destroy(Candidate $candidate)
    {
        $votingSetting = VotingSetting::current();
        
        if ($votingSetting->is_active) {
            return redirect()->route('admin.candidates.index')
                ->with('error', 'Tidak dapat menghapus kandidat saat voting berlangsung!');
        }
        
        if ($candidate->votes()->exists()) {
            return redirect()->route('admin.candidates.index')
                ->with('error', 'Tidak dapat menghapus kandidat yang sudah pernah mendapat vote!');
        }

        // Delete photo
        if ($candidate->photo && file_exists(public_path('uploads/candidates/' . $candidate->photo))) {
            unlink(public_path('uploads/candidates/' . $candidate->photo));
        }

        $candidate->delete();

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Kandidat berhasil dihapus!');
    }
}
