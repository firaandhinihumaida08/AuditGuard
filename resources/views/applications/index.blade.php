@extends('layouts.app')

@section('title', 'AUDITGUARD | Bing')
@section('page-title', 'Inventaris Aplikasi')
@section('page-subtitle', 'Kelola dan pantau aplikasi terdaftar')

@section('content')
    @if(session('status') || session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">
            {{ session('status') ?? session('success') }}
        </div>
    @endif

    <!-- PANEL INVENTARIS APLIKASI -->
    <section class="panel">
        <div class="panel-header">
            <div>
                <h3 class="section-title">Daftar Aplikasi Terdaftar</h3>
                <p class="section-desc">Kelola seluruh aplikasi yang terhubung ke sistem pemantauan keamanan AUDITGUARD</p>
            </div>
            <a href="{{ route('applications.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Aplikasi
            </a>
        </div>

        <form action="{{ route('applications.index') }}" method="GET" class="search-form" style="margin-bottom:20px;">
            <input type="text"
                name="search"
                class="form-control"
                style="max-width:280px;"
                placeholder="Cari nama aplikasi atau URL..."
                value="{{ request('search') }}">

            <select name="status" class="form-control" style="max-width:180px;">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>

            @if(request('search') || request('status'))
                <a href="{{ route('applications.index') }}" class="btn btn-secondary">
                    Atur Ulang
                </a>
            @endif
        </form>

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
                    @forelse ($applications as $app)
                        @php
                            $isActive = ($app->status ?? '') === 'active';
                        @endphp
                        <tr>
                            <td>{{ method_exists($applications, 'firstItem') ? ($applications->firstItem() ?? 1) + $loop->index : $loop->iteration }}</td>
                            <td class="app-name">{{ $app->name ?? '-' }}</td>
                            <td style="font-family:monospace;">{{ $app->url ?? ($app->base_url ?? '-') }}</td>
                            <td>
                                <span class="status {{ $isActive ? 'status-active' : 'status-inactive' }}">
                                    <span class="status-dot"></span>
                                    {{ $isActive ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('applications.edit', $app) }}" class="btn btn-secondary btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('applications.destroy', $app) }}"
                                          method="POST"
                                          class="js-confirm-delete"
                                          data-confirm-title="Hapus Aplikasi"
                                          data-confirm-message="Yakin ingin menghapus aplikasi {{ $app->name }}?">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:35px;">
                                <i class="bi bi-inbox" style="font-size:28px;"></i>
                                <p style="margin:10px 0 0;">Belum ada data aplikasi yang ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($applications, 'links'))
            <div class="pagination">
                <span>
                    Menampilkan {{ $applications->firstItem() ?? 0 }} - {{ $applications->lastItem() ?? 0 }} dari {{ $applications->total() }} aplikasi
                </span>
                {{ $applications->links() }}
            </div>
        @endif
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