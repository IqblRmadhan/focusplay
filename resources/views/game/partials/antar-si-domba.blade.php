@php
    // Path dasar untuk mengambil gambar domba dan rumah dari folder public.
    $pathGambarDomba = 'images/games/antar-si-domba/';
@endphp

<div class="sheep-game" id="sheepGame">
    <div class="sheep-hud" aria-hidden="true">
        <div class="sheep-stat sheep-stat-time"><span id="sheepTimer">0</span></div>
        <div class="sheep-stat sheep-stat-score"><span id="sheepScore">0</span></div>
        <div class="sheep-stat sheep-stat-phase"><span id="sheepPhase">1</span></div>
    </div>

    <button class="sheep-menu-btn" id="sheepMenuButton" type="button" aria-label="Menu"></button>

    <div class="sheep-stage" id="sheepStage">
        <button class="sheep-drag" id="sheepDrag" type="button" aria-label="Domba" draggable="false">
            <img id="sheepDragImage" src="" alt="">
        </button>
        <div class="sheep-targets" id="sheepTargets"></div>
    </div>

    <div class="sheep-menu-overlay" id="sheepMenuOverlay">
        <div class="sheep-menu-panel" id="sheepMenuPanel" role="dialog" aria-label="Menu game">
            <h2 class="sheep-menu-title">Menu Game</h2>
            <button class="sheep-menu-action sheep-menu-continue" id="sheepContinueButton" type="button">Lanjutkan</button>
            <button class="sheep-menu-action sheep-menu-about" id="sheepAboutButton" type="button">Petunjuk</button>
            <button class="sheep-menu-action sheep-menu-exit" type="button" onclick="exitCurrentGame()">Keluar</button>
        </div>

        <div class="sheep-about" id="sheepAboutText" role="dialog" aria-labelledby="sheepAboutTitle">
            <h2 class="sheep-about-title" id="sheepAboutTitle">Cara Bermain</h2>

            <div class="sheep-about-visual" aria-hidden="true">
                <img src="{{ asset($pathGambarDomba . 'domba_biru.webp') }}" alt="">
                <span class="sheep-about-arrow">&rarr;</span>
                <img src="{{ asset($pathGambarDomba . 'rumah_biru.webp') }}" alt="">
            </div>

            <ol class="sheep-about-steps">
                <li>Perhatikan warna domba.</li>
                <li>Seret domba ke rumah dengan warna yang sama.</li>
                <li>Pasangkan dengan benar untuk menambah skor dan naik fase.</li>
            </ol>

            <button class="sheep-about-close" id="sheepAboutCloseButton" type="button">Kembali ke Menu</button>
        </div>
    </div>
</div>

