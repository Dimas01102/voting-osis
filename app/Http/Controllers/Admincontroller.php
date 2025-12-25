<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\User;
use App\Models\Vote;
use App\Models\VotingSetting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $totalCandidates = Candidate::count();
        $totalVoters = User::where('role', 'siswa')->count();
        $totalVotes = Vote::count();
        $votingSetting = VotingSetting::current();

        $candidates = Candidate::withCount('votes')->orderBy('votes_count', 'desc')->get();

        return view('admin.dashboard', compact(
            'totalCandidates',
            'totalVoters',
            'totalVotes',
            'votingSetting',
            'candidates'
        ));
    }

    /**
     * Toggle voting status
     */
    public function toggleVoting(Request $request)
    {
        try {
            $votingSetting = VotingSetting::current();

            // PROTEKSI: Jika voting sudah final (setelah pengumuman), tidak bisa dibuka lagi
            if ($votingSetting->isVotingFinalized()) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Voting sudah final! Hasil sudah diumumkan. Gunakan tombol "Reset & Mulai Voting Baru" untuk memulai voting baru.');
            }

            $isActive = !$votingSetting->is_active;

            if ($isActive) {
                // BUKA VOTING
                DB::beginTransaction();

                try {
                    $voteCount = Vote::count();

                    if ($voteCount > 0) {
                        // Ada data lama - RESET OTOMATIS
                        Vote::query()->delete();
                        User::where('role', 'siswa')->update(['has_voted' => false]);
                    }

                    // Update voting setting
                    $votingSetting->is_active = true;
                    $votingSetting->start_at = now();
                    $votingSetting->end_at = null;
                    // JANGAN reset announcement_date - biarkan admin yang atur
                    $votingSetting->save();

                    DB::commit();

                    if ($voteCount > 0) {
                        return redirect()->route('admin.dashboard')
                            ->with('success', 'Voting telah dibuka! ' . $voteCount . ' data voting lama telah direset otomatis.');
                    } else {
                        return redirect()->route('admin.dashboard')
                            ->with('success', 'Voting telah dibuka! Siswa dapat melakukan voting sekarang.');
                    }
                } catch (\Exception $e) {
                    DB::rollBack();
                    throw $e;
                }
            } else {
                // TUTUP VOTING
                DB::beginTransaction();

                try {
                    $votingSetting->is_active = false;
                    $votingSetting->end_at = now();
                    $votingSetting->save();

                    DB::commit();

                    $message = 'Voting telah ditutup!';
                    if (!$votingSetting->announcement_date) {
                        $message .= ' Jangan lupa atur tanggal pengumuman hasil.';
                    }

                    return redirect()->route('admin.dashboard')
                        ->with('success', $message);
                } catch (\Exception $e) {
                    DB::rollBack();
                    throw $e;
                }
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Update announcement date
     */
    public function updateAnnouncementDate(Request $request)
    {
        $request->validate([
            'announcement_date' => 'required|date|after:now',
        ]);

        $votingSetting = VotingSetting::current();

        // TIDAK WAJIB voting tutup - admin bebas set kapan saja
        // Tapi kasih warning kalau voting masih aktif

        try {
            $votingSetting->announcement_date = Carbon::parse($request->announcement_date);
            $votingSetting->save();

            $message = 'Tanggal pengumuman berhasil diatur! Voting akan otomatis tutup total setelah tanggal tersebut.';

            if ($votingSetting->is_active) {
                $message .= ' PERHATIAN: Voting masih aktif, siswa masih bisa vote sampai Anda menutup voting atau sampai tanggal pengumuman.';
            }

            return redirect()->route('admin.dashboard')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Gagal mengatur tanggal: ' . $e->getMessage());
        }
    }

    /**
     * Reset semua data voting (untuk mulai voting baru)
     */
    public function resetVoting(Request $request)
    {
        try {
            DB::beginTransaction();

            $voteCount = Vote::count();

            // 1. Hapus semua vote
            Vote::query()->delete();

            // 2. Reset semua siswa
            User::where('role', 'siswa')->update(['has_voted' => false]);

            // 3. Reset voting setting
            $votingSetting = VotingSetting::current();
            $votingSetting->is_active = false;
            $votingSetting->start_at = null;
            $votingSetting->end_at = null;
            $votingSetting->announcement_date = null;
            $votingSetting->save();

            DB::commit();

            return redirect()->route('admin.dashboard')
                ->with('success', 'Semua data voting berhasil direset! (' . $voteCount . ' vote dihapus). Anda dapat memulai voting baru.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.dashboard')
                ->with('error', 'Gagal reset voting: ' . $e->getMessage());
        }
    }

    /**
     * Show voting results
     */
    public function results()
    {
        $candidates = Candidate::withCount('votes')->orderBy('votes_count', 'desc')->get();
        $totalVotes = Vote::count();
        $totalVoters = User::where('role', 'siswa')->count();
        $votingSetting = VotingSetting::current();

        return view('admin.results', compact('candidates', 'totalVotes', 'totalVoters', 'votingSetting'));
    }
}
