<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function store(Request $request, Candidate $candidate)
    {
        // Get the currently logged-in user
        $user = $request->user();

        // --- The most important rule: Has the user already voted? ---
        $hasVoted = Vote::where('user_id', $user->id)->exists();

        if ($hasVoted) {
            // If yes, redirect back with an error message.
            return redirect()->route('candidates.index')
                ->with('error', 'You have already cast your vote. You cannot vote again.');
        }

        // --- If they haven't voted, create the vote. ---
        Vote::create([
            'user_id' => $user->id,
            'candidate_id' => $candidate->id,
        ]);

        // Redirect back with a success message.
        return redirect()->route('candidates.index')
            ->with('success', 'Thank you! Your vote has been cast successfully!');
    }
}