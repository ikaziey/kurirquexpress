@extends('layouts.app')

@section('title', 'Buat Manifest Baru')

@section('content')
<div class="content-header">
    <div>
        <h1 class="page-title">Buat Manifest Baru</h1>
        <p class="page-subtitle">Pilih paket berstatus SIAP_KIRIM untuk diserahkan ke kurir lokal.</p>
    </div>
    <div>
        <a href="{{ route('manifests.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>

<div class="full-width-grid">
    <div class="glass" style="padding: 32px;">
        <form action="{{ route('manifests.store') }}" method="POST">
            @csrf

            <div class="form-group" style="max-width: 400px;">
                <label for="kurir_nama" class="form-label">Nama Kurir Lokal</label>
                <input type="text" name="kurir_nama" id="kurir_nama" class="form-control" placeholder="Masukkan nama kurir..." required>
            </div>

            <h3 style="font-size: 16px; font-weight: 700; margin-top: 32px; margin-bottom: 16px; color: white;">Pilih Paket (Siap Kirim)</h3>
            
            @if($readyPakets->isEmpty())
                <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); padding: 32px; text-align: center; border-radius: 12px; color: var(--text-secondary);">
                    <p style="font-size: 14px;">Tidak ada paket dengan status <b>SIAP KIRIM</b> saat ini.</p>
                    <p style="font-size: 12px; margin-top: 4px;">Paket akan berstatus SIAP KIRIM setelah customer mengonfirmasi balasan WhatsApp (Balas dengan angka <b>1</b>).</p>
                </div>
            @else
                <div class="table-container" style="margin-bottom: 32px;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="width: 50px;">
                                    <input type="checkbox" id="select-all" onclick="toggleSelectAll(this)" style="width: 18px; height: 18px; cursor: pointer;">
                                </th>
                                <th>No Resi / Ekspedisi</th>
                                <th>Nama Penerima</th>
                                <th>Kecamatan</th>
                                <th>Alamat Lengkap</th>
                                <th>Ongkir Lokal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($readyPakets as $paket)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="paket_ids[]" value="{{ $paket->id }}" class="paket-checkbox" style="width: 18px; height: 18px; cursor: pointer;">
                                    </td>
                                    <td>
                                        <div style="font-weight: 700; color: white;">{{ $paket->no_resi }}</div>
                                        <div style="font-size: 11px; color: var(--text-secondary);">{{ $paket->ekspedisi }}</div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 500;">{{ $paket->customer->nama }}</div>
                                        <div style="font-size: 11px; color: var(--text-secondary);">{{ $paket->customer->no_wa }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-siap" style="font-size: 10px;">{{ $paket->customer->kecamatan }}</span>
                                    </td>
                                    <td>
                                        <div style="font-size: 13px; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $paket->customer->alamat }}">
                                            {{ $paket->customer->alamat }}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #10b981;">Rp {{ number_format($paket->ongkir_lokal, 0, ',', '.') }}</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Manifest & Mulai Pengiriman
                </button>
            @endif
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.paket-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = master.checked;
        });
    }
</script>
@endsection
