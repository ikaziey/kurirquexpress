<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kurirqu Express Hub') - WhatsApp Auto Reply</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .autocomplete-item {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid var(--border-color, rgba(255,255,255,0.1));
            color: var(--text-primary, #e2e8f0);
        }
        .autocomplete-item:hover {
            background-color: rgba(99, 102, 241, 0.2);
        }
        .autocomplete-item-name {
            font-weight: 600;
            font-size: 13px;
        }
        .autocomplete-item-detail {
            font-size: 11px;
            color: var(--text-secondary, #94a3b8);
        }
    </style>
    @yield('styles')
</head>
<body>
    @if(session('success'))
        <div class="toast-success" id="toast-success">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-success');
                if (toast) toast.style.display = 'none';
            }, 4000);
        </script>
    @endif

    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div>
                <div class="logo-section">
                    <div class="logo-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124l-.208-3.32a3.375 3.375 0 0 0-3.353-3.156h-2.25M6.75 15.75H3v-3.375c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 4.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-.446-.26-.848-.668-1.029l-3.291-1.462A2.25 2.25 0 0 0 14.25 9.75H12" />
                        </svg>
                    </div>
                    <span class="logo-text">Kurirqu Hub</span>
                </div>

                <ul class="nav-links">
                    <li class="nav-item {{ request()->routeIs('master-resi.*') ? 'active' : '' }}">
                        <a href="{{ route('master-resi.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                            </svg>
                            Data Pelanggan
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                            Registrasi Paket
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('manifests.*') ? 'active' : '' }}">
                        <a href="{{ route('manifests.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 0A48.536 48.536 0 0 1 12 3.75c.38.04.764.078 1.15.116M3.375 7.5h.008v.008H3.375V7.5Zm0 3h.008v.008H3.375V10.5Zm0 3h.008v.008H3.375v-.008Zm0 3h.008v.008H3.375v-.008Z" />
                            </svg>
                            Manifest Kurir
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('returs.*') ? 'active' : '' }}">
                        <a href="{{ route('returs.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                            </svg>
                            Data Retur
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('simulator.*') ? 'active' : '' }}">
                        <a href="{{ route('simulator.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.92 1.786c-.082.1-.137.218-.12.345.016.127.098.23.222.269a35.611 35.611 0 0 0 5.858.675c.376.024.755.034 1.133.034Z" />
                            </svg>
                            WhatsApp Simulator
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Profile and Logout -->
            <div class="user-profile">
                <div class="user-avatar">
                    {{ substr(Auth::user()->nama ?? 'A', 0, 1) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ Auth::user()->nama ?? 'Admin Gudang' }}</div>
                    <div class="user-role">{{ Auth::user()->role ?? 'ADMIN' }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn" title="Keluar">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Pane -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>
    <script>
        function initCustomerAutocomplete(inputId, listId, url, mapping) {
            const customerInput = document.getElementById(inputId);
            const autocompleteList = document.getElementById(listId);
            if (!customerInput || !autocompleteList) return;

            let searchTimeout = null;

            customerInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value;
                
                if (!query || query.length < 2) {
                    autocompleteList.style.display = 'none';
                    return;
                }

                searchTimeout = setTimeout(() => {
                    fetch(`${url}?q=${encodeURIComponent(query)}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => {
                            if (!response.ok) throw new Error('Network response was not ok');
                            return response.json();
                        })
                        .then(data => {
                            autocompleteList.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(customer => {
                                    const item = document.createElement('div');
                                    item.className = 'autocomplete-item';
                                    item.innerHTML = `
                                        <div class="autocomplete-item-name">${customer.nama || ''}</div>
                                        <div class="autocomplete-item-detail">WA: ${customer.no_wa || '-'} | Kec: ${customer.kecamatan || '-'}</div>
                                    `;
                                    item.addEventListener('click', function() {
                                        if (mapping.nama && document.getElementById(mapping.nama)) document.getElementById(mapping.nama).value = customer.nama || '';
                                        if (mapping.wa && document.getElementById(mapping.wa)) document.getElementById(mapping.wa).value = customer.no_wa || '';
                                        if (mapping.kecamatan && document.getElementById(mapping.kecamatan)) document.getElementById(mapping.kecamatan).value = customer.kecamatan || '';
                                        if (mapping.alamat && document.getElementById(mapping.alamat)) document.getElementById(mapping.alamat).value = customer.alamat || '';
                                        autocompleteList.style.display = 'none';
                                    });
                                    autocompleteList.appendChild(item);
                                });
                                autocompleteList.style.display = 'block';
                            } else {
                                autocompleteList.style.display = 'none';
                            }
                        })
                        .catch(err => {
                            console.error('Error fetching customers:', err);
                            autocompleteList.style.display = 'none';
                        });
                }, 300);
            });

            document.addEventListener('click', function (e) {
                if (e.target !== customerInput && e.target !== autocompleteList && !autocompleteList.contains(e.target)) {
                    autocompleteList.style.display = 'none';
                }
            });
        }

        // Global Ekspedisi Detection Logic
        function detectEkspedisi(resi) {
            if (!resi) return '';
            resi = resi.toUpperCase().trim();
            
            const prefixes = [
                { prefix: 'JNT', value: 'JNT' },
                { prefix: 'JP', value: 'JNT' },
                { prefix: 'JX', value: 'JNT' },
                { prefix: 'JNE', value: 'JNE' },
                { prefix: 'SPXID', value: 'SHOPEE_EXPRESS' },
                { prefix: 'NLID', value: 'NINJA_EXPRESS' },
                { prefix: 'POS', value: 'POS_INDONESIA' },
                { prefix: 'ID', value: 'ID_EXPRESS' },
                { prefix: 'TIKI', value: 'TIKI' },
                { prefix: 'ANT', value: 'ANTERAJA' },
                { prefix: 'SICEPAT', value: 'SICEPAT' },
                { prefix: 'SAP', value: 'SAP_EXPRESS' },
                { prefix: 'LION', value: 'LION_PARCEL' }
            ];

            for (let i = 0; i < prefixes.length; i++) {
                if (resi.startsWith(prefixes[i].prefix)) {
                    return prefixes[i].value;
                }
            }
            return '';
        }
    </script>
    @yield('scripts')
</body>
</html>
