<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\CompetitionEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    // Show all competitions
    public function index()
    {
        $competitions = Competition::withCount('entries')
                        ->whereIn('status', ['Active', 'Upcoming'])
                        ->latest()
                        ->get();

        $winners = CompetitionEntry::with('user', 'competition')
                    ->where('status', 'Winner')
                    ->latest()
                    ->take(6)
                    ->get();

        return view('frontend.competitions', compact('competitions', 'winners'));
    }

    // Show single competition
    public function show($id)
    {
        $competition = Competition::findOrFail($id);

        // Check if user already submitted
        $alreadySubmitted = false;
        if (auth()->check()) {
            $alreadySubmitted = CompetitionEntry::where('competition_id', $id)
                                ->where('user_id', auth()->id())
                                ->exists();
        }

        return view('frontend.competition-detail', compact('competition', 'alreadySubmitted'));
    }

    // Submit entry
    public function submit(Request $request, $id)
    {
        $competition = Competition::findOrFail($id);

        // Check if competition is active
        if ($competition->status !== 'Active') {
            return redirect()->back()->with('error', 'This competition is not active!');
        }

        // Check if already submitted
        $alreadySubmitted = CompetitionEntry::where('competition_id', $id)
                            ->where('user_id', auth()->id())
                            ->exists();

        if ($alreadySubmitted) {
            return redirect()->back()->with('error', 'You have already submitted an entry!');
        }

        $request->validate([
            'entry_file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $filePath = $request->file('entry_file')->store('competition-entries', 'public');

        CompetitionEntry::create([
            'competition_id' => $id,
            'user_id'        => auth()->id(),
            'file_path'      => $filePath,
            'status'         => 'Pending',
            'submitted_at'   => now(),
        ]);

        return redirect()->route('competitions.index')->with('success', 'Entry submitted successfully! 🎉');
    }
}