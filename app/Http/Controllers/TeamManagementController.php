<?php
namespace App\Http\Controllers;

use App\Models\team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TeamManagementController extends Controller
{
    public function index()
    {
        abort_unless(Gate::allows('manage-teams'), 403);

        $user = auth()->user();

        $teams = Team::with(['members', 'supervisor', 'college', 'department'])
            ->visibleForManagement($user)
            ->latest()
            ->paginate(10);

        return view('teams.management.index', compact('teams'));
    }
}