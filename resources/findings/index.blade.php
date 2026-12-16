@extends('layouts.app')

@section('title', 'AUDITGUARD | Temuan Keamanan')
@section('page-title', 'Temuan Keamanan')
@section('page-subtitle', 'Identifikasi, tinjau, dan tindak lanjuti temuan kerentanan serta insiden keamanan')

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
                <span class="stat-label">Total Temuan</span>
                <div class="stat-icon blue">
                    <i class="bi bi-bug"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalFindings) }}</div>
            <div class="stat-desc">Seluruh temuan tercatat</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Insiden Kritis</span>
                <div class="stat-icon red">
                    <i class="bi bi-shield-exclamation"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#E11D48;">{{ number_format($criticalCount) }}</div>
            <div class="stat-desc">Butuh penanganan darurat</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tingkat Tinggi</span>
                <div class="stat-icon red">
                    <i class="bi bi-exclamation-octagon"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#E11D48;">{{ number_format($highCount) }}</div>
            <div class="stat-desc">Prioritas mitigasi tinggi</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tingkat Sedang</span>
                <div class="stat-icon orange">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#B77B00;">{{ number_format($mediumCount) }}</div>
            <div class="stat-desc">Perlu evaluasi lanjutan</div>
        </div>
    </div>

    <!-- PANEL FILTER & TABEL TEMUAN -->
    <section class="panel">
        <div class="panel-header">
            <div>
                <h3 class="section-title">Daftar Temuan Keamanan</h3>
                <p class="section-desc">Hasil deteksi pemindaian dan kejadian keamanan yang perlu ditinjau</p>
            </div>
            <a href="{{ route('security.monitoring') }}" class="btn btn-primary">
                <i class="bi bi-radar"></i> Ke Pemantauan Keamanan
            </a>
        </div>

        <form action="{{ route('findings.index') }}" method="GET" class="search-form" style="margin-bottom:20px;">
            <input type="text"
                name="search"
                class="form-control"
                style="max-width:260px;"
                placeholder="Cari temuan, IP, atau aplikasi..."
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
                <option value="Critical" {{ request('severity') === 'Critical' ? 'selected' : '' }}>Kritis</option>
                <option value="High" {{ request('severity') === 'High' ? 'selected' : '' }}>Tinggi</option>
                <option value="Medium" {{ request('severity') === 'Medium' ? 'selected' : '' }}>Sedang</option>
                <option value="Low" {{ request('severity') === 'Low' ? 'selected' : '' }}>Rendah</option>
            </select>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if(request('search') || request('severity') || request('application_id'))
                <a href="{{ route('findings.index') }}" class="btn btn-secondary">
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
                        <th>Jenis Temuan</th>
                        <th>Keparahan</th>
                        <th>Tindakan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($findings as $finding)
                        @php
                            $severityLabel = match ($finding->severity) {
                                'Critical' => 'Kritis',
                                'High' => 'Tinggi',
                                'Medium' => 'Sedang',
                                'Low' => 'Rendah',
                                default => $finding->severity ?? '-',
                            };

                            $severityBadge = match ($finding->severity) {
                                'High', 'Critical' => 'status-inactive',
                                'Medium' => 'status-warning',
                                default => 'status-neutral',
                            };

                            $actionLabel = match ($finding->action_taken) {
                                'Blocked' => 'Diblokir',
                                'IP Throttled' => 'IP Dibatasi',
                                'Access Denied' => 'Akses Ditolak',
                                'Logged' => 'Tercatat',
                                default => $finding->action_taken ?? '-',
                            };

                            $actionBadge = in_array($finding->action_taken, ['Blocked', 'Allowed'])
                                ? 'status-active'
                                : 'status-neutral';

                            $waktu = $finding->occurred_at ?? $finding->created_at;
                        @endphp
                        <tr>
                            <td>{{ ($findings->firstItem() ?? 1) + $loop->index }}</td>
                            <td>
                                {{ $waktu ? \Carbon\Carbon::parse($waktu)->locale('id')->translatedFormat('d M Y, H:i:s') : '-' }}
                            </td>
                            <td>{{ $finding->application->name ?? '-' }}</td>
                            <td style="font-family:monospace;">{{ $finding->source_ip }}</td>
                            <td class="app-name">{{ $finding->event_type }}</td>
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
                                <div class="action-group" style="display:flex;align-items:center;gap:6px;">
                                    @if($finding->action_taken !== 'Blocked')
                                        <form action="{{ route('findings.update-action', $finding) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="action_taken" value="Blocked">
                                            <button type="submit" class="btn btn-secondary btn-sm" title="Tandai Diblokir">
                                                <i class="bi bi-shield-lock"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('findings.destroy', $finding) }}"
                                          method="POST"
                                          class="js-confirm-delete"
                                          data-confirm-title="Hapus Temuan Keamanan"
                                          data-confirm-message="Yakin ingin menghapus temuan keamanan ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Temuan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:35px;">
                                <i class="bi bi-shield-check" style="font-size:28px;"></i>
                                <p style="margin:10px 0 0;">Belum ada temuan keamanan yang sesuai filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <span>
                Menampilkan {{ $findings->firstItem() ?? 0 }} - {{ $findings->lastItem() ?? 0 }} dari {{ $findings->total() }} temuan
            </span>
            {{ $findings->links() }}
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