<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Orang Tua - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
</head>

<body class="site-navbar-page">
    <div class="page-bg"></div>

    <nav class="navbar">
        <div class="nav-left">
            <a class="btn-outline" href="{{ route('anak.create') }}">Tambah Anak</a>
        </div>

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <a class="btn-peach" href="{{ route('premium.index') }}">Premium</a>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-outline">Logout</button>
            </form>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <a class="mobile-highlight" href="{{ route('premium.index') }}">FocusPlay Premium</a>
        <a href="{{ route('anak.create') }}">+ Tambah Anak</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <main class="page">
        <div class="container">
            <a href="{{ route('pilih-peran') }}" class="btn-kembali">Kembali</a>
            @if (auth()->user()->is_admin)
                <a class="btn-outline" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
            @endif

            @if (session('success'))
                <div class="success-alert">
                    {{ session('success') }}
                </div>
            @endif

            <section class="hero">
                <div>
                    <span class="badge">Dashboard Orang Tua</span>
                    <h1>Pantau perkembangan <span>anak</span>.</h1>
                    <p>
                        Lihat durasi bermain, akurasi, riwayat sesi, dan atur batas waktu permainan
                        agar latihan FocusPlay tetap ringan dan terarah.
                    </p>
                    <p>
                        Saldo analisis AI <strong>{{ number_format($aiCreditBalance, 0, ',', '.') }} kredit</strong>.
                        <a class="pill" href="{{ route('premium.index') }}#paket">Lihat paket kredit</a>
                    </p>
                </div>

                @if ($anaks->count() > 0)
                    <div class="child-profile-tools">
                        <form action="{{ route('dashboard') }}" method="GET" class="child-picker">
                            <label for="anak_id">Pilih profil anak</label>
                            <select name="anak_id" id="anak_id" onchange="this.form.submit()">
                                @foreach ($anaks as $anak)
                                    <option value="{{ $anak->id }}"
                                        {{ $anakDipilih && $anakDipilih->id == $anak->id ? 'selected' : '' }}>
                                        {{ $anak->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        @if ($anakDipilih)
                            <form action="{{ route('anak.destroy', $anakDipilih->id) }}"
                                method="POST"
                                class="delete-child-form"
                                data-child-name="{{ $anakDipilih->nama }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete-child-button">
                                    Hapus Profil {{ $anakDipilih->nama }}
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </section>

            @if ($anakDipilih)
                @php
                    $durasiMenit = floor($waktuHariIni / 60);
                    $durasiDetik = $waktuHariIni % 60;
                    $sesiTerakhir = $riwayat->first();
                @endphp

                <section class="metrics">
                    <article class="metric-card">
                        <div class="metric-label">Waktu bermain hari ini</div>
                        <div class="metric-value">{{ $durasiMenit }}m {{ $durasiDetik }}d</div>
                        <div class="metric-note">Total durasi sesi tanggal ini.</div>
                    </article>

                    <article class="metric-card">
                        <div class="metric-label">Rata-rata akurasi</div>
                        <div class="metric-value">{{ number_format($rataAkurasi, 0) }}%</div>
                        <div class="metric-note">Dihitung dari semua sesi tersimpan.</div>
                    </article>

                    <article class="metric-card">
                        <div class="metric-label">Jumlah sesi</div>
                        <div class="metric-value">{{ $riwayat->count() }}</div>
                        <div class="metric-note">
                            {{ $sesiTerakhir ? 'Terakhir ' . $sesiTerakhir->created_at->timezone('Asia/Makassar')->format('d M Y') : 'Belum ada sesi.' }}
                        </div>
                    </article>
                </section>

                <section class="dashboard-grid">
                    <div>
                        <section class="panel">
                            <div class="panel-header">
                                <div>
                                    <h2>Akurasi Per Hari</h2>
                                    <p>Grafik rata-rata akurasi permainan per hari dalam 14 hari terakhir.</p>
                                </div>
                            </div>
                            @if(isset($chart) && $chart)
                                {!! $chart->container() !!}
                            @else
                                <div class="chart-empty">
                                    Belum ada data akurasi untuk ditampilkan
                                </div>
                            @endif
                        </section>

                        <section class="panel">
                            <div class="panel-header">
                                <div>
                                    <h2>Riwayat Sesi</h2>
                                    <p>Daftar permainan yang sudah diselesaikan oleh {{ $anakDipilih->nama }}.</p>
                                </div>
                                <div>
                                    <button id="openHistoryModal" class="btn btn-outline" type="button">Lihat Riwayat Sesi</button>
                                </div>
                            </div>
                        </section>
                    </div>

                    <aside>
                        <section class="panel">
                            <h3>Pengaturan Permainan</h3>
                            <p>Atur batas waktu permainan untuk profil aktif.</p>

                            <form action="{{ route('game-setting.update') }}" method="POST" class="setting-form">
                                @csrf

                                <input type="hidden" name="anak_id" value="{{ $anakDipilih->id }}">

                                <label for="batas_waktu">Total waktu permainan</label>
                                <div class="setting-unit">
                                    <input
                                        type="number"
                                        id="batas_waktu"
                                        name="batas_waktu"
                                        class="setting-input"
                                        value="{{ $setting->batas_waktu ?? 60 }}"
                                        min="30"
                                        max="300">
                                    <small>detik</small>
                                </div>

                                <label for="mode_adaptif" class="adaptive-label">Mode Adaptif</label>
                                <div class="setting-unit">
                                    <input type="checkbox" id="mode_adaptif" name="mode_adaptif" value="1" {{ $setting->mode_adaptif ? 'checked' : '' }}>
                                    <small class="adaptive-toggle-copy">Nyalakan logika adaptif fase</small>
                                </div>

                                <div id="adaptiveOptions" class="adaptive-options {{ $setting->mode_adaptif ? '' : 'is-hidden' }}">
                                    <small class="adaptive-help">
                                        Saat aktif, fase naik setelah 5 keberhasilan berurutan dan turun setelah 3 kegagalan berurutan. Antar si Domba dihitung per penempatan, sedangkan Kartu Ingatan dan Urutkan Angka dihitung per sesi permainan.
                                    </small>
                                </div>

                                <button type="submit" class="btn btn-green">Simpan Pengaturan</button>
                            </form>
                        </section>

                        
                    </aside>
                </section>

                <div class="history-modal" id="historyModal" aria-hidden="true">
                    <div class="history-dialog" role="dialog" aria-modal="true" aria-labelledby="historyModalTitle">
                        <div class="history-modal-header">
                            <div>
                                <h2 id="historyModalTitle">Riwayat Sesi {{ $anakDipilih->nama }}</h2>
                                <p>
                                    Ringkasan permainan terbaru, diurutkan dari sesi paling baru.
                                    Akurasi 80% ke atas ditandai hijau.
                                </p>
                                <div class="history-modal-summary">
                                    <span>{{ $riwayat->count() }} sesi</span>
                                    <span>Rata-rata {{ number_format($rataAkurasi, 0) }}%</span>
                                    <span>{{ $sesiTerakhir ? 'Terakhir ' . $sesiTerakhir->created_at->timezone('Asia/Makassar')->format('d M Y H:i') . ' WITA' : 'Belum ada sesi' }}</span>
                                </div>
                                <div class="history-export-actions" aria-label="Aksi export riwayat sesi">
                                    <a class="history-export-btn is-ready" href="{{ route('dashboard.export.pdf', ['anak_id' => $anakDipilih->id]) }}">Export PDF</a>
                                    <a class="history-export-btn is-ready" href="{{ route('dashboard.export.excel', ['anak_id' => $anakDipilih->id]) }}">Export Excel</a>
                                    <span class="history-export-note-small">Download riwayat sesi anak aktif.</span>
                                </div>
                            </div>
                            <button type="button" class="history-close" id="closeHistoryModal" aria-label="Tutup riwayat sesi">&times;</button>
                        </div>

                        @if ($riwayat->count() > 0)
                            <div class="table-wrap history-table-wrap">
                                <table
                                    class="history-table"
                                    id="historySessionsTable"
                                    data-export-title="Riwayat Sesi {{ $anakDipilih->nama }}"
                                    data-child-name="{{ $anakDipilih->nama }}"
                                    data-total-sessions="{{ $riwayat->count() }}"
                                    data-average-accuracy="{{ number_format($rataAkurasi, 1, '.', '') }}">
                                    <caption>Riwayat sesi permainan {{ $anakDipilih->nama }}</caption>
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Permainan</th>
                                            <th>Akurasi</th>
                                            <th>Skor</th>
                                            <th>Durasi</th>
                                            <th>Fase</th>
                                            <th>Respons</th>
                                            <th>Catatan Untuk Orang Tua</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($riwayat as $sesi)
                                            @php
                                                $durasiSesiMenit = floor($sesi->durasi / 60);
                                                $durasiSesiDetik = $sesi->durasi % 60;
                                                $akurasiSesi = number_format($sesi->akurasi, 0);
                                                $tanggalExport = $sesi->created_at->timezone('Asia/Makassar')->format('Y-m-d H:i:s');
                                                $catatanExport = $sesi->ai_message ?: 'Belum ada catatan AI untuk sesi ini.';
                                            @endphp
                                            <tr
                                                data-session-id="{{ $sesi->id }}"
                                                data-export-date="{{ $tanggalExport }}"
                                                data-export-game="{{ $sesi->game->nama_game ?? '-' }}"
                                                data-export-accuracy="{{ number_format($sesi->akurasi, 1, '.', '') }}"
                                                data-export-score="{{ $sesi->skor }}"
                                                data-export-duration="{{ $sesi->durasi }}"
                                                data-export-phase="{{ $sesi->fase }}"
                                                data-export-response-time="{{ $sesi->response_time ?? '' }}"
                                                data-export-note="{{ $catatanExport }}">
                                                <td class="history-date">
                                                    {{ $sesi->created_at->timezone('Asia/Makassar')->format('d M Y') }}
                                                    <span>{{ $sesi->created_at->timezone('Asia/Makassar')->format('H:i') }} WITA</span>
                                                </td>
                                                <td><span class="pill">{{ $sesi->game->nama_game ?? '-' }}</span></td>
                                                <td>
                                                    <span class="history-accuracy {{ $sesi->akurasi >= 80 ? '' : 'low' }}">
                                                        {{ $akurasiSesi }}%
                                                    </span>
                                                </td>
                                                <td><span class="history-number">{{ $sesi->skor }}</span></td>
                                                <td>
                                                    {{ $durasiSesiMenit > 0 ? $durasiSesiMenit . 'm ' : '' }}{{ $durasiSesiDetik }}d
                                                </td>
                                                <td>Fase {{ $sesi->fase }}</td>
                                                <td>{{ $sesi->response_time ? number_format($sesi->response_time, 1) . ' d' : '-' }}</td>
                                                <td class="history-note">
                                                    <a class="pill" href="{{ route('game.hasil', $sesi->id) }}#analisis-ai">{{ $sesi->aiStatusLabel() }}</a>
                                                    @if ($sesi->hasAiReport())
                                                        <details>
                                                            <summary>Lihat catatan</summary>
                                                            <div class="history-note-text">{{ $catatanExport }}</div>
                                                        </details>
                                                    @endif
                                                    <span class="history-export-meta">{{ $catatanExport }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="history-session-cards">
                                @foreach ($riwayat as $sesi)
                                    @php
                                        $durasiSesiMenit = floor($sesi->durasi / 60);
                                        $durasiSesiDetik = $sesi->durasi % 60;
                                        $akurasiSesi = number_format($sesi->akurasi, 0);
                                        $durasiSesi = ($durasiSesiMenit > 0 ? $durasiSesiMenit . 'm ' : '') . $durasiSesiDetik . 'd';
                                    @endphp
                                    <article class="history-session-card">
                                        <div class="history-card-top">
                                            <div class="history-card-title">
                                                <span class="pill">{{ $sesi->game->nama_game ?? '-' }}</span>
                                                <div class="history-card-date">
                                                    {{ $sesi->created_at->timezone('Asia/Makassar')->format('d M Y') }}
                                                    <span>{{ $sesi->created_at->timezone('Asia/Makassar')->format('H:i') }} WITA</span>
                                                </div>
                                            </div>
                                            <span class="history-accuracy {{ $sesi->akurasi >= 80 ? '' : 'low' }}">
                                                {{ $akurasiSesi }}%
                                            </span>
                                        </div>

                                        <div class="history-card-stats">
                                            <div class="history-card-stat">
                                                <span>Skor</span>
                                                <strong>{{ $sesi->skor }}</strong>
                                            </div>
                                            <div class="history-card-stat">
                                                <span>Durasi</span>
                                                <strong>{{ $durasiSesi }}</strong>
                                            </div>
                                            <div class="history-card-stat">
                                                <span>Fase</span>
                                                <strong>{{ $sesi->fase }}</strong>
                                            </div>
                                            <div class="history-card-stat">
                                                <span>Respons</span>
                                                <strong>{{ $sesi->response_time ? number_format($sesi->response_time, 1) . 'd' : '-' }}</strong>
                                            </div>
                                        </div>

                                        <div class="history-card-note">
                                            <a class="pill" href="{{ route('game.hasil', $sesi->id) }}#analisis-ai">{{ $sesi->aiStatusLabel() }}</a>
                                            @if ($sesi->hasAiReport())
                                                <details>
                                                    <summary>Baca laporan AI</summary>
                                                    <div class="history-card-note-text">{{ $sesi->ai_message }}</div>
                                                </details>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="history-empty">
                                Belum ada sesi. Ajak anak bermain dulu ya.
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <section class="empty-box">
                    <h2>Belum ada profil anak</h2>
                    <p>
                        Tambahkan profil anak terlebih dahulu agar dashboard dapat menampilkan
                        durasi bermain, akurasi, pengaturan, dan riwayat sesi.
                    </p>
                    <a href="{{ route('anak.create') }}" class="btn btn-peach">Tambah Anak</a>
                </section>
            @endif
        </div>
    </main>

    

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('open');
                mobileMenu.classList.toggle('open');
            });

            mobileMenu.querySelectorAll('a, button').forEach(item => {
                item.addEventListener('click', () => {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                });
            });

            document.addEventListener('click', (event) => {
                if (!hamburger.contains(event.target) && !mobileMenu.contains(event.target)) {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                }
            });
        }
    </script>
    <script>
        const openHistoryModalBtn = document.getElementById('openHistoryModal');
        const closeHistoryModalBtn = document.getElementById('closeHistoryModal');
        const historyModal = document.getElementById('historyModal');

        function openHistoryModal() {
            if (!historyModal) return;

            historyModal.classList.add('is-open');
            historyModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');

            if (closeHistoryModalBtn) {
                closeHistoryModalBtn.focus();
            }
        }

        function closeHistoryModal() {
            if (!historyModal) return;

            historyModal.classList.remove('is-open');
            historyModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');

            if (openHistoryModalBtn) {
                openHistoryModalBtn.focus();
            }
        }

        if (openHistoryModalBtn && historyModal) {
            openHistoryModalBtn.addEventListener('click', openHistoryModal);
        }

        if (closeHistoryModalBtn) {
            closeHistoryModalBtn.addEventListener('click', closeHistoryModal);
        }

        if (historyModal) {
            historyModal.addEventListener('click', function(event) {
                if (event.target === historyModal) {
                    closeHistoryModal();
                }
            });
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && historyModal && historyModal.classList.contains('is-open')) {
                closeHistoryModal();
            }
        });

        if (historyModal) {
            historyModal.querySelectorAll('.history-dialog').forEach(dialog => {
                dialog.addEventListener('click', event => event.stopPropagation());
            });
        }

        window.getHistoryExportRows = function() {
            const table = document.getElementById('historySessionsTable');
            if (!table) return [];

            return Array.from(table.querySelectorAll('tbody tr')).map(row => ({
                tanggal: row.dataset.exportDate || '',
                permainan: row.dataset.exportGame || '',
                akurasi: row.dataset.exportAccuracy || '',
                skor: row.dataset.exportScore || '',
                durasi_detik: row.dataset.exportDuration || '',
                fase: row.dataset.exportPhase || '',
                response_time: row.dataset.exportResponseTime || '',
                catatan: row.dataset.exportNote || '',
            }));
        };

        const modeAdaptifCheckbox = document.getElementById('mode_adaptif');
        const adaptiveOptions = document.getElementById('adaptiveOptions');
        if (modeAdaptifCheckbox && adaptiveOptions) {
            modeAdaptifCheckbox.addEventListener('change', function(){
                adaptiveOptions.classList.toggle('is-hidden', !this.checked);
            });
        }

        document.querySelectorAll('.delete-child-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                const childName = this.dataset.childName || 'anak ini';
                const confirmed = window.confirm(
                    'Hapus profil ' + childName + '? Seluruh riwayat sesi dan pengaturan game juga akan dihapus permanen.'
                );

                if (!confirmed) {
                    event.preventDefault();
                }
            });
        });
    </script>

    @if(isset($chart) && $chart)
        <script src="{{ $chart->cdn() }}"></script>
        {!! $chart->script() !!}
    @endif

    @include('layout.footer')
</body>

</html>
