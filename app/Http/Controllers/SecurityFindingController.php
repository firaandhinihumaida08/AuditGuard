<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\SecurityEvent;
use Illuminate\Http\Request;

class SecurityFindingController extends Controller
{
    public function index(Request $request)
    {
        $query = SecurityEvent::with('application')
            ->whereIn('severity', ['Low', 'Medium', 'High', 'Critical'])
            ->latest('occurred_at');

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

        $findings = $query->paginate(10)->withQueryString();

        $totalFindings = SecurityEvent::count();
        $criticalCount = SecurityEvent::where('severity', 'Critical')->count();
        $highCount = SecurityEvent::where('severity', 'High')->count();
        $mediumCount = SecurityEvent::where('severity', 'Medium')->count();
        $applications = Application::orderBy('name')->get();

        return view('findings.index', compact(
            'findings',
            'totalFindings',
            'criticalCount',
            'highCount',
            'mediumCount',
            'applications'
        ));
    }

    public function updateAction(Request $request, SecurityEvent $securityEvent)
    {
        $validated = $request->validate([
            'action_taken' => ['required', 'string', 'max:100'],
        ]);

        $securityEvent->update([
            'action_taken' => $validated['action_taken'],
        ]);

        return back()->with('status', 'Status tindakan temuan keamanan berhasil diperbarui.');
    }

    public function destroy(SecurityEvent $securityEvent)
    {
        $securityEvent->delete();

        return back()->with('status', 'Temuan keamanan berhasil dihapus.');
    }
}
