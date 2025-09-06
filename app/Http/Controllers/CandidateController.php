<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate; // <-- Add this line!

class CandidateController extends Controller
{
    // Add this entire method
    public function index()
    {
        // 1. Get all candidates from the database
        $candidates = Candidate::all();

        // 2. Send the data to a view
        return view('candidates.index', ['candidates' => $candidates]);
    }

    public function create()
    {
        // Check if the logged-in user is an admin
        if (auth()->user()->role !== 'admin') {
            // If not, stop everything and show a "Forbidden" error page.
            abort(403, 'UNAUTHORIZED ACTION');
        }

        // If they are an admin, show the view with the form.
        return view('candidates.create');
    }

    public function store(Request $request)
{
    // 1. Make sure the user is an admin
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    // 2. Validate the data from the form
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'party' => 'required|string|max:255',
        'bio' => 'nullable|string',
    ]);

    // 3. Create the new candidate in the database
    Candidate::create($validatedData);

    // 4. Redirect back to the candidates list with a success message
    return redirect()->route('candidates.index')
        ->with('success', 'Candidate successfully added!');
}
}
