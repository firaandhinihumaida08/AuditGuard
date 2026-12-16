<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\MonitoringStatus;
use App\Models\SecurityEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SecurityMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $last24Hours = now()->subDay();

        $totalEvents24h = SecurityEvent::where('occurred_at', '>=', $last24Hours)->count();
        $threatsBlocked = SecurityEvent::whereIn('action_taken', ['Blocked', 'IP Throttled', 'Access Denied'])->count();
        $warningAlerts = SecurityEvent::where('severity', 'Medium')->count();
        $criticalIncidents = SecurityEvent::whereIn('severity', ['High', 'Critical'])
            ->whereNotIn('action_taken', ['Blocked', 'IP Throttled', 'Access Denied'])
            ->count();

        $events = SecurityEvent::with('application')->latest('occurred_at')->paginate(5);

        if ($criticalIncidents > 0) {
            $threatLevel = 'HIGH';
            $threatSummary = 'Perlu Penanganan Segera';
            $securityPercentage = max(20, 100 - ($criticalIncidents * 25) - ($warningAlerts * 10));
        } elseif ($warningAlerts >= 5) {
            $threatLevel = 'MEDIUM';
            $threatSummary = 'Aktivitas Meningkat';
            $securityPercentage = max(45, 100 - ($warningAlerts * 8));
        } else {
            $threatLevel = 'LOW';
            $threatSummary = 'Sistem Normal';
            $securityPercentage = max(70, 100 - ($warningAlerts * 5));
        }

        $securityPercentage = (int) round(min(100, max(0, $securityPercentage)));

        $monitoringStatuses = MonitoringStatus::orderBy('id')->get();
        $lastScan = MonitoringStatus::max('last_scan_at');

        return view('security.security', compact(
            'totalEvents24h',
            'threatsBlocked',
            'warningAlerts',
            'criticalIncidents',
            'events',
            'securityPercentage',
            'threatLevel',
            'threatSummary',
            'monitoringStatuses',
            'lastScan'
        ));
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'application_id' => ['nullable', 'integer'],
            'source_ip'      => ['required', 'string', 'max:45'],
            'event_type'     => ['required', 'string', 'max:255'],
            'severity'       => ['required', 'in:Low,Medium,High,Critical'],
            'action_taken'   => ['required', 'string', 'max:255'],
            'occurred_at'    => ['nullable', 'date'],
        ]);

        $validated['occurred_at'] = $validated['occurred_at'] ?? now();

        $event = SecurityEvent::create($validated);

        return response()->json([
            'message' => 'Kejadian keamanan berhasil dicatat',
            'data'    => $event,
        ], 201);
    }

    public function runScan()
    {
        $now = now();
        $applications = Application::where('status', 'active')->whereNotNull('url')->get();

        if ($applications->isEmpty()) {
            return back()->with('status', 'Tidak ada aplikasi aktif dengan URL valid di Inventaris Aplikasi.');
        }

        foreach ($applications as $app) {
            $startTime = microtime(true);

            try {
                $response = Http::timeout(10)->withoutVerifying()->get($app->url);
                $responseTime = round((microtime(true) - $startTime) * 1000);
                $serverIp = gethostbyname(parse_url($app->url, PHP_URL_HOST) ?? '127.0.0.1');

                if (!str_starts_with(strtolower($app->url), 'https://')) {
                    SecurityEvent::create([
                        'application_id' => $app->id,
                        'source_ip'      => $serverIp,
                        'event_type'     => "[{$app->name}] Protokol HTTP Tidak Terenkripsi",
                        'severity'       => 'High',
                        'action_taken'   => 'Logged',
                        'occurred_at'    => $now,
                    ]);
                }

                $headersToCheck = [
                    'Strict-Transport-Security' => ['Header HSTS Tidak Ditemukan', 'Medium'],
                    'Content-Security-Policy'   => ['Header CSP Tidak Ditemukan', 'Medium'],
                    'X-Frame-Options'           => ['Risiko Clickjacking (Tanpa X-Frame-Options)', 'Low'],
                    'X-Content-Type-Options'    => ['Risiko MIME Sniffing', 'Low'],
                ];

                $missingCount = 0;
                foreach ($headersToCheck as $header => [$issueName, $severity]) {
                    if (!$response->hasHeader($header)) {
                        $missingCount++;
                        SecurityEvent::create([
                            'application_id' => $app->id,
                            'source_ip'      => $serverIp,
                            'event_type'     => "[{$app->name}] {$issueName}",
                            'severity'       => $severity,
                            'action_taken'   => 'Logged',
                            'occurred_at'    => $now,
                        ]);
                    }
                }

                if ($response->failed()) {
                    SecurityEvent::create([
                        'application_id' => $app->id,
                        'source_ip'      => $serverIp,
                        'event_type'     => "[{$app->name}] Status Error HTTP {$response->status()}",
                        'severity'       => 'High',
                        'action_taken'   => 'Logged',
                        'occurred_at'    => $now,
                    ]);
                } elseif ($missingCount === 0) {
                    SecurityEvent::create([
                        'application_id' => $app->id,
                        'source_ip'      => $serverIp,
                        'event_type'     => "[{$app->name}] Pemindaian Keamanan Lolos ({$responseTime}ms)",
                        'severity'       => 'Low',
                        'action_taken'   => 'Blocked',
                        'occurred_at'    => $now,
                    ]);
                }

            } catch (\Exception $e) {
                SecurityEvent::create([
                    'application_id' => $app->id,
                    'source_ip'      => '0.0.0.0',
                    'event_type'     => "[{$app->name}] Target Tidak Terjangkau / Timeout",
                    'severity'       => 'Critical',
                    'action_taken'   => 'Logged',
                    'occurred_at'    => $now,
                ]);
            }
        }

        MonitoringStatus::query()->update([
            'status'       => 'Active',
            'last_scan_at' => $now,
        ]);

        return back()->with('status', 'Pemindaian keamanan selesai dijalankan untuk ' . $applications->count() . ' aplikasi.');
    }
}