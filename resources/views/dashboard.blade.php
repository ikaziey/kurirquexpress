@extends('layouts.app')

@section('title', 'Warehouse Panel')

@section('content')
<div class="content-header">
    <div>
        <h1 class="page-title">Warehouse Panel</h1>
        <p class="page-subtitle">Penerimaan paket gudang Sumenep & integrasi WhatsApp otomatis.</p>
    </div>
</div>

<!-- Stats Counter Grid -->
<div class="stats-grid">
    <div class="stat-card glass glass-interactive">
        <div class="stat-header">
            <span>Total Paket</span>
            <div class="stat-icon color-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $stats['total'] }}</div>
    </div>
    
    <div class="stat-card glass glass-interactive">
        <div class="stat-header">
            <span>Diterima</span>
            <div class="stat-icon color-info">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $stats['diterima'] }}</div>
    </div>

    <div class="stat-card glass glass-interactive">
        <div class="stat-header">
            <span>Siap Kirim</span>
            <div class="stat-icon color-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $stats['siap_kirim'] }}</div>
    </div>

    <div class="stat-card glass glass-interactive">
        <div class="stat-header">
            <span>Sedang Dikirim</span>
            <div class="stat-icon color-warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $stats['sedang_dikirim'] }}</div>
    </div>

    <div class="stat-card glass glass-interactive">
        <div class="stat-header">
            <span>Retur</span>
            <div class="stat-icon color-danger">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                </svg>
            </div>
        </div>
        <div class="stat-value">{{ $stats['retur'] }}</div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Left Panel: Scanner and Ingest -->
    <div class="glass" style="padding: 32px;">
        <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 24px;">Registrasi / Scan Paket</h2>

        <!-- Scan Tabs -->
        <div style="display: flex; gap: 8px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; margin-bottom: 24px;">
            <button onclick="switchTab('ai')" id="tab-ai-btn" class="btn btn-secondary" style="padding: 10px 16px; font-size: 13px;">
                🧠 AI Scan Resi (Kamera/Gambar)
            </button>
            <button onclick="switchTab('manual')" id="tab-manual-btn" class="btn btn-secondary" style="padding: 10px 16px; font-size: 13px;">
                ⌨️ Scanner USB / Input Manual
            </button>
        </div>

        @if ($errors->has('error'))
            <div style="background: var(--danger-glow); border: 1px solid rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 24px;">
                {{ $errors->first('error') }}
            </div>
        @endif

        <!-- AI Scan Tab Content -->
        <div id="tab-ai-content">
            <form action="{{ route('pakets.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="scan_metode" value="kamera">

                <div class="form-group">
                    <label class="form-label">Ambil Foto / Upload Gambar Resi</label>
                    <div class="scan-area" onclick="document.getElementById('receipt_image').click()">
                        <div class="scan-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 32px; height: 32px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.115-.744.074-1.08-.039M2.201 13.9a3.75 3.75 0 0 0 4.148 4.149M12 21a9.003 9.003 0 0 0 8.354-5.646M2.063 8.384a9.003 9.003 0 0 1 8.354-5.646M12 3a9 9 0 0 0-8.354 5.646M21.937 15.616a9 9 0 0 0-8.354 5.646M12 21a9.003 9.003 0 0 1-8.354-5.646M12 3a9.003 9.003 0 0 1 8.354 5.646M12 21v-3m0 3a9 9 0 0 0 8.354-5.646M12 3v3m0-3A9.003 9.003 0 0 0 3.646 8.646M12 3a9 9 0 0 1 8.354 5.646m0 0a3.75 3.75 0 0 1-4.148 4.149M21.937 15.616A9.003 9.003 0 0 1 12 21M21.937 15.616a9 9 0 0 0-8.354-5.646m8.354 5.646V12m0 0a3.75 3.75 0 0 0-4.148-4.149" />
                            </svg>
                        </div>
                        <p style="font-weight: 600; font-size: 14px; margin-bottom: 4px;">Pilih Gambar Resi</p>
                        <p style="color: var(--text-secondary); font-size: 12px;">Mendukung PNG, JPG atau JPEG hingga 5MB</p>
                        <input type="file" name="receipt_image" id="receipt_image" style="display: none;" onchange="previewImage(this)" required>
                    </div>
                </div>

                <!-- Preview Area -->
                <div id="image-preview-container" style="display: none; margin-bottom: 20px; text-align: center;">
                    <img id="image-preview" src="#" alt="Preview" style="max-height: 220px; border-radius: 8px; border: 1px solid var(--border-color); box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                </div>

                <div style="background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.15); padding: 16px; border-radius: 12px; margin-bottom: 24px;">
                    <p style="font-size: 13px; font-weight: 500; color: #a5b4fc; display: flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 1 1 1.063 1.062L12 13.009v1.491m0-7.496H12m.007 11.75c4.97 0 9-4.03 9-9s-4.03-9-9-9-9 4.03-9 9 4.03 9 9 9Z" />
                        </svg>
                        Informasi AI Scanner
                    </p>
                    <p style="font-size: 12px; color: var(--text-secondary); margin-top: 6px; line-height: 1.4;">
                        Sistem AI akan membaca teks label, mendeteksi nomor resi, nominal COD, nama customer, nomor WhatsApp, alamat lengkap, dan memetakan kecamatan di Sumenep secara otomatis.
                    </p>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Kirim & Proses AI OCR
                </button>
            </form>
        </div>

        <!-- Manual Scan Tab Content -->
        <div id="tab-manual-content" style="display: none;">
            <form action="{{ route('pakets.store') }}" method="POST">
                @csrf
                <input type="hidden" name="scan_metode" id="manual_scan_metode" value="usb_scanner">

                <div style="display: flex; gap: 8px; margin-bottom: 20px;">
                    <button type="button" onclick="setManualSubMetode('usb_scanner')" id="sub-usb-btn" class="btn btn-primary" style="flex-grow: 1; padding: 10px; font-size: 12px;">
                        📟 Barcode Scanner (USB)
                    </button>
                    <button type="button" onclick="setManualSubMetode('manual')" id="sub-manual-btn" class="btn btn-secondary" style="flex-grow: 1; padding: 10px; font-size: 12px;">
                        ✍️ Formulir Input Manual
                    </button>
                </div>

                <div class="form-group">
                    <label for="no_resi" class="form-label">Nomor Resi Nasional</label>
                    <input type="text" name="no_resi" id="no_resi" class="form-control" placeholder="Scan barcode resi di sini..." required>
                </div>

                <!-- Hidden form sections for USB Scanner (which automatically gets submitted or requires key fields) -->
                <div id="manual-fields-container">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="ekspedisi" class="form-label">Ekspedisi</label>
                            <select name="ekspedisi" id="ekspedisi" class="form-control">
                                <option value="JNT">J&T Express</option>
                                <option value="JNE">JNE Express</option>
                                <option value="SICEPAT">SiCepat</option>
                                <option value="SHOPEE_EXPRESS">Shopee Express</option>
                                <option value="LAZADA_EXPRESS">Lazada Express</option>
                                <option value="ANTERAJA">Anteraja</option>
                                <option value="NINJA_EXPRESS">Ninja Express</option>
                                <option value="POS_INDONESIA">Pos Indonesia</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nilai_cod" class="form-label">Nilai COD (Rp)</label>
                            <input type="number" name="nilai_cod" id="nilai_cod" class="form-control" value="0" min="0">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customer_nama" class="form-label">Nama Lengkap Customer</label>
                        <input type="text" name="customer_nama" id="customer_nama" class="form-control" placeholder="Nama Penerima">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_wa" class="form-label">No. WhatsApp Customer</label>
                            <input type="text" name="customer_wa" id="customer_wa" class="form-control" placeholder="Contoh: 0878xxxxxx">
                        </div>
                        <div class="form-group">
                            <label for="customer_kecamatan" class="form-label">Kecamatan (Di Sumenep)</label>
                            <input type="text" name="customer_kecamatan" id="customer_kecamatan" class="form-control" placeholder="Contoh: Kalianget, Bluto, Rubaru">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customer_alamat" class="form-label">Alamat Lengkap</label>
                        <textarea name="customer_alamat" id="customer_alamat" class="form-control" rows="2" placeholder="Nama jalan, RT/RW, nomor rumah..."></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                    Simpan & Kirim Notifikasi WA
                </button>
            </form>
        </div>
    </div>

    <!-- Right Panel: Package Monitor Board -->
    <div class="glass" style="padding: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: 700;">Paket Terbaru</h2>
            <form action="{{ route('dashboard') }}" method="GET" style="display: flex; gap: 8px;">
                <input type="text" name="search" class="form-control" placeholder="Cari Resi/Nama/WA..." value="{{ $search ?? '' }}" style="padding: 8px 12px; font-size: 13px; width: 180px;">
                <select name="status" class="form-control" style="padding: 8px 12px; font-size: 13px; width: 120px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="DITERIMA" {{ ($status ?? '') == 'DITERIMA' ? 'selected' : '' }}>DITERIMA</option>
                    <option value="SIAP_KIRIM" {{ ($status ?? '') == 'SIAP_KIRIM' ? 'selected' : '' }}>SIAP KIRIM</option>
                    <option value="SEDANG_DIKIRIM" {{ ($status ?? '') == 'SEDANG_DIKIRIM' ? 'selected' : '' }}>DIKIRIM</option>
                    <option value="TERKIRIM" {{ ($status ?? '') == 'TERKIRIM' ? 'selected' : '' }}>TERKIRIM</option>
                    <option value="RETUR" {{ ($status ?? '') == 'RETUR' ? 'selected' : '' }}>RETUR</option>
                </select>
                @if($search || $status)
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary" style="padding: 8px 12px; font-size: 13px;">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-container">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Paket / Resi</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>WA Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pakets as $paket)
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: white;">{{ $paket->no_resi }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary); margin-top: 2px;">
                                    {{ $paket->ekspedisi }} | COD: Rp {{ number_format($paket->nilai_cod, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 500;">{{ $paket->customer->nama }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary);">
                                    WA: {{ $paket->customer->no_wa }} (Kec. {{ $paket->customer->kecamatan }})
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-{{ strtolower($paket->status === 'SIAP_KIRIM' ? 'siap' : ($paket->status === 'SEDANG_DIKIRIM' ? 'jalan' : ($paket->status === 'DITERIMA' ? 'diterima' : ($paket->status === 'TERKIRIM' ? 'selesai' : ($paket->status === 'RETUR' ? 'retur' : 'pending'))))) }}">
                                    {{ $paket->status }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <span style="width: 8px; height: 8px; border-radius: 50%; display: inline-block; background-color: {{ $paket->wa_status == 'replied' ? 'var(--success)' : ($paket->wa_status == 'delivered' ? 'var(--info)' : ($paket->wa_status == 'failed' ? 'var(--danger)' : 'var(--warning)')) }}"></span>
                                    <span style="font-size: 12px; font-weight: 500; text-transform: uppercase;">{{ $paket->wa_status }}</span>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    @if($paket->status == 'DITERIMA')
                                        <!-- Fast Forward / Trigger Reminder -->
                                        <form action="{{ route('simulator.trigger-reminder', $paket->id) }}" method="POST" title="Simulasikan 2 Jam Lewat (Reminder)">
                                            @csrf
                                            <button type="submit" class="btn btn-secondary btn-icon" style="padding: 6px 10px;">
                                                ⏱️ +2H Reminder
                                            </button>
                                        </form>
                                    @endif

                                    @if($paket->status == 'RETUR')
                                        @if($paket->retur)
                                            <a href="{{ route('returs.print', $paket->retur->id) }}" target="_blank" class="btn btn-success" style="padding: 6px 12px; font-size: 12px; text-decoration: none;">
                                                🖨️ Cetak Retur
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 40px;">
                                Tidak ada data paket ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $pakets->links() }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchTab(tab) {
        const tabAiBtn = document.getElementById('tab-ai-btn');
        const tabManualBtn = document.getElementById('tab-manual-btn');
        const tabAiContent = document.getElementById('tab-ai-content');
        const tabManualContent = document.getElementById('tab-manual-content');

        if (tab === 'ai') {
            tabAiBtn.classList.remove('btn-secondary');
            tabAiBtn.classList.add('btn-primary');
            tabManualBtn.classList.remove('btn-primary');
            tabManualBtn.classList.add('btn-secondary');
            tabAiContent.style.display = 'block';
            tabManualContent.style.display = 'none';
        } else {
            tabManualBtn.classList.remove('btn-secondary');
            tabManualBtn.classList.add('btn-primary');
            tabAiBtn.classList.remove('btn-primary');
            tabAiBtn.classList.add('btn-secondary');
            tabAiContent.style.display = 'none';
            tabManualContent.style.display = 'block';
        }
    }

    function setManualSubMetode(method) {
        const subUsbBtn = document.getElementById('sub-usb-btn');
        const subManualBtn = document.getElementById('sub-manual-btn');
        const scanMethodInput = document.getElementById('manual_scan_metode');
        const resiInput = document.getElementById('no_resi');

        if (method === 'usb_scanner') {
            subUsbBtn.classList.remove('btn-secondary');
            subUsbBtn.classList.add('btn-primary');
            subManualBtn.classList.remove('btn-primary');
            subManualBtn.classList.add('btn-secondary');
            scanMethodInput.value = 'usb_scanner';
            
            // For scanner, hide fields since scanner populates resi number automatically
            // Let the form be focused on receipt field
            resiInput.placeholder = "Scan barcode resi di sini...";
            resiInput.focus();
        } else {
            subManualBtn.classList.remove('btn-secondary');
            subManualBtn.classList.add('btn-primary');
            subUsbBtn.classList.remove('btn-primary');
            subUsbBtn.classList.add('btn-secondary');
            scanMethodInput.value = 'manual';
            resiInput.placeholder = "Masukkan No Resi secara manual...";
        }
    }

    function previewImage(input) {
        const previewContainer = document.getElementById('image-preview-container');
        const previewImage = document.getElementById('image-preview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Set default view state
    switchTab('ai');
    setManualSubMetode('usb_scanner');
</script>
@endsection