<script>
    // Folder gambar domba dan rumah.
    const folderGambarDomba = "{{ asset($pathGambarDomba) }}/";

    // Daftar warna yang dipakai sebagai pasangan domba dan rumah.
    const daftarWarnaDomba = [
        { kode: 'biru', label: 'Biru', domba: 'domba_biru.webp', rumah: 'rumah_biru.webp' },
        { kode: 'kuning', label: 'Kuning', domba: 'domba_kuning.webp', rumah: 'rumah_kuning.webp' },
        { kode: 'pink', label: 'Pink', domba: 'domba_pink.webp', rumah: 'rumah_pink.webp' },
        { kode: 'putih', label: 'Putih', domba: 'domba_putih.webp', rumah: 'rumah_putih.webp' },
    ];

    // Status ronde yang sedang berjalan.
    let warnaDombaSaatIni = null;
    let rondeTerkunci = false;
    let dataSeretDomba = null;

    // Helper kecil agar pemanggilan elemen lebih ringkas.
    const cari = id => document.getElementById(id);
    const semuaRumah = () => [...document.querySelectorAll('.sheep-home')];
    const posisiPersen = (nilai, total) => (nilai / total * 100) + '%';

    // Fase lebih tinggi berarti pilihan warna rumah lebih banyak.
    function warnaSesuaiFase() {
        // Fase 1 memakai 2 warna, fase 2 memakai 3 warna, fase 3 ke atas memakai 4 warna.
        const jumlahWarna = phase === 1 ? 2 : phase === 2 ? 3 : 4;
        // Ambil warna dari awal array sesuai jumlah yang diizinkan fase saat ini.
        return daftarWarnaDomba.slice(0, jumlahWarna);
    }

    // Menyamakan HUD kecil game domba dengan statistik utama.
    function sinkronkanHudDomba() {
        cari('sheepTimer').textContent = timeLeft;
        cari('sheepScore').textContent = score;
        cari('sheepPhase').textContent = phase;
    }

    function aturPosisiDomba(xPersen, yPersen) {
        const domba = cari('sheepDrag');
        // left dan top memakai persen agar posisi tetap responsif di berbagai ukuran layar.
        domba.style.left = xPersen;
        domba.style.top = yPersen;
        // Geser titik tengah elemen ke koordinat left/top, bukan pojok kiri atasnya.
        domba.style.transform = 'translate(-50%, -50%)';
    }

    // Domba muncul acak di area bawah panggung.
    function acakPosisiDomba() {
        const domba = cari('sheepDrag');
        const stage = cari('sheepStage');
        // Ukuran panggung dipakai sebagai batas area acak.
        const area = stage.getBoundingClientRect();
        // Ukuran domba dipakai agar domba tidak keluar dari sisi panggung.
        const ukuranDomba = domba.getBoundingClientRect();
        // Batas kiri/kanan dibuat cukup besar supaya domba tidak terlalu menempel tepi.
        const batasX = Math.max(ukuranDomba.width / 2, area.width * 0.18);
        // Area Y dibatasi di bagian bawah supaya domba muncul dekat pemain.
        const minY = area.height * 0.68;
        const maxY = area.height * 0.84;
        // Math.random memilih posisi acak di antara batas kiri dan kanan.
        const x = batasX + Math.random() * Math.max(1, area.width - batasX * 2);
        const y = minY + Math.random() * Math.max(1, maxY - minY);

        // Ubah posisi piksel menjadi persen sebelum dipasang ke CSS.
        aturPosisiDomba(posisiPersen(x, area.width), posisiPersen(y, area.height));
    }

    // Membuat satu tombol rumah sesuai warna.
    function buatTombolRumah(warna) {
        const rumah = document.createElement('button');
        rumah.className = 'sheep-home';
        rumah.type = 'button';
        // dataset.color dipakai nanti untuk membandingkan rumah dengan warna domba.
        rumah.dataset.color = warna.kode;
        rumah.setAttribute('aria-label', 'Rumah ' + warna.label);
        // Isi tombol berupa gambar rumah sesuai warna.
        rumah.innerHTML = '<img src="' + folderGambarDomba + warna.rumah + '" alt="Rumah ' + warna.label + '" draggable="false">';
        return rumah;
    }

    // Membuat ronde baru: pilih warna domba, tampilkan gambar, lalu tampilkan rumah.
    function renderAntarRound() {
        // Jangan buat ronde baru kalau game sudah selesai.
        if (isFinished) return;

        // Buka lagi ronde agar pemain bisa menjawab.
        rondeTerkunci = false;
        // Hapus data drag lama dari ronde sebelumnya.
        dataSeretDomba = null;

        // Acak urutan rumah agar posisi jawaban tidak selalu sama.
        const warnaAktif = shuffle(warnaSesuaiFase());
        // Pilih satu warna dari daftar aktif sebagai warna domba yang harus dicocokkan.
        warnaDombaSaatIni = warnaAktif[Math.floor(Math.random() * warnaAktif.length)];

        const domba = cari('sheepDrag');
        const gambarDomba = cari('sheepDragImage');
        const targetRumah = cari('sheepTargets');

        // Pasang gambar domba sesuai warna target ronde ini.
        gambarDomba.src = folderGambarDomba + warnaDombaSaatIni.domba;
        gambarDomba.alt = 'Domba ' + warnaDombaSaatIni.label;
        domba.setAttribute('aria-label', 'Domba ' + warnaDombaSaatIni.label);
        // Posisi awal sementara sebelum dihitung ulang secara acak.
        aturPosisiDomba('50%', '43%');
        // Tunggu browser menggambar elemen dulu supaya ukuran domba sudah akurat.
        requestAnimationFrame(acakPosisiDomba);

        // Class count-* membantu CSS mengatur layout sesuai jumlah rumah.
        targetRumah.className = 'sheep-targets count-' + warnaAktif.length;
        // Kosongkan rumah ronde lama sebelum membuat rumah baru.
        targetRumah.innerHTML = '';
        warnaAktif.forEach(warna => targetRumah.appendChild(buatTombolRumah(warna)));

        sinkronkanHudDomba();
    }

    // Mengecek rumah mana yang sedang disentuh pointer/mouse.
    function rumahDiBawahPointer(clientX, clientY) {
        return semuaRumah().find(rumah => {
            // Ambil posisi rumah di layar dalam koordinat browser.
            const posisi = rumah.getBoundingClientRect();
            // Pointer dianggap menyentuh rumah jika X dan Y berada dalam kotak rumah.
            return clientX >= posisi.left && clientX <= posisi.right
                && clientY >= posisi.top && clientY <= posisi.bottom;
        });
    }

    // Memproses jawaban setelah domba dilepas di atas rumah.
    function tandaiJawaban(rumah) {
        // Cegah jawaban ganda, jawaban setelah game selesai, atau drop di area kosong.
        if (isFinished || rondeTerkunci || !rumah) return;

        rondeTerkunci = true;
        // Jawaban benar jika warna rumah sama dengan warna domba saat ini.
        const benar = rumah.dataset.color === warnaDombaSaatIni.kode;

        // Beri efek visual berbeda untuk jawaban benar dan salah.
        rumah.classList.add(benar ? 'flash-ok' : 'flash-err');
        // Jawaban benar menambah skor, jawaban salah memanggil penalti dari game utama.
        benar ? addCorrect(15) : addWrong();
        showStatus(benar ? 'Benar! +15' : 'Salah rumah! -2', benar ? 'phase-up' : 'phase-down');
        sinkronkanHudDomba();

        setTimeout(() => {
            // Hapus efek visual setelah animasi singkat selesai.
            rumah.classList.remove('flash-ok', 'flash-err');
            // Jangan render ronde baru saat phaseLock aktif karena game utama sedang mengatur fase.
            if (!phaseLock) renderAntarRound();
        }, 500);
    }

    // Menyimpan titik awal saat pemain mulai menyeret domba.
    function mulaiSeretDomba(event, stage, domba) {
        // Drag hanya boleh dimulai kalau ada target warna dan ronde belum terkunci.
        if (!warnaDombaSaatIni || rondeTerkunci || isFinished) return;

        // Mencegah browser melakukan aksi bawaan seperti memilih teks/gambar.
        event.preventDefault();
        // Pointer capture membuat domba tetap menerima event meski pointer keluar dari elemennya.
        domba.setPointerCapture(event.pointerId);

        const posisiDomba = domba.getBoundingClientRect();
        dataSeretDomba = {
            // Simpan pointerId agar gerakan dari pointer lain tidak ikut diproses.
            pointerId: event.pointerId,
            // Simpan jarak klik dari pojok domba supaya posisi drag tidak meloncat.
            jarakX: event.clientX - posisiDomba.left,
            jarakY: event.clientY - posisiDomba.top,
        };

        domba.classList.add('is-dragging');
    }

    function geserDomba(event, stage, domba) {
        // Abaikan event kalau belum drag atau pointer-nya bukan pointer yang memulai drag.
        if (!dataSeretDomba || dataSeretDomba.pointerId !== event.pointerId) return;

        const area = stage.getBoundingClientRect();
        const ukuranDomba = domba.getBoundingClientRect();
        // Hitung posisi tengah domba berdasarkan posisi pointer dan offset saat mulai drag.
        const tengahX = event.clientX - area.left - dataSeretDomba.jarakX + ukuranDomba.width / 2;
        const tengahY = event.clientY - area.top - dataSeretDomba.jarakY + ukuranDomba.height / 2;
        // Batasi X dan Y agar domba tidak bisa keluar dari panggung.
        const x = Math.max(ukuranDomba.width / 2, Math.min(area.width - ukuranDomba.width / 2, tengahX));
        const y = Math.max(ukuranDomba.height / 2, Math.min(area.height - ukuranDomba.height / 2, tengahY));
        // Cari rumah yang sedang dilewati pointer untuk efek hover.
        const rumahHover = rumahDiBawahPointer(event.clientX, event.clientY);

        aturPosisiDomba(posisiPersen(x, area.width), posisiPersen(y, area.height));
        // Hanya rumah yang sedang disentuh pointer yang diberi class is-hover.
        semuaRumah().forEach(rumah => rumah.classList.toggle('is-hover', rumah === rumahHover));
    }

    function selesaiSeretDomba(event, domba) {
        // Hanya pointer yang memulai drag yang boleh menyelesaikan drag.
        if (!dataSeretDomba || dataSeretDomba.pointerId !== event.pointerId) return;

        // Cek apakah saat dilepas pointer berada di atas rumah.
        const rumahTujuan = rumahDiBawahPointer(event.clientX, event.clientY);
        // Reset status drag setelah pointer dilepas.
        dataSeretDomba = null;
        domba.classList.remove('is-dragging');
        semuaRumah().forEach(rumah => rumah.classList.remove('is-hover'));

        // Jika dilepas di atas rumah, proses sebagai jawaban.
        if (rumahTujuan) tandaiJawaban(rumahTujuan);
    }

    // Fungsi utama yang memasang semua event game.
    function initAntarSiDomba() {
        const game = cari('sheepGame');
        const stage = cari('sheepStage');
        const domba = cari('sheepDrag');
        const menu = {
            // Semua elemen menu dikumpulkan di satu object agar mudah dipakai.
            tombol: cari('sheepMenuButton'),
            overlay: cari('sheepMenuOverlay'),
            panel: cari('sheepMenuPanel'),
            lanjut: cari('sheepContinueButton'),
            petunjuk: cari('sheepAboutButton'),
            isiPetunjuk: cari('sheepAboutText'),
            tutupPetunjuk: cari('sheepAboutCloseButton'),
        };

        // Kontrol buka/tutup menu dan panel petunjuk.
        const bukaMenu = () => {
            menu.overlay.classList.add('is-open');
            menu.panel.classList.remove('is-hidden');
            menu.isiPetunjuk.classList.remove('is-open');
            menu.lanjut.focus();
        };

        const tutupMenu = () => {
            menu.overlay.classList.remove('is-open');
            menu.panel.classList.remove('is-hidden');
            menu.isiPetunjuk.classList.remove('is-open');
            menu.tombol.focus();
        };

        const tampilkanPanelMenu = () => {
            menu.isiPetunjuk.classList.remove('is-open');
            menu.panel.classList.remove('is-hidden');
            menu.petunjuk.focus();
        };

        const bukaPetunjuk = () => {
            menu.panel.classList.add('is-hidden');
            menu.isiPetunjuk.classList.add('is-open');
            menu.tutupPetunjuk.focus();
        };

        // Event untuk menu game.
        menu.tombol.addEventListener('click', bukaMenu);
        menu.lanjut.addEventListener('click', tutupMenu);
        menu.petunjuk.addEventListener('click', bukaPetunjuk);
        menu.tutupPetunjuk.addEventListener('click', tampilkanPanelMenu);
        menu.overlay.addEventListener('click', event => {
            // Klik area gelap di luar panel akan menutup menu.
            if (event.target === menu.overlay) tutupMenu();
        });
        menu.overlay.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;
            // Escape kembali ke menu jika sedang di petunjuk, selain itu menutup overlay.
            menu.isiPetunjuk.classList.contains('is-open') ? tampilkanPanelMenu() : tutupMenu();
        });

        // Event untuk drag domba.
        domba.addEventListener('pointerdown', event => mulaiSeretDomba(event, stage, domba));
        domba.addEventListener('pointermove', event => geserDomba(event, stage, domba));
        domba.addEventListener('pointerup', event => selesaiSeretDomba(event, domba));
        domba.addEventListener('pointercancel', () => {
            // pointercancel terjadi jika browser membatalkan drag, misalnya karena gesture sistem.
            dataSeretDomba = null;
            domba.classList.remove('is-dragging');
            semuaRumah().forEach(rumah => rumah.classList.remove('is-hover'));
        });

        // Pantau perubahan statistik utama agar HUD domba ikut berubah.
        const observerHud = new MutationObserver(sinkronkanHudDomba);
        ['timer', 'score', 'phaseText'].forEach(id => {
            // Jika teks timer/skor/fase utama berubah, HUD game domba ikut diperbarui.
            observerHud.observe(cari(id), { childList: true });
        });

        // Matikan klik kanan agar tidak mengganggu interaksi drag di game.
        game.addEventListener('contextmenu', event => event.preventDefault());
        // Mulai ronde pertama saat partial game selesai diinisialisasi.
        renderAntarRound();
    }
</script>