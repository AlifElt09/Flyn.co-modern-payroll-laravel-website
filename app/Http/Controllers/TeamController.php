<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    public function setup()
    {
        // If user already has a team, redirect to dashboard
        if (auth()->user()->team_id) {
            return redirect()->route('dashboard');
        }
        
        return view('teams.setup');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $team = Team::create([
            'name' => $request->name,
            'invite_code' => strtoupper(Str::random(8)),
        ]);

        $user = auth()->user();
        $user->team_id = $team->id;
        $user->role = 'admin'; // Creator is admin
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Team created successfully!');
    }

    public function join(Request $request)
    {
        $request->validate([
            'invite_code' => 'required|string',
        ]);

        $team = Team::where('invite_code', strtoupper($request->invite_code))->first();

        if (!$team) {
            return back()->withErrors(['invite_code' => 'Invalid invite code.']);
        }

        $user = auth()->user();
        $user->team_id = $team->id;
        $user->role = 'user'; // Joiners are normal users
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Successfully joined the team!');
    }

    public function resetCode()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403);
        }

        $team = $user->team;
        $team->update([
            'invite_code' => strtoupper(Str::random(8))
        ]);

        return back()->with('success', 'Team invite code has been reset!');
    }
}
