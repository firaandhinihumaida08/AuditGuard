@extends('layouts.app')

@section('title', 'AUDITGUARD | Pemantauan Keamanan')
@section('page-title', 'Pemantauan Keamanan')
@section('page-subtitle', 'Deteksi ancaman real-time dan pemantauan kejadian keamanan')

@section('content')
    <style>
        @keyframes auditDotPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.4);
                opacity: 0.4;
            }
        }

        .status-active .status-dot {
            display: inline-block;
            border-radius: 9999px;
            animation: auditDotPulse 1.5s ease-in-out infinite;
        }
    </style>

    <!-- STATISTICS -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Kejadian (24 Jam)</span>
                <div class="stat-icon blue">
                    <i class="bi bi-activity"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalEvents24h) }}</div>
            <div class="stat-desc" style="color:#008F70;font-weight:600;">Aktivitas 24 jam terakhir</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Ancaman Diblokir</span>
                <div class="stat-icon green">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>
            <div class="stat-number">{{ $threatsBlocked }}</div>
            <div class="stat-desc">
                {{ $criticalIncidents === 0 ? 'Tidak ada ancaman kritis aktif' : $criticalIncidents . ' ancaman aktif' }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Peringatan Waspada</span>
                <div class="stat-icon orange">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#B77B00;">{{ $warningAlerts }}</div>
            <div class="stat-desc">Sedang diselidiki</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Insiden Kritis</span>
                <div class="stat-icon red">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#E11D48;">{{ $criticalIncidents }}</div>
            <div class="stat-desc">
                {{ $criticalIncidents === 0 ? 'Semua aman' : 'Perlu penanganan segera' }}
            </div>
        </div>
    </div>

    <!-- MAIN GRID -->
    <div class="content-grid">
        <!-- LEFT: REAL-TIME SECURITY EVENTS -->
        <section class="panel" style="display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <div class="panel-header">
                    <div>
                        <h3 class="section-title">Kejadian Keamanan Real-time</h3>
                        <p class="section-desc">Log langsung dan hasil pemindaian keamanan otomatis</p>
                    </div>
                    <span class="status status-active">
                        <span class="status-dot"></span>
                        Pemantauan Aktif
                    </span>
                </div>

                <div class="table-wrap">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>IP Sumber</th>
                                <th>Jenis Kejadian</th>
                                <th>Tingkat Keparahan</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($events as $event)
                                @php
                                    $severityLabel = match ($event->severity) {
                                        'Critical' => 'Kritis',
                                        'High' => 'Tinggi',
                                        'Medium' => 'Sedang',
                                        default => 'Rendah',
                                    };

                                    $severityBadge = match ($event->severity) {
                                        'High', 'Critical' => 'status-inactive',
                                        'Medium' => 'status-warning',
                                        default => 'status-neutral',
                                    };

                                    $actionLabel = match ($event->action_taken) {
                                        'Blocked' => 'Diblokir',
                                        'IP Throttled' => 'IP Dibatasi',
                                        'Access Denied' => 'Akses Ditolak',
                                        'Logged' => 'Tercatat',
                                        default => $event->action_taken,
                                    };

                                    $actionBadge = in_array($event->action_taken, ['Blocked', 'Allowed'])
                                        ? 'status-active'
                                        : 'status-neutral';
                                @endphp
                                <tr>
                                    <td>
                                        {{ optional($event->occurred_at)->format('H:i:s') ?? optional($event->created_at)->format('H:i:s') }}
                                    </td>
                                    <td style="font-family:monospace;">{{ $event->source_ip }}</td>
                                    <td class="app-name">{{ $event->event_type }}</td>
                                    <td>
                                        <span class="status {{ $severityBadge }}">
                                            {{ $severityLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status {{ $actionBadge }}">
                                            {{ $actionLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:30px;">
                                        Belum ada kejadian keamanan tercatat. Klik <strong>Jalankan Pindai</strong> untuk memindai aplikasi aktif.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pagination">
                <span>
                    Menampilkan {{ $events->firstItem() ?? 0 }} - {{ $events->lastItem() ?? 0 }} dari {{ $events->total() }} kejadian
                </span>
                {{ $events->links() }}
            </div>
        </section>

        <!-- RIGHT: THREAT LEVEL OVERVIEW & MONITORING STATUS -->
        <div style="display:flex;flex-direction:column;gap:19px;">
            @php
                $levelLabel = match ($threatLevel) {
                    'HIGH' => 'TINGGI',
                    'MEDIUM' => 'SEDANG',
                    default => 'RENDAH',
                };
                $levelColor = match ($threatLevel) {
                    'HIGH' => '#E11D48',
                    'MEDIUM' => '#B77B00',
                    default => '#008F70',
                };
            @endphp

            <section class="panel">
                <div class="panel-header" style="display:block;">
                    <h3 class="section-title">Ringkasan Tingkat Ancaman</h3>
                    <p class="section-desc">Kondisi keamanan sistem saat ini</p>
                </div>

                <div style="display:flex;align-items:center;gap:18px;margin-top:10px;">
                    <div style="width:76px;height:76px;flex-shrink:0;">
                        <svg width="76" height="76" viewBox="0 0 36 36" style="transform:rotate(-90deg);">
                            <path stroke="#EDF1F6" stroke-width="3.8" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path stroke="{{ $levelColor }}" stroke-dasharray="{{ $securityPercentage }}, 100"
                                stroke-width="3.8" stroke-linecap="round" fill="none"
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:20px;font-weight:800;color:{{ $levelColor }};letter-spacing:.5px;">
                            {{ $levelLabel }}
                        </div>
                        <div class="section-desc" style="margin-top:4px;">{{ $securityPercentage }}% aman</div>
                        <div class="section-desc" style="margin-top:2px;">{{ $threatSummary }}</div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-header" style="margin-bottom:8px;">
                    <div>
                        <h3 class="section-title">Status Pemantauan</h3>
                        <p class="section-desc">Modul pertahanan aktif</p>
                    </div>
                    <form method="POST" action="{{ route('security.monitoring.scan') }}">
                        @csrf
                        <button type="submit" class="btn btn-info btn-sm">
                            <i class="bi bi-radar"></i> Jalankan Pindai
                        </button>
                    </form>
                </div>

                <div class="system-list">
                    @forelse ($monitoringStatuses as $item)
                        @php
                            $isActive = $item->status === 'Active';
                            $itemStatusLabel = match ($item->status) {
                                'Active' => 'Aktif',
                                'Warning' => 'Peringatan',
                                default => 'Nonaktif',
                            };
                        @endphp
                        <div class="system-item">
                            <span class="system-label">{{ $item->service_name }}</span>
                            <span class="system-value" style="color:{{ $isActive ? '#008F70' : '#B77B00' }};">
                                <i class="bi {{ $isActive ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' }}"></i>
                                {{ $itemStatusLabel }}
                            </span>
                        </div>
                    @empty
                        <div class="system-item">
                            <span class="system-label">Belum ada status pemantauan.</span>
                        </div>
                    @endforelse

                    <div class="system-item">
                        <span class="system-label">Pemindaian Terakhir</span>
                        <span class="system-value last-update">
                            <i class="bi bi-clock"></i>
                            {{ $lastScan ? \Carbon\Carbon::parse($lastScan)->locale('id')->format('H:i:s') . ' (' . \Carbon\Carbon::parse($lastScan)->locale('id')->diffForHumans() . ')' : '-' }}
                        </span>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection