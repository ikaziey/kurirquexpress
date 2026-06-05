@extends('layouts.app')

@section('title', 'Detail Manifest ' . $manifest->nomor_manifest)

@section('content')
<div class="content-header">
    <div>
        <h1 class="page-title">Manifest: {{ $manifest->nomor_manifest }}</h1>
        <p class="page-subtitle">Detail manifest pengiriman dan update status kurir.</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('manifests.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        @if($manifest->status == 'dibuat')
            <form action="{{ route('manifests.start', $manifest->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary">
                    🚀 Mulai Pengiriman (Jalan)
                </button>
            </form>
        @elseif($manifest->status == 'jalan')
            <form action="{{ route('manifests.complete', $manifest->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">
                    ✅ Selesaikan Pengiriman (Terkirim)
                </button>
            </form>
        @endif
    </div>
</div>

<div class="dashboard-grid">
    <!-- Left Side: Package list -->
    <div class="glass" style="padding: 32px;">
        <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 20px; color: white;">Daftar Paket ({{ $manifest->total_paket }} Paket)</h3>
        
        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>No Resi</th>
                        <th>Penerima</th>
                        <th>Kecamatan</th>
                        <th>Ongkir Lokal</th>
                        <th>Nilai COD</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalOngkir = 0; $totalCOD = 0; @endphp
                    @foreach($manifest->pakets as $paket)
                        @php 
                            $totalOngkir += $paket->ongkir_lokal; 
                            $totalCOD += $paket->nilai_cod; 
                        @endphp
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: white;">{{ $paket->no_resi }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary);">{{ $paket->ekspedisi }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $paket->customer->nama }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary);">{{ $paket->customer->no_wa }}</div>
                            </td>
                            <td>
                                <span class="badge badge-siap">{{ $paket->customer->kecamatan }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #10b981;">Rp {{ number_format($paket->ongkir_lokal, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">Rp {{ number_format($paket->nilai_cod, 0, ',', '.') }}</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Side: Manifest Info summary cards -->
    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="glass" style="padding: 24px;">
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: white; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                Info Pengiriman
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 14px; font-size: 14px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-secondary);">Kurir Lokal:</span>
                    <strong style="color: white;">{{ $manifest->kurir_nama }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-secondary);">Tanggal Dibuat:</span>
                    <strong style="color: white;">{{ $manifest->tanggal->format('d-M-Y') }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-secondary);">Status Manifest:</span>
                    <span class="badge badge-{{ strtolower($manifest->status === 'dibuat' ? 'siap' : ($manifest->status === 'jalan' ? 'jalan' : 'selesai')) }}">
                        {{ $manifest->status == 'dibuat' ? 'DIPROSES' : ($manifest->status == 'jalan' ? 'DI JALAN' : 'SELESAI') }}
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-secondary);">Admin Pembuat:</span>
                    <strong style="color: white;">{{ $manifest->creator->nama ?? 'Admin Gudang' }}</strong>
                </div>
            </div>
        </div>

        <div class="glass" style="padding: 24px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(6, 182, 212, 0.05));">
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: white; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">
                Ringkasan Keuangan
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 14px; font-size: 14px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-secondary);">Total Ongkir Lokal:</span>
                    <strong style="color: #10b981; font-size: 16px;">Rp {{ number_format($totalOngkir, 0, ',', '.') }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-secondary);">Total Uang COD:</span>
                    <strong style="color: white; font-size: 16px;">Rp {{ number_format($totalCOD, 0, ',', '.') }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--border-color); padding-top: 12px; margin-top: 4px;">
                    <span style="color: white; font-weight: 600;">Estimasi Setoran Kurir:</span>
                    <strong style="color: var(--primary); font-size: 18px;">Rp {{ number_format($totalOngkir + $totalCOD, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
