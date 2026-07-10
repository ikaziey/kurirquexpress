@extends('layouts.app')

@section('title', 'Master Data Pelanggan')

@section('content')
<div class="content-header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 class="page-title">Data Pelanggan</h1>
        <p class="page-subtitle">Kelola data pelanggan pengiriman.</p>
    </div>
</div>

@if ($errors->any())
    <div style="background: var(--danger-glow); border: 1px solid rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 24px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-grid">
    <!-- Left Panel: Form Tambah Data -->
    <div class="glass" style="padding: 32px;">
        <h2 style="font-size: 18px; font-weight: 700; margin-bottom: 20px;">+ Tambah / Edit Pelanggan</h2>
        
        <form action="{{ route('master-resi.store') }}" method="POST">
            @csrf

            <div class="form-group" style="position: relative;">
                <label for="nama" class="form-label">Nama Pelanggan (Pencarian)</label>
                <input type="text" name="nama" id="nama" class="form-control" required placeholder="Ketik nama atau No WA..." autocomplete="off">
                <div id="customer-autocomplete-list" class="autocomplete-items" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 99; background: #1e1e2d; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; max-height: 200px; overflow-y: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.5);">
                </div>
            </div>

            <div style="display: flex; gap: 12px; margin-bottom: 16px;">
                <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <label for="no_wa" class="form-label">Nomor WhatsApp</label>
                    <input type="text" name="no_wa" id="no_wa" class="form-control" required placeholder="08...">
                </div>
                <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <label for="kecamatan" class="form-label">Kecamatan</label>
                    <input type="text" name="kecamatan" id="kecamatan" class="form-control" placeholder="Contoh: Kalianget">
                </div>
            </div>

            <div class="form-group">
                <label for="alamat" class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="2" placeholder="Nama Jalan, RT/RW..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Data</button>
        </form>
    </div>

    <!-- Right Panel: Data Table -->
    <div class="glass" style="padding: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 18px; font-weight: 700;">Daftar Pelanggan</h2>
            <form action="{{ route('master-resi.index') }}" method="GET" style="display: flex; gap: 8px;">
                <input type="text" name="search" class="form-control" placeholder="Cari Nama/WA..." value="{{ $search ?? '' }}" style="padding: 8px 12px; font-size: 13px; width: 220px;">
                @if($search)
                    <a href="{{ route('master-resi.index') }}" class="btn btn-secondary" style="padding: 8px 12px; font-size: 13px;">Clear</a>
                @endif
                <button type="submit" class="btn btn-primary" style="padding: 8px 12px; font-size: 13px;">Cari</button>
            </form>
        </div>

        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>WhatsApp</th>
                        <th>Kecamatan</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $item)
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: white;">{{ $item->nama }}</div>
                            </td>
                            <td>
                                <div>{{ $item->no_wa }}</div>
                            </td>
                            <td>
                                <div>{{ $item->kecamatan }}</div>
                            </td>
                            <td>
                                <div>{{ $item->alamat }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $customers->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Customer Autocomplete Logic
    console.log("Autocomplete Loaded");
    initCustomerAutocomplete('nama', 'customer-autocomplete-list', '{{ route('customers.search') }}', {
        nama: 'nama',
        wa: 'no_wa',
        kecamatan: 'kecamatan',
        alamat: 'alamat'
    });
</script>
@endsection
