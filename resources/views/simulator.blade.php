@extends('layouts.app')

@section('title', 'WhatsApp Simulator')

@section('styles')
<style>
    .simulator-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 32px;
        flex-grow: 1;
    }

    .customer-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-height: 600px;
        overflow-y: auto;
    }

    .customer-card {
        padding: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: var(--transition);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.02);
    }

    .customer-card.active, .customer-card:hover {
        background: rgba(99, 102, 241, 0.1);
        border-color: rgba(99, 102, 241, 0.3);
    }

    .simulator-workspace {
        display: flex;
        gap: 40px;
        align-items: flex-start;
    }

    .workflow-log-card {
        flex-grow: 1;
        padding: 24px;
    }

    .step-indicator {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 24px;
        position: relative;
    }

    .step-indicator:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 18px;
        top: 36px;
        bottom: -16px;
        width: 2px;
        background: var(--border-color);
    }

    .step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        flex-shrink: 0;
    }

    .step-number.completed {
        background: var(--success-glow);
        color: var(--success);
        border: 1px solid var(--success);
    }

    .step-number.active {
        background: var(--primary-glow);
        color: var(--primary);
        border: 1px solid var(--primary);
    }

    .step-number.pending {
        background: rgba(255,255,255,0.05);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }

    .step-content h4 {
        font-size: 14px;
        font-weight: 700;
        color: white;
        margin-bottom: 4px;
    }

    .step-content p {
        font-size: 12px;
        color: var(--text-secondary);
        line-height: 1.4;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <div>
        <h1 class="page-title">WhatsApp Simulator Gateway</h1>
        <p class="page-subtitle">Simulasikan pengiriman notifikasi, respons customer (1/2), dan reminder di satu layar.</p>
    </div>
</div>

<div class="simulator-grid">
    <!-- Left Sidebar: Customers selector -->
    <div class="glass" style="padding: 24px; display: flex; flex-direction: column; gap: 20px;">
        <h3 style="font-size: 16px; font-weight: 700; color: white;">Customer Aktif</h3>
        
        <div class="customer-list">
            @forelse($customers as $cust)
                @php 
                    $latestPaket = $cust->pakets->first();
                    $isActive = ($activeCustomer->id ?? null) == $cust->id;
                @endphp
                <a href="?customer_id={{ $cust->id }}" style="text-decoration: none; color: inherit;">
                    <div class="customer-card {{ $isActive ? 'active' : '' }}">
                        <div class="user-avatar" style="border-color: {{ $latestPaket && $latestPaket->status == 'DITERIMA' ? 'var(--warning)' : 'var(--success)' }}">
                            {{ substr($cust->nama, 0, 1) }}
                        </div>
                        <div style="flex-grow: 1; overflow: hidden;">
                            <div style="font-weight: 600; font-size: 14px; white-space: nowrap; text-overflow: ellipsis; overflow: hidden; color: white;">
                                {{ $cust->nama }}
                            </div>
                            <div style="font-size: 11px; color: var(--text-secondary); margin-top: 2px;">
                                WA: {{ $cust->no_wa }}
                            </div>
                            @if($latestPaket)
                                <div style="margin-top: 6px;">
                                    <span class="badge badge-{{ strtolower($latestPaket->status === 'SIAP_KIRIM' ? 'siap' : ($latestPaket->status === 'SEDANG_DIKIRIM' ? 'jalan' : ($latestPaket->status === 'DITERIMA' ? 'diterima' : ($latestPaket->status === 'TERKIRIM' ? 'selesai' : ($latestPaket->status === 'RETUR' ? 'retur' : 'pending'))))) }}" style="font-size: 8px; padding: 2px 6px;">
                                        {{ $latestPaket->status }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <p style="text-align: center; color: var(--text-secondary); font-size: 13px; padding: 20px;">
                    Belum ada data customer. Scan paket terlebih dahulu di Warehouse Panel.
                </p>
            @endforelse
        </div>
    </div>

    <!-- Right Side: Phone simulator and logs -->
    @if($activeCustomer)
        <div class="simulator-workspace">
            <!-- Mobile Phone Mockup -->
            <div class="phone-mockup">
                <div class="phone-screen">
                    <!-- WhatsApp Chat Header -->
                    <div class="phone-header">
                        <div class="phone-header-avatar">
                            KQ
                        </div>
                        <div class="phone-header-info">
                            <div class="phone-header-name">Kurirqu Express</div>
                            <div class="phone-header-status">Online</div>
                        </div>
                    </div>

                    <!-- Chat conversation area -->
                    <div class="chat-container" id="chat-container">
                        @foreach($chatLogs as $log)
                            @php 
                                // Direction is relative to the customer's phone view:
                                // OUTBOUND (from system to customer) -> appears on the left as a message from system
                                // INBOUND (from customer to system) -> appears on the right as a message sent by customer
                                $isSystem = $log->tipe === 'notifikasi' || $log->tipe === 'reminder' || ($log->tipe === 'chatbot' && $log->status === 'sent' && !$log->respons);
                                // Wait, to simplify:
                                // Let's check direction: in FonnteService, we log with direction / status.
                                // If response is filled in log, it means it was inbound text.
                                // Or check if tipe is notifikasi, reminder, or chatbot where status is 'sent' / 'delivered' and respons is null.
                                $msgDirection = ($log->tipe === 'chatbot' && $log->respons) ? 'inbound' : 'outbound';
                            @endphp
                            <div class="chat-message {{ $msgDirection }}">
                                {!! nl2br(e($log->pesan)) !!}
                                <div class="chat-message-time">
                                    {{ $log->created_at->format('H:i') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Chat quick response buttons (Choice 1 & 2 simulator) -->
                    @if($activePaket && $activePaket->status === 'DITERIMA')
                        <div style="background: rgba(31, 41, 55, 0.95); padding: 8px 12px; border-top: 1px solid var(--border-color); display: flex; gap: 8px; justify-content: center;">
                            <form action="{{ route('simulator.webhook') }}" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="sender" value="{{ $activeCustomer->no_wa }}">
                                <input type="hidden" name="message" value="1">
                                <button type="submit" class="btn btn-success" style="width: 100%; padding: 8px; font-size: 11px;">
                                    Option 1 (Teruskan)
                                </button>
                            </form>
                            <form action="{{ route('simulator.webhook') }}" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="sender" value="{{ $activeCustomer->no_wa }}">
                                <input type="hidden" name="message" value="2">
                                <button type="submit" class="btn btn-danger" style="width: 100%; padding: 8px; font-size: 11px;">
                                    Option 2 (Retur)
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Phone Footer Message Box -->
                    <form action="{{ route('simulator.webhook') }}" method="POST">
                        @csrf
                        <input type="hidden" name="sender" value="{{ $activeCustomer->no_wa }}">
                        <div class="phone-footer">
                            <input type="text" name="message" class="chat-input" placeholder="Ketik pesan balasan (1 atau 2)..." required>
                            <button type="submit" class="chat-send-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px;">
                                    <path d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Pipeline Log View -->
            <div class="glass workflow-log-card">
                <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 24px; color: white;">Status Pipeline Paket</h3>

                @if($activePaket)
                    @php 
                        $step1 = true;
                        $step2 = true;
                        $step3 = true;
                        $step4 = $activePaket->wa_status !== 'pending';
                        $step5 = $activePaket->wa_status === 'replied' || $activePaket->status !== 'DITERIMA';
                        $step6 = $activePaket->status === 'SIAP_KIRIM' || $activePaket->status === 'SEDANG_DIKIRIM' || $activePaket->status === 'TERKIRIM';
                        $step7 = $activePaket->status === 'RETUR';
                        $step8 = $activePaket->status === 'TERKIRIM';
                    @endphp
                    
                    <div class="step-indicator">
                        <div class="step-number completed">1</div>
                        <div class="step-content">
                            <h4>Paket Masuk Gudang (Scan)</h4>
                            <p>Paket resi <b>{{ $activePaket->no_resi }}</b> diterima di Sumenep via scan <b>{{ $activePaket->scan_metode }}</b> pada {{ $activePaket->tgl_diterima->format('d-m-Y H:i') }}.</p>
                        </div>
                    </div>

                    <div class="step-indicator">
                        <div class="step-number completed">2</div>
                        <div class="step-content">
                            <h4>Pencatatan Data AI</h4>
                            <p>AI memetakan pengiriman ke <b>Kec. {{ $activePaket->customer->kecamatan }}</b> dengan ongkir lokal sebesar <b>Rp {{ number_format($activePaket->ongkir_lokal, 0, ',', '.') }}</b>.</p>
                        </div>
                    </div>

                    <div class="step-indicator">
                        <div class="step-number {{ $step4 ? 'completed' : 'active' }}">3</div>
                        <div class="step-content">
                            <h4>WhatsApp Notifikasi Terkirim (&lt; 3 Detik)</h4>
                            <p>WhatsApp pertama dikirim. Status Fonnte: <span style="font-weight:bold; color:var(--info);">{{ $activePaket->wa_status }}</span>.</p>
                            @if($activePaket->status === 'DITERIMA')
                                <form action="{{ route('simulator.trigger-reminder', $activePaket->id) }}" method="POST" style="margin-top: 8px;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 11px;">
                                        ⏱️ Simulasikan Waktu +2 Jam (Kirim Reminder)
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="step-indicator">
                        <div class="step-number {{ $step5 ? 'completed' : ($step4 ? 'active' : 'pending') }}">4</div>
                        <div class="step-content">
                            <h4>Menunggu Konfirmasi Customer</h4>
                            <p>Customer harus membalas chat dengan pilihan <b>1</b> (Kirim) atau <b>2</b> (Retur).</p>
                        </div>
                    </div>

                    <div class="step-indicator">
                        <div class="step-number {{ ($step6 || $step7) ? 'completed' : 'pending' }}">5</div>
                        <div class="step-content">
                            <h4>Cabang Logistik Dipilih</h4>
                            @if($step6)
                                <p style="color: var(--success); font-weight: 500;">➔ Paket disetujui untuk DITERUSKAN. Status berubah menjadi <b>{{ $activePaket->status }}</b>.</p>
                            @elseif($step7)
                                <p style="color: var(--danger); font-weight: 500;">➔ Paket disetujui untuk DIRETUR. Data retur dibuat dan label siap dicetak.</p>
                            @else
                                <p>Menunggu respons customer...</p>
                            @endif
                        </div>
                    </div>
                @else
                    <p style="color: var(--text-secondary); font-size: 13px;">Tidak ada paket aktif untuk customer ini.</p>
                @endif
            </div>
        </div>
    @else
        <div class="glass" style="padding: 40px; text-align: center; color: var(--text-secondary);">
            <p>Silakan pilih customer aktif dari daftar kiri untuk membuka simulator chat WhatsApp.</p>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Scroll chat window to bottom on load
    window.onload = function() {
        const container = document.getElementById('chat-container');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }
</script>
@endsection
