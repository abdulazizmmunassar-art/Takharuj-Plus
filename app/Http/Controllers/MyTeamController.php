<?php
namespace App\Http\Controllers;

use App\Models\Team;

class MyTeamController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $teams = Team::with(['members', 'college', 'department'])
            ->where('supervisor_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('teams.my-teams.index', compact('teams'));
    }
}