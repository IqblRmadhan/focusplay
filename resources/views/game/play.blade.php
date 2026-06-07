@php
  $gamePageClasses = [
    'antar-si-domba' => 'antar-si-domba-page',
    'urutkan-angka' => 'urutkan-angka-page',
    'pasang-kartu' => 'pasang-kartu-page',
  ];

  $gamePageClass = $gamePageClasses[$game->slug] ?? '';
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
  <title>Main {{ $game->nama_game }} - FocusPlay</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/game-play.css') }}">
  <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
</head>

<body class="{{ $gamePageClass }}">

  <div class="header">
    <a class="btn-kembali" href="{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}">Kembali</a>
    <h2>{{ $game->nama_game }}</h2>
    <span class="player-badge">{{ $anak->nama }}</span>
  </div>

  <div class="stats-row">
    <div class="stat-card timer-card">
      <div class="stat-label">Waktu</div>
      <div class="stat-value"><span id="timer">0</span></div>
      <div class="stat-unit">detik</div>
    </div>
    <div class="stat-card score-card">
      <div class="stat-label">Skor</div>
      <div class="stat-value" id="score">0</div>
    </div>
    <div class="stat-card correct-card">
      <div class="stat-label">Benar</div>
      <div class="stat-value" id="correct">0</div>
    </div>
    <div class="stat-card wrong-card">
      <div class="stat-label">Salah</div>
      <div class="stat-value" id="wrong">0</div>
    </div>
    <div class="stat-card accuracy-card">
      <div class="stat-label">Akurasi</div>
      <div class="stat-value"><span id="accuracy">0</span><span class="stat-unit">%</span></div>
    </div>
    <div class="stat-card phase-card">
      <div class="stat-label">Fase</div>
      <div class="stat-value" id="phaseText">1</div>
    </div>
  </div>

  <div class="setting-info">
    Fase {{ $setting->fase_terkini ?? 1 }} &nbsp;&middot;&nbsp;
    Waktu {{ $setting->batas_waktu }} detik
  </div>

  <div class="game-area" id="gameArea">
    <div class="phase-indicator">Fase <span id="phaseIndicator">1</span></div>

    @if ($game->slug == 'antar-si-domba')
    @include('game.partials.antar-si-domba')

    @elseif ($game->slug == 'pasang-kartu')
    @include('game.partials.pasang-kartu')

    @elseif ($game->slug == 'urutkan-angka')
    @include('game.partials.urutkan-angka')

    @else
    <p class="game-title">Game tidak ditemukan</p>
    <p class="game-desc">Permainan belum tersedia.</p>
    @endif
  </div>

  <form id="resultForm" action="{{ route('game.simpan') }}" method="POST">
    @csrf
    <input type="hidden" name="anak_id" value="{{ $anak->id }}">
    <input type="hidden" name="game_id" value="{{ $game->id }}">
    <input type="hidden" name="durasi" id="durasiInput">
    <input type="hidden" name="skor" id="skorInput">
    <input type="hidden" name="akurasi" id="akurasiInput">
    <input type="hidden" name="fase" id="faseInput">
    <input type="hidden" name="response_time" id="responseTimeInput">
    <button type="button" class="finish-btn" onclick="finishGame()">Selesai Bermain</button>
  </form>

  <div class="status-toast" id="statusToast"></div>

  <div class="result-overlay" id="resultOverlay" aria-hidden="true">
    <div class="result-card" role="dialog" aria-modal="true" aria-labelledby="resultCardTitle">
      <span class="result-card-badge">Permainan selesai</span>
      <h3 id="resultCardTitle">Hasil Sementara</h3>
      <p>Data sudah siap disimpan. Tekan lanjut untuk membuat catatan AI dan membuka halaman hasil lengkap.</p>

      <div class="result-card-grid">
        <div class="result-mini-card">
          <span class="result-metric-label">Skor</span>
          <strong class="result-metric-value" id="resultCardScore">0</strong>
        </div>
        <div class="result-mini-card">
          <span class="result-metric-label">Akurasi</span>
          <strong class="result-metric-value">
            <span id="resultCardAccuracy">0</span><span class="result-metric-unit">%</span>
          </strong>
        </div>
        <div class="result-mini-card">
          <span class="result-metric-label">Durasi</span>
          <strong class="result-metric-value">
            <span id="resultCardDuration">0</span><span class="result-metric-unit"> detik</span>
          </strong>
        </div>
        <div class="result-mini-card">
          <span class="result-metric-label">Fase</span>
          <strong class="result-metric-value" id="resultCardPhase">1</strong>
        </div>
      </div>

      <div class="result-card-actions">
        <button type="button" class="result-save-btn" onclick="submitResult()">Simpan & Lihat Hasil</button>
        <a class="result-dashboard-btn" href="{{ route('dashboard', ['anak_id' => $anak->id]) }}">Kembali ke Dashboard</a>
      </div>
    </div>
  </div>

  <script>
    const gameSlug = "{{ $game->slug }}";
    const adaptiveMode = Number("{{ (int) ($setting->mode_adaptif ?? false) }}") === 1;
    const adaptiveUpThreshold = Number("{{ $setting->naik_threshold ?? 5 }}");
    const adaptiveDownThreshold = Number("{{ $setting->turun_threshold ?? 3 }}");
    let timeLeft = Number("{{ $setting->batas_waktu ?? 60 }}");
    let initialTime = Number("{{ $setting->batas_waktu ?? 60 }}");

    let score = 0;
    let correct = 0;
    let wrong = 0;
    let startTime = Date.now();

    let phase = adaptiveMode
      ? Number("{{ $setting->fase_terkini ?? 1 }}")
      : 1;

    let consecutiveCorrect = 0;
    let consecutiveWrong = 0;
    let isFinished = false;
    let phaseLock = false;
    let resultReady = false;

    const timerEl = document.getElementById('timer');
    const scoreEl = document.getElementById('score');
    const correctEl = document.getElementById('correct');
    const wrongEl = document.getElementById('wrong');
    const accuracyEl = document.getElementById('accuracy');
    const phaseText = document.getElementById('phaseText');
    const phaseIndicator = document.getElementById('phaseIndicator');
    const toastEl = document.getElementById('statusToast');
    const resultOverlay = document.getElementById('resultOverlay');

    let toastTimeout;

    function syncAntarPageZoom() {
      if (gameSlug !== 'antar-si-domba') return;

      const viewportZoom = window.visualViewport
        ? window.visualViewport.scale || 1
        : 1;
      const windowZoom = window.outerWidth && window.innerWidth
        ? window.outerWidth / window.innerWidth
        : 1;
      const zoom = Math.min(2, Math.max(0.5, Math.abs(viewportZoom - 1) > 0.01 ? viewportZoom : windowZoom));

      document.body.style.setProperty('--antar-page-zoom', zoom.toFixed(3));
    }

    function showStatus(message, type = '') {
      clearTimeout(toastTimeout);
      toastEl.textContent = message;
      toastEl.className = 'status-toast show ' + type;
      toastTimeout = setTimeout(() => {
        toastEl.className = 'status-toast';
      }, 1400);
    }

    timerEl.innerText = timeLeft;
    phaseText.innerText = phase;
    phaseIndicator.innerText = phase;

    const timer = setInterval(() => {
      timeLeft--;
      timerEl.innerText = timeLeft;
      if (timeLeft <= 0) finishGame();
    }, 1000);

    function updateStats() {
      const total = correct + wrong;
      const accuracy = total > 0 ? Math.round((correct / total) * 100) : 0;
      scoreEl.innerText = score;
      correctEl.innerText = correct;
      wrongEl.innerText = wrong;
      accuracyEl.innerText = accuracy;
    }

    function updatePhase() {
      if (!adaptiveMode) {
        phaseText.innerText = phase;
        phaseIndicator.innerText = phase;
        return;
      }

      if (phaseLock) return;

      if (consecutiveCorrect >= adaptiveUpThreshold && phase < 3) {
        phaseLock = true;
        phase++;
        consecutiveCorrect = 0;
        consecutiveWrong = 0;
        phaseText.innerText = phase;
        phaseIndicator.innerText = phase;
        showStatus('Naik ke Fase ' + phase + '!', 'phase-up');
        restartCurrentGame();
        setTimeout(() => {
          phaseLock = false;
        }, 300);
        return;
      }

      if (consecutiveWrong >= adaptiveDownThreshold && phase > 1) {
        phaseLock = true;
        phase--;
        consecutiveCorrect = 0;
        consecutiveWrong = 0;
        phaseText.innerText = phase;
        phaseIndicator.innerText = phase;
        showStatus('Turun ke Fase ' + phase, 'phase-down');
        restartCurrentGame();
        setTimeout(() => {
          phaseLock = false;
        }, 300);
        return;
      }

      phaseText.innerText = phase;
      phaseIndicator.innerText = phase;
    }

    function flashStat(el, color) {
      el.style.transition = 'color 0.1s';
      el.style.color = color;
      setTimeout(() => {
        el.style.color = '';
      }, 500);
    }

    function addCorrect(point = 10) {
      correct++;
      score += point;
      consecutiveCorrect++;
      consecutiveWrong = 0;
      flashStat(scoreEl, '#0f6e56');
      updateStats();
      updatePhase();
    }

    function addWrong() {
      wrong++;
      if (score > 0) score -= 2;
      consecutiveWrong++;
      consecutiveCorrect = 0;
      flashStat(wrongEl, '#993c1d');
      updateStats();
      updatePhase();
    }

    function finishGame() {
      if (isFinished) {
        return;
      }

      isFinished = true;
      clearInterval(timer);

      const total = correct + wrong;
      const accuracy = total > 0 ? Math.round((correct / total) * 100) : 0;
      const duration = initialTime - timeLeft;
      const responseTime = total > 0 ? ((Date.now() - startTime) / 1000 / total).toFixed(2) : 0;

      document.getElementById('durasiInput').value = duration;
      document.getElementById('skorInput').value = score;
      document.getElementById('akurasiInput').value = accuracy;
      document.getElementById('faseInput').value = phase;
      document.getElementById('responseTimeInput').value = responseTime;

      document.getElementById('resultCardScore').innerText = score;
      document.getElementById('resultCardAccuracy').innerText = accuracy;
      document.getElementById('resultCardDuration').innerText = duration;
      document.getElementById('resultCardPhase').innerText = phase;

      resultReady = true;
      resultOverlay.classList.add('is-open');
      resultOverlay.setAttribute('aria-hidden', 'false');
    }

    function exitCurrentGame() {
      isFinished = true;
      clearInterval(timer);
      window.location.href = "{{ route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id]) }}";
    }

    function submitResult() {
      if (!resultReady) return;

      document.getElementById('resultForm').submit();
    }

    function shuffle(array) {
      return array.slice().sort(() => Math.random() - 0.5);
    }

    function restartCurrentGame() {
      if (gameSlug === 'antar-si-domba') {
        renderAntarRound();
      }

      if (gameSlug === 'pasang-kartu') {
        document.getElementById('cardContainer').innerHTML = '';
        initPasangKartu();
      }

      if (gameSlug === 'urutkan-angka') {
        document.getElementById('numberContainer').innerHTML = '';
        initUrutkanAngka();
      }

    }



    // ─────────────────────────────────────────────
    // INIT
    // ─────────────────────────────────────────────
    syncAntarPageZoom();
    window.addEventListener('resize', syncAntarPageZoom);
    if (window.visualViewport) {
      window.visualViewport.addEventListener('resize', syncAntarPageZoom);
    }

    if (gameSlug === 'antar-si-domba') initAntarSiDomba();
    if (gameSlug === 'pasang-kartu') initPasangKartu();
    if (gameSlug === 'urutkan-angka') initUrutkanAngka();
  </script>

    @include('layout.footer')
</body>

</html>
