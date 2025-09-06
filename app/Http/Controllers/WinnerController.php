<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class WinnerController extends Controller
{
    public function index()
    {
        // 1. Make sure user is an admin
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // 2. Get all candidates, count their votes, and order by most votes
        $candidates = Candidate::withCount('votes')
                              ->orderBy('votes_count', 'desc')
                              ->get();

        // 3. Pass the sorted list of candidates to the view
        return view('results.winner', ['candidates' => $candidates]);
    }
}