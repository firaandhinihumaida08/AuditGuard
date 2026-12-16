<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\SecurityEvent;
use Illuminate\Http\Request;

class LogManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = SecurityEvent::with('application')->latest('occurred_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('event_type', 'like', "%{$search}%")
                    ->orWhere('source_ip', 'like', "%{$search}%")
                    ->orWhere('action_taken', 'like', "%{$search}%")
                    ->orWhereHas('application', function ($appQuery) use ($search) {
                        $appQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('application_id')) {
            $query->where('application_id', $request->application_id);
        }

        $logs = $query->paginate(10)->withQueryString();

        $totalLogs = SecurityEvent::count();
        $todayLogs = SecurityEvent::whereDate('occurred_at', today())->count();
        $mediumLogs = SecurityEvent::where('severity', 'Medium')->count();
        $highCriticalLogs = SecurityEvent::whereIn('severity', ['High', 'Critical'])->count();
        $applications = Application::orderBy('name')->get();

        return view('logs.index', compact(
            'logs',
            'totalLogs',
            'todayLogs',
            'mediumLogs',
            'highCriticalLogs',
            'applications'
        ));
    }

    public function destroy(SecurityEvent $securityEvent)
    {
        $securityEvent->delete();

        return back()->with('status', 'Catatan log berhasil dihapus.');
    }

    public function clear(Request $request)
    {
        $query = SecurityEvent::query();

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('application_id')) {
            $query->where('application_id', $request->application_id);
        }

        $deletedCount = $query->count();
        $query->delete();

        return redirect()->route('logs.index')
            ->with('status', "Sebanyak {$deletedCount} catatan log berhasil dihapus.");
    }
}