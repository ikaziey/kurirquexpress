<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Retur - {{ $retur->paket->no_resi }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #ffffff;
            color: #000000;
            margin: 0;
            padding: 10px;
            display: flex;
            justify-content: center;
        }

        .label-card {
            width: 380px; /* Standard 100mm/4inch thermal width */
            border: 3px solid #000000;
            padding: 15px;
            box-sizing: border-box;
            background: #ffffff;
        }

        .label-header {
            text-align: center;
            border-bottom: 2px solid #000000;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .label-header h1 {
            font-size: 20px;
            margin: 0;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .label-header p {
            font-size: 11px;
            margin: 3px 0 0 0;
            text-transform: uppercase;
        }

        .barcode-section {
            text-align: center;
            padding: 10px 0;
            border-bottom: 2px solid #000000;
            margin-bottom: 12px;
        }

        .mock-barcode {
            height: 60px;
            display: flex;
            justify-content: center;
            gap: 2px;
            margin-bottom: 6px;
        }

        .mock-barcode div {
            background-color: #000000;
            height: 100%;
        }

        .resi-text {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .route-info {
            display: flex;
            border-bottom: 2px solid #000000;
            margin-bottom: 12px;
            font-size: 12px;
        }

        .route-col {
            flex: 1;
            padding: 6px 0;
        }

        .route-col:first-child {
            border-right: 2px solid #000000;
            padding-right: 10px;
        }

        .route-col:last-child {
            padding-left: 10px;
        }

        .section-title {
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            text-decoration: underline;
            margin-bottom: 4px;
        }

        .address-box {
            border-bottom: 2px solid #000000;
            padding-bottom: 10px;
            margin-bottom: 12px;
            font-size: 12px;
            line-height: 1.4;
        }

        .reason-box {
            background: #f0f0f0;
            border: 1px dashed #000000;
            padding: 8px;
            font-size: 11px;
            margin-top: 10px;
        }

        .footer-note {
            text-align: center;
            font-size: 10px;
            margin-top: 15px;
            color: #555555;
            border-top: 1px solid #000000;
            padding-top: 8px;
        }

        /* Hide buttons during print */
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            .label-card {
                border: 3px solid #000000;
            }
        }
    </style>
</head>
<body>
    <div style="display: flex; flex-direction: column; align-items: center; gap: 15px;">
        <!-- Control buttons -->
        <div class="no-print" style="width: 380px; display: flex; gap: 10px; justify-content: space-between;">
            <button onclick="window.history.back()" style="padding: 10px 15px; background: #e0e0e0; border: none; cursor: pointer; font-weight: bold;">
                ⬅️ Kembali
            </button>
            <button onclick="window.print()" style="padding: 10px 20px; background: #000000; color: #ffffff; border: none; cursor: pointer; font-weight: bold;">
                🖨️ Cetak Sekarang
            </button>
        </div>

        <!-- Thermal Label Content -->
        <div class="label-card">
            <div class="label-header">
                <h1>KURIRQU EXPRESS</h1>
                <p>Gudang Sumenep - Layanan Retur Paket</p>
            </div>

            <div class="barcode-section">
                <!-- Generate a mock barcode of varying widths -->
                <div class="mock-barcode">
                    <div style="width: 2px;"></div>
                    <div style="width: 4px;"></div>
                    <div style="width: 1px;"></div>
                    <div style="width: 3px;"></div>
                    <div style="width: 1px;"></div>
                    <div style="width: 5px;"></div>
                    <div style="width: 2px;"></div>
                    <div style="width: 3px;"></div>
                    <div style="width: 1px;"></div>
                    <div style="width: 4px;"></div>
                    <div style="width: 2px;"></div>
                    <div style="width: 1px;"></div>
                    <div style="width: 3px;"></div>
                    <div style="width: 5px;"></div>
                    <div style="width: 2px;"></div>
                    <div style="width: 1px;"></div>
                    <div style="width: 4px;"></div>
                    <div style="width: 3px;"></div>
                    <div style="width: 2px;"></div>
                    <div style="width: 1px;"></div>
                    <div style="width: 5px;"></div>
                </div>
                <div class="resi-text">{{ $retur->no_resi_retur ?: 'RTN-' . $retur->paket->no_resi }}</div>
            </div>

            <div class="route-info">
                <div class="route-col">
                    <div class="section-title">Ekspedisi Asal</div>
                    <strong>{{ $retur->paket->ekspedisi }}</strong>
                </div>
                <div class="route-col">
                    <div class="section-title">Resi Original</div>
                    <div>{{ $retur->paket->no_resi }}</div>
                </div>
            </div>

            <div class="address-box">
                <div class="section-title">Penerima Retur (Seller)</div>
                <strong>HUB EKSPEDISI ASAL (SUMENEP)</strong><br>
                Ditujukan kembali ke Pengirim / Seller melalui Kantor Cabang {{ $retur->paket->ekspedisi }} Sumenep
            </div>

            <div class="address-box">
                <div class="section-title">Pengirim Paket (Customer)</div>
                <strong>{{ $retur->paket->customer->nama }}</strong><br>
                {{ $retur->paket->customer->alamat }}, Kec. {{ $retur->paket->customer->kecamatan }}, Sumenep, Jawa Timur<br>
                Telp: {{ $retur->paket->customer->no_wa }}
            </div>

            <div class="reason-box">
                <strong>ALASAN RETUR:</strong><br>
                {{ $retur->alasan }}
            </div>

            <div class="footer-note">
                Dicetak otomatis oleh Sistem AI Kurirqu Express.<br>
                Tanggal: {{ $retur->tgl_retur->format('d-m-Y H:i') }}
            </div>
        </div>
    </div>

    <!-- Automatically open print dialog -->
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
