<?php
namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use App\Models\DailyMetric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $today = now()->format('Y-m-d');
        $activities = Activity::with(['updates.user', 'latestUpdate.user'])
            ->where('activity_date', $today)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('activities', 'today'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'activity_date' => 'required|date'
        ]);

        Activity::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Activity created successfully.');
    }

    public function updateStatus(Request $request, Activity $activity)
    {
        $request->validate([
            'status' => 'required|in:pending,done',
            'remarks' => 'nullable|string'
        ]);

        ActivityUpdate::create([
            'activity_id' => $activity->id,
            'user_id' => Auth::id(),
            'status' => $request->status,
            'remarks' => $request->remarks
        ]);

        $activity->update(['status' => $request->status]);

        return back()->with('success', 'Activity status updated successfully.');
    }

    public function storeMetric(Request $request)
    {
        $request->validate([
            'metric_name' => 'required|string|max:255',
            'current_value' => 'required|integer',
            'log_value' => 'required|integer',
            'comparison_notes' => 'nullable|string',
            'metric_date' => 'required|date'
        ]);

        DailyMetric::create([
            'user_id' => Auth::id(),
            ...$request->only(['metric_name', 'current_value', 'log_value', 'comparison_notes', 'metric_date'])
        ]);

        return back()->with('success', 'Metric recorded successfully.');
    }

    public function reports(Request $request)
    {
        $query = Activity::with(['updates.user']);
        
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('activity_date', [
                $request->start_date,
                $request->end_date
            ]);
        } else {
            $query->where('activity_date', now()->format('Y-m-d'));
        }

        $activities = $query->orderBy('activity_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reports', compact('activities'));
    }
}