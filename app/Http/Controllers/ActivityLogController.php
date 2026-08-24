<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::query()->with('causer');

        if ($request->filled('log_name')) {
            $query->where(
                'log_name',
                $request->query('log_name')
            );
        }

        $activities = $query
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        $logNames = Activity::select('log_name')
            ->distinct()
            ->pluck('log_name')
            ->filter();

        return view('activity-log', [
            'activities' => $activities,
            'logNames' => $logNames,
        ]);
    }
}
