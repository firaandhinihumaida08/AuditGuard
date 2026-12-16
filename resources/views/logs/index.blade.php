@extends('layouts.app')

@section('title', 'AUDITGUARD | Bing')
@section('page-title', 'Manajemen Log')
@section('page-subtitle', 'Telusuri, filter, dan kelola riwayat log keamanan aplikasi')

@section('content')
    @if(session('status'))
        <div class="alert alert-success" style="margin-bottom:20px;">
            {{ session('status') }}
        </div>
    @endif

    <!-- STATISTICS -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Total Log</span>
                <div class="stat-icon blue">
                    <i class="bi bi-journal-text"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalLogs) }}</div>
            <div class="stat-desc">Seluruh catatan log tersimpan</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Log Hari Ini</span>
                <div class="stat-icon green">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($todayLogs) }}</div>
            <div class="stat-desc">Tercatat pada hari ini</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tingkat Sedang</span>
                <div class="stat-icon orange">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#B77B00;">{{ number_format($mediumLogs) }}</div>
            <div class="stat-desc">Perlu pemantauan lanjutan</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tinggi & Kritis</span>
                <div class="stat-icon red">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#E11D48;">{{ number_format($highCriticalLogs) }}</div>
            <div class="stat-desc">Prioritas pemeriksaan tinggi</div>
        </div>
    </div>

    <!-- PANEL FILTER & TABEL LOG -->
    <section class="panel">
        <div class="panel-header">
            <div>
                <h3 class="section-title">Riwayat Log Kejadian Keamanan</h3>
                <p class="section-desc">Menampilkan data log yang tersimpan pada sistem</p>
            </div>

            @if($logs->total() > 0)
                <form action="{{ route('logs.clear', request()->only(['application_id', 'severity'])) }}"
                      method="POST"
                      class="js-confirm-delete"
                      data-confirm-title="Bersihkan Catatan Log"
                      data-confirm-message="Yakin ingin membersihkan catatan log yang tampil? Tindakan ini tidak dapat dibatalkan.">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Bersihkan Log
                    </button>
                </form>
            @endif
        </div>

        <form action="{{ route('logs.index') }}" method="GET" class="search-form" style="margin-bottom:20px;">
            <input type="text"
                name="search"
                class="form-control"
                style="max-width:260px;"
                placeholder="Cari kejadian, IP, atau tindakan..."
                value="{{ request('search') }}">

            <select name="application_id" class="form-control" style="max-width:210px;">
                <option value="">Semua Aplikasi</option>
                @foreach ($applications as $app)
                    <option value="{{ $app->id }}" {{ (string) request('application_id') === (string) $app->id ? 'selected' : '' }}>
                        {{ $app->name }}
                    </option>
                @endforeach
            </select>

            <select name="severity" class="form-control" style="max-width:180px;">
                <option value="">Semua Keparahan</option>
                <option value="Low" {{ request('severity') === 'Low' ? 'selected' : '' }}>Rendah</option>
                <option value="Medium" {{ request('severity') === 'Medium' ? 'selected' : '' }}>Sedang</option>
                <option value="High" {{ request('severity') === 'High' ? 'selected' : '' }}>Tinggi</option>
                <option value="Critical" {{ request('severity') === 'Critical' ? 'selected' : '' }}>Kritis</option>
            </select>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if(request('search') || request('severity') || request('application_id'))
                <a href="{{ route('logs.index') }}" class="btn btn-secondary">
                    Atur Ulang
                </a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Waktu</th>
                        <th>Aplikasi</th>
                        <th>IP Sumber</th>
                        <th>Jenis Kejadian</th>
                        <th>Tingkat Keparahan</th>
                        <th>Tindakan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $severityLabel = match ($log->severity) {
                                'Critical' => 'Kritis',
                                'High' => 'Tinggi',
                                'Medium' => 'Sedang',
                                'Low' => 'Rendah',
                                default => $log->severity ?? '-',
                            };

                            $severityBadge = match ($log->severity) {
                                'High', 'Critical' => 'status-inactive',
                                'Medium' => 'status-warning',
                                default => 'status-neutral',
                            };

                            $actionLabel = match ($log->action_taken) {
                                'Blocked' => 'Diblokir',
                                'IP Throttled' => 'IP Dibatasi',
                                'Access Denied' => 'Akses Ditolak',
                                'Logged' => 'Tercatat',
                                default => $log->action_taken ?? '-',
                            };

                            $actionBadge = in_array($log->action_taken, ['Blocked', 'Allowed'])
                                ? 'status-active'
                                : 'status-neutral';

                            $waktu = $log->occurred_at ?? $log->created_at;
                        @endphp
                        <tr>
                            <td>{{ ($logs->firstItem() ?? 1) + $loop->index }}</td>
                            <td>
                                {{ $waktu ? \Carbon\Carbon::parse($waktu)->locale('id')->translatedFormat('d M Y, H:i:s') : '-' }}
                            </td>
                            <td>{{ $log->application->name ?? '-' }}</td>
                            <td style="font-family:monospace;">{{ $log->source_ip }}</td>
                            <td class="app-name">{{ $log->event_type }}</td>
                            <td>
                                <span class="status {{ $severityBadge }}">
                                    <span class="status-dot"></span>
                                    {{ $severityLabel }}
                                </span>
                            </td>
                            <td>
                                <span class="status {{ $actionBadge }}">
                                    {{ $actionLabel }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <form action="{{ route('logs.destroy', $log) }}"
                                          method="POST"
                                          class="js-confirm-delete"
                                          data-confirm-title="Hapus Catatan Log"
                                          data-confirm-message="Yakin ingin menghapus catatan log ini?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Log">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:35px;">
                                <i class="bi bi-journal-x" style="font-size:28px;"></i>
                                <p style="margin:10px 0 0;">Belum ada data log kejadian keamanan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span>
                Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} log
            </span>
            {{ $logs->links() }}
        </div>
    </section>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="auditConfirmModal" style="display:none;position:fixed;inset:0;background:rgba(2,12,24,0.65);z-index:9999;align-items:center;justify-content:center;padding:16px;">
        <div style="background:#ffffff;color:#0f172a;width:100%;max-width:400px;border-radius:14px;padding:22px;box-shadow:0 20px 50px rgba(0,0,0,0.25);">
            <h4 id="auditConfirmTitle" style="margin:0 0 8px;font-size:18px;font-weight:700;">Konfirmasi Hapus</h4>
            <p id="auditConfirmMessage" style="margin:0 0 20px;font-size:14px;color:#475569;line-height:1.5;">
                Yakin ingin menghapus data ini?
            </p>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button type="button" id="auditConfirmCancel" class="btn btn-secondary">Batal</button>
                <button type="button" id="auditConfirmOk" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('auditConfirmModal');
        const titleEl = document.getElementById('auditConfirmTitle');
        const messageEl = document.getElementById('auditConfirmMessage');
        const cancelBtn = document.getElementById('auditConfirmCancel');
        const okBtn = document.getElementById('auditConfirmOk');
        let pendingForm = null;

        document.querySelectorAll('form.js-confirm-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                pendingForm = form;
                titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Hapus';
                messageEl.textContent = form.dataset.confirmMessage || 'Yakin ingin menghapus data ini?';
                modal.style.display = 'flex';
            });
        });

        cancelBtn.addEventListener('click', function () {
            modal.style.display = 'none';
            pendingForm = null;
        });

        okBtn.addEventListener('click', function () {
            if (pendingForm) {
                const formToSubmit = pendingForm;
                pendingForm = null;
                modal.style.display = 'none';
                formToSubmit.submit();
            }
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                pendingForm = null;
            }
        });
    });
    </script>
@endsection