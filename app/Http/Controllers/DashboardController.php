<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
{
    $user = session('user');
    if (!$user) {
        return redirect('/login');
    }

    // Task counts by status
    $totalTasks      = \App\Models\Task::where('user_id', $user->id)->count();
    $completedTasks  = \App\Models\Task::where('user_id', $user->id)->where('status', 'completed')->count();
    $pendingTasks    = \App\Models\Task::where('user_id', $user->id)->where('status', 'pending')->count();
    $inProgressTasks = \App\Models\Task::where('user_id', $user->id)->where('status', 'in_progress')->count();

    // Recent 5 tasks
    $latestTasks = \App\Models\Task::where('user_id', $user->id)
                     ->orderBy('created_at', 'desc')
                     ->take(5)
                     ->get();

    return view('dashboard', compact(
        'totalTasks',
        'completedTasks',
        'pendingTasks',
        'inProgressTasks',
        'latestTasks',
        'user'
    ));
}

}
