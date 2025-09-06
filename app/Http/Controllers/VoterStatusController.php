<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Make sure this is included

class VoterStatusController extends Controller
{
    public function index()
    {
        // Check if a vote record exists for the currently logged-in user
        $hasVoted = Vote::where('user_id', Auth::id())->exists();

        // Return the view, passing the true/false result to it
        return view('voter.status', ['hasVoted' => $hasVoted]);
    }
}