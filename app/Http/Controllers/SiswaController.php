<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VotingSetting;
use App\Models\Candidate;
use App\Models\Vote;
use App\Imports\SiswaImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    /**
     * Display a listing of siswa
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $siswa = User::where('role', 'siswa')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('class', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new siswa
     */
    public function create()
    {
        return view('admin.siswa.create');
    }

    /**
     * Store a newly created siswa
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:255|unique:users,nis',
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'class' => $validated['class'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'siswa',
            'has_voted' => false,
        ]);

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the siswa
     */
    public function edit(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            return redirect()->route('admin.siswa.index')->with('error', 'Data tidak ditemukan!');
        }

        return view('admin.siswa.edit', compact('siswa'));
    }

    /**
     * Update the siswa
     */
    public function update(Request $request, User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            return redirect()->route('admin.siswa.index')->with('error', 'Data tidak ditemukan!');
        }

        $validated = $request->validate([
            'nis' => 'required|string|max:255|unique:users,nis,' . $siswa->id,
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $siswa->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'nis' => $validated['nis'],
            'name' => $validated['name'],
            'class' => $validated['class'],
            'email' => $validated['email'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $siswa->update($data);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the siswa
     */
    public function destroy(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            return redirect()->route('admin.siswa.index')->with('error', 'Data tidak ditemukan!');
        }

        // Delete related votes
        $siswa->vote()->delete();

        // Delete siswa
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus!');
    }

    /**
     * Reset voting status siswa
     */
    public function resetVote(User $siswa)
    {
        if ($siswa->role !== 'siswa') {
            return redirect()->route('admin.siswa.index')->with('error', 'Data tidak ditemukan!');
        }

        $votingSetting = VotingSetting::current();

        // PROTEKSI: Jangan reset saat voting aktif
        if ($votingSetting->is_active) {
            return redirect()->route('admin.siswa.index')
                ->with('error', 'Tidak dapat reset vote saat voting sedang berlangsung!');
        }

        // Hapus vote siswa
        $siswa->vote()->delete();

        // Reset status has_voted
        $siswa->has_voted = false;
        $siswa->save();

        return redirect()->route('admin.siswa.index')->with('success', 'Status voting siswa berhasil direset!');
    }

    /**
     * Delete all students
     */
    public function deleteAll()
    {
        try {
            DB::beginTransaction();

            // Get voting setting
            $votingSetting = VotingSetting::current();

            // Jika voting aktif, tidak boleh hapus
            if ($votingSetting->is_active) {
                return redirect()->route('admin.siswa.index')
                    ->with('error', 'Tidak dapat menghapus siswa saat voting sedang berlangsung!');
            }

            // Count total students
            $totalStudents = User::where('role', 'siswa')->count();

            if ($totalStudents === 0) {
                return redirect()->route('admin.siswa.index')
                    ->with('error', 'Tidak ada data siswa untuk dihapus!');
            }

            // Delete all votes from students
            Vote::query()->delete();

            // Delete all students
            User::where('role', 'siswa')->delete();

            DB::commit();

            return redirect()->route('admin.siswa.index')
                ->with('success', 'Berhasil menghapus ' . $totalStudents . ' data siswa!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.siswa.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show import form
     */
    public function showImport()
    {
        return view('admin.siswa.import');
    }

    /**
     * Process import from Excel/CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        try {
            $import = new SiswaImport();
            Excel::import($import, $request->file('file'));

            $imported = $import->getImported();
            $skipped = $import->getSkipped();
            $errors = $import->failures();

            $message = "Berhasil import {$imported} siswa.";

            if ($skipped > 0) {
                $message .= " {$skipped} data dilewati (email sudah terdaftar).";
            }

            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $failure) {
                    $errorMessages[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
                }

                return redirect()->route('admin.siswa.index')
                    ->with('warning', $message)
                    ->with('import_errors', $errorMessages);
            }

            return redirect()->route('admin.siswa.index')->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('admin.siswa.import')
                ->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Download template Excel
     */
    public function downloadTemplate()
    {
        $filePath = public_path('templates/template_siswa.xlsx');

        if (!file_exists($filePath)) {
            return redirect()->route('admin.siswa.index')
                ->with('error', 'Template tidak ditemukan!');
        }

        return response()->download($filePath, 'template_import_siswa.xlsx');
    }

    /**
     * Show voting results to siswa
     */
    public function results()
    {
        $votingSetting = VotingSetting::current();

        if (!$votingSetting->canViewResults()) {
            return redirect()->route('siswa.voting')
                ->with('error', 'Hasil voting belum dapat dilihat!');
        }

        $candidates = Candidate::withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->get();

        $totalVotes = Vote::count();
        $totalVoters = User::where('role', 'siswa')->count();

        return view('siswa.results', compact(
            'candidates',
            'totalVotes',
            'totalVoters',
            'votingSetting'
        ));
    }
}
