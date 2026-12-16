@extends('layouts.app')

@section('title', 'AUDITGUARD | Bing')
@section('page-title', 'Dasbor Keamanan')
@section('page-subtitle', 'Ringkasan Keamanan Aplikasi')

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
                <span class="stat-label">Total Aplikasi</span>
                <div class="stat-icon blue">
                    <i class="bi bi-grid-1x2"></i>
                </div>
            </div>
            <div class="stat-number">{{ number_format($totalApplications ?? 0) }}</div>
            <div class="stat-desc">Seluruh aplikasi terdaftar</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Aplikasi Aktif</span>
                <div class="stat-icon green">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#059669;">{{ number_format($activeApplications ?? 0) }}</div>
            <div class="stat-desc">Sedang dipantau sistem</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Tidak Aktif</span>
                <div class="stat-icon red">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
            <div class="stat-number" style="color:#E11D48;">{{ number_format($inactiveApplications ?? 0) }}</div>
            <div class="stat-desc">Perlu pengecekan status</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-label">Akses Cepat</span>
                <div class="stat-icon orange">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>
            <div class="stat-number" style="font-size:20px;margin-top:6px;">
                <a href="{{ route('security.monitoring') }}" class="btn btn-primary btn-sm">
                    Pemantauan
                </a>
            </div>
            <div class="stat-desc">Cek status keamanan terkini</div>
        </div>
    </div>

    <!-- APLIKASI TERBARU -->
    <section class="panel">
        <div class="panel-header">
            <div>
                <h3 class="section-title">Aplikasi Terbaru</h3>
                <p class="section-desc">Daftar aplikasi yang baru ditambahkan atau diperbarui</p>
            </div>
            <a href="{{ route('applications.index') }}" class="btn btn-secondary">
                Lihat Semua
            </a>
        </div>

        <div class="table-wrap">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Aplikasi</th>
                        <th>URL / Endpoint</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentApplications ?? [] as $app)
                        @php
                            $isActive = ($app->status ?? '') === 'active';
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="app-name">{{ $app->name ?? '-' }}</td>
                            <td style="font-family:monospace;">{{ $app->url ?? ($app->base_url ?? '-') }}</td>
                            <td>
                                <span class="status {{ $isActive ? 'status-active' : 'status-inactive' }}">
                                    <span class="status-dot"></span>
                                    {{ $isActive ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('applications.edit', $app) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:35px;">
                                <i class="bi bi-app" style="font-size:28px;"></i>
                                <p style="margin:10px 0 0;">Belum ada aplikasi terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection