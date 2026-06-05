@extends('layouts.app')

@section('title', 'Data Retur Paket')

@section('content')
<div class="content-header">
    <div>
        <h1 class="page-title">Data Retur Paket</h1>
        <p class="page-subtitle">Daftar paket yang dikembalikan oleh customer ke ekspedisi asal.</p>
    </div>
</div>

<div class="full-width-grid">
    <div class="glass" style="padding: 32px;">
        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>No Resi Asal</th>
                        <th>Customer</th>
                        <th>Alasan Retur</th>
                        <th>Resi Balik (Retur)</th>
                        <th>Status Retur</th>
                        <th>Cetak</th>
                        <th>Aksi / Update</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returs as $retur)
                        <tr>
                            <td>
                                <div style="font-weight: 700; color: white;">{{ $retur->paket->no_resi }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary);">Ekspedisi: {{ $retur->paket->ekspedisi }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $retur->paket->customer->nama }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary);">WA: {{ $retur->paket->customer->no_wa }}</div>
                            </td>
                            <td>
                                <div style="font-size: 13px; max-width: 200px; line-height: 1.3;">{{ $retur->alasan }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary); margin-top: 2px;">Diproses: {{ $retur->tgl_retur->format('d-m-Y H:i') }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #a5b4fc;">{{ $retur->no_resi_retur ?: '-' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-{{ $retur->status == 'MENUNGGU' ? 'pending' : ($retur->status == 'DIKIRIM' ? 'jalan' : 'selesai') }}">
                                    {{ $retur->status }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="font-size: 13px; color: {{ $retur->label_dicetak ? 'var(--success)' : 'var(--danger)' }}">
                                        {{ $retur->label_dicetak ? 'Sudah Cetak' : 'Belum Cetak' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <a href="{{ route('returs.print', $retur->id) }}" target="_blank" class="btn btn-success" style="padding: 6px 12px; font-size: 12px; text-decoration: none;">
                                        🖨️ Print Label
                                    </a>

                                    <form action="{{ route('returs.update-status', $retur->id) }}" method="POST" style="display: flex; gap: 4px;">
                                        @csrf
                                        <input type="text" name="no_resi_retur" placeholder="Resi retur baru..." value="{{ $retur->no_resi_retur }}" class="form-control" style="padding: 6px; font-size: 11px; width: 120px; border-radius: 6px;">
                                        <select name="status" class="form-control" style="padding: 6px; font-size: 11px; width: 90px; border-radius: 6px;" onchange="this.form.submit()">
                                            <option value="MENUNGGU" {{ $retur->status == 'MENUNGGU' ? 'selected' : '' }}>MENUNGGU</option>
                                            <option value="DIKIRIM" {{ $retur->status == 'DIKIRIM' ? 'selected' : '' }}>DIKIRIM</option>
                                            <option value="SELESAI" {{ $retur->status == 'SELESAI' ? 'selected' : '' }}>SELESAI</option>
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                Belum ada data paket retur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $returs->links() }}
        </div>
    </div>
</div>
@endsection
