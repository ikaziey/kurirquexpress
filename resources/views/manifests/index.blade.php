@extends('layouts.app')

@section('title', 'Manifest Kurir')

@section('content')
<div class="content-header">
    <div>
        <h1 class="page-title">Manifest Pengiriman</h1>
        <p class="page-subtitle">Daftar manifest pengiriman kurir lokal Kurirqu Express Sumenep.</p>
    </div>
    <div>
        <a href="{{ route('manifests.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 20px; height: 20px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Buat Manifest Baru
        </a>
    </div>
</div>

<div class="full-width-grid">
    <div class="glass" style="padding: 32px;">
        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Nomor Manifest</th>
                        <th>Nama Kurir</th>
                        <th>Tanggal</th>
                        <th>Total Paket</th>
                        <th>Status</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($manifests as $manifest)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: white;">{{ $manifest->nomor_manifest }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $manifest->kurir_nama }}</div>
                            </td>
                            <td>
                                <div>{{ $manifest->tanggal->format('d-m-Y') }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #a5b4fc;">{{ $manifest->total_paket }} Paket</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ strtolower($manifest->status === 'dibuat' ? 'siap' : ($manifest->status === 'jalan' ? 'jalan' : 'selesai')) }}">
                                    {{ $manifest->status == 'dibuat' ? 'DIPROSES' : ($manifest->status == 'jalan' ? 'DI JALAN' : 'SELESAI') }}
                                </span>
                            </td>
                            <td>
                                <div style="font-size: 13px; color: var(--text-secondary);">{{ $manifest->creator->nama ?? 'Admin' }}</div>
                            </td>
                            <td>
                                <a href="{{ route('manifests.show', $manifest->id) }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 13px;">
                                    Detail & Update
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                Belum ada manifest dibuat. Silakan buat manifest untuk mulai pengiriman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $manifests->links() }}
        </div>
    </div>
</div>
@endsection
