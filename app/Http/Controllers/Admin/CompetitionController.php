<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionEntry;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::withCount('entries')->latest()->get();
        return view('dashboard.competition.index', compact('competitions'));
    }

    public function create()
    {
        return view('dashboard.competition.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'type'              => 'required|in:Essay Writing,Story Writing',
            'description'       => 'nullable|string',
            'rules'             => 'nullable|string',
            'prize'             => 'nullable|string|max:255',
            'topic'             => 'nullable|string|max:255',
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after_or_equal:start_date',
            'time_limit_hours'  => 'required|integer|min:1',
            'status'            => 'required|in:Upcoming,Active,Closed',
        ]);

        Competition::create($request->all());

        return redirect()->route('admin.competitions.index')->with('success', 'Competition created successfully!');
    }

    public function show($id)
    {
        $competition = Competition::with('entries.user')->findOrFail($id);
        return view('dashboard.competition.show', compact('competition'));
    }

    public function edit($id)
    {
        $competition = Competition::findOrFail($id);
        return view('dashboard.competition.edit', compact('competition'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'type'              => 'required|in:Essay Writing,Story Writing',
            'description'       => 'nullable|string',
            'rules'             => 'nullable|string',
            'prize'             => 'nullable|string|max:255',
            'topic'             => 'nullable|string|max:255',
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after_or_equal:start_date',
            'time_limit_hours'  => 'required|integer|min:1',
            'status'            => 'required|in:Upcoming,Active,Closed',
        ]);

        $competition = Competition::findOrFail($id);
        $competition->update($request->all());

        return redirect()->route('admin.competitions.index')->with('success', 'Competition updated successfully!');
    }

    public function destroy($id)
    {
        Competition::findOrFail($id)->delete();
        return redirect()->route('admin.competitions.index')->with('success', 'Competition deleted!');
    }

    // Mark entry as winner
    public function markWinner($entryId)
    {
        $entry = CompetitionEntry::findOrFail($entryId);
        $entry->update(['status' => 'Winner']);
        return redirect()->back()->with('success', 'Winner marked successfully!');
    }

    // Reject entry
    public function rejectEntry($entryId)
    {
        $entry = CompetitionEntry::findOrFail($entryId);
        $entry->update(['status' => 'Rejected']);
        return redirect()->back()->with('success', 'Entry rejected!');
    }
}