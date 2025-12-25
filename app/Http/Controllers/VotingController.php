<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use App\Models\VotingSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\RedirectResponse;

class VotingController extends Controller
{
    /**
     * Show voting page for siswa
     */
    public function index()
    {
        $user = Auth::user();
        $votingSetting = VotingSetting::current();

        // Check if user has already voted
        if ($user->has_voted) {
            $vote = Vote::where('user_id', $user->id)->with('candidate')->first();
            return view('siswa.voting', [
                'hasVoted' => true,
                'votedCandidate' => $vote ? $vote->candidate : null,
                'votingSetting' => $votingSetting,
                'candidates' => collect([]),
            ]);
        }

        // Get all candidates
        $candidates = Candidate::all();

        // Return view with voting status
        return view('siswa.voting', [
            'hasVoted' => false,
            'votingSetting' => $votingSetting,
            'candidates' => $candidates,
        ]);
    }

    public function results()
    {
        $votingSetting = VotingSetting::current();

        // Cek apakah siswa bisa lihat hasil
        if (!$votingSetting->canViewResults()) {
            return redirect()->route('siswa.voting')->with('error', 'Hasil voting belum diumumkan!');
        }

        $candidates = Candidate::withCount('votes')->orderBy('votes_count', 'desc')->get();
        $totalVotes = Vote::count();

        return view('siswa.results', compact('candidates', 'totalVotes', 'votingSetting'));
    }


    /**
     * Submit vote
     */
    public function vote(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $votingSetting = VotingSetting::current();

        // Check if voting is active
        if (!$votingSetting->isVotingActive()) {
            return redirect()->route('siswa.voting')->with('error', 'Voting sedang tidak aktif!');
        }

        // Check if user has already voted
        if ($user->has_voted) {
            return redirect()->route('siswa.voting')->with('error', 'Anda sudah melakukan voting!');
        }

        $request->validate([
            'candidate_id' => 'required|exists:candidates,id',
        ]);

        try {
            DB::beginTransaction();

            // Create vote
            Vote::create([
                'user_id' => $user->id,
                'candidate_id' => $request->candidate_id,
            ]);

            // Update user has_voted status
            $user->has_voted = true;
            $user->saveOrFail();

            DB::commit();

            return redirect()->route('siswa.voting')->with('success', 'Terima kasih! Suara Anda telah berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('siswa.voting')->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }
}
