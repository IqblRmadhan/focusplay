<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Main <?php echo e($game->nama_game); ?> - FocusPlay</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: var(--font-sans, Arial, sans-serif);
    background: var(--color-background-tertiary, #f5f5f5);
    color: var(--color-text-primary, #1a1a1a);
    min-height: 100vh;
    padding: 1.5rem;
  }

  .header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1.5rem;
  }

  .back-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border: 0.5px solid var(--color-border-secondary, #ccc);
    border-radius: var(--border-radius-md, 8px);
    background: var(--color-background-primary, #fff);
    color: var(--color-text-secondary, #555);
    text-decoration: none;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.15s;
  }
  .back-btn:hover { background: var(--color-background-secondary, #f0f0f0); }

  h2 {
    font-size: 20px;
    font-weight: 500;
    color: var(--color-text-primary, #111);
    flex: 1;
  }

  .player-badge {
    font-size: 13px;
    padding: 5px 12px;
    background: var(--color-background-info, #e6f1fb);
    color: var(--color-text-info, #185fa5);
    border-radius: 99px;
    font-weight: 500;
  }

  .stats-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
    gap: 10px;
    margin-bottom: 1.25rem;
  }

  .stat-card {
    background: var(--color-background-primary, #fff);
    border: 0.5px solid var(--color-border-tertiary, #e0e0e0);
    border-radius: var(--border-radius-md, 8px);
    padding: 10px 14px;
    text-align: center;
  }
  .stat-label {
    font-size: 11px;
    color: var(--color-text-secondary, #888);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 4px;
  }
  .stat-value {
    font-size: 22px;
    font-weight: 500;
    color: var(--color-text-primary, #111);
    line-height: 1.2;
  }
  .stat-unit {
    font-size: 12px;
    color: var(--color-text-secondary, #888);
  }

  .stat-card.timer-card .stat-value { color: #185fa5; }
  .stat-card.score-card .stat-value { color: #0f6e56; }
  .stat-card.correct-card .stat-value { color: #3b6d11; }
  .stat-card.wrong-card .stat-value { color: #993c1d; }
  .stat-card.accuracy-card .stat-value { color: #533ab7; }
  .stat-card.phase-card .stat-value { color: #ba7517; }

  .setting-info {
    font-size: 12px;
    color: var(--color-text-secondary, #888);
    margin-bottom: 1rem;
    padding: 8px 12px;
    background: var(--color-background-secondary, #f9f9f9);
    border-radius: var(--border-radius-md, 8px);
    border-left: 3px solid #378add;
  }

  .status-toast {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%) translateY(-60px);
    background: var(--color-background-primary, #fff);
    border: 0.5px solid var(--color-border-secondary, #ccc);
    border-radius: 99px;
    padding: 8px 20px;
    font-size: 14px;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
    z-index: 999;
    pointer-events: none;
  }
  .status-toast.show { transform: translateX(-50%) translateY(0); }
  .status-toast.phase-up { color: #0f6e56; border-color: #5dcaa5; }
  .status-toast.phase-down { color: #993c1d; border-color: #f0997b; }

  .game-area {
    background: var(--color-background-primary, #fff);
    border: 0.5px solid var(--color-border-tertiary, #e0e0e0);
    border-radius: var(--border-radius-lg, 12px);
    min-height: 320px;
    padding: 2rem;
    margin-bottom: 1.5rem;
    position: relative;
  }

  .game-title {
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 6px;
  }
  .game-desc {
    font-size: 14px;
    color: var(--color-text-secondary, #777);
    margin-bottom: 1.5rem;
  }

  .circles-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    justify-content: center;
    padding: 1rem 0;
  }

  .circle {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    cursor: pointer;
    transition: transform 0.12s ease;
    border: 3px solid transparent;
  }
  .circle:hover { transform: scale(1.1); }
  .circle:active { transform: scale(0.95); }

  .circle.red    { background: #e24b4a; border-color: #a32d2d; }
  .circle.gray   { background: #b4b2a9; border-color: #5f5e5a; }
  .circle.blue   { background: #378add; border-color: #185fa5; }
  .circle.green  { background: #639922; border-color: #3b6d11; }
  .circle.yellow { background: #ef9f27; border-color: #854f0b; }

  /* ── ANTAR KE RUMAH ── */
  .drag-scene {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.5rem;
  }

  .drag-item-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
  }

  .drag-item {
    width: 90px;
    height: 90px;
    border-radius: var(--border-radius-md, 8px);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: grab;
    font-size: 13px;
    font-weight: 500;
    color: #fff;
    border: 3px solid rgba(0,0,0,0.15);
    transition: opacity 0.15s, transform 0.12s;
    user-select: none;
  }
  .drag-item:active { cursor: grabbing; opacity: 0.75; transform: scale(0.95); }

  .drag-label {
    font-size: 13px;
    font-weight: 500;
    color: var(--color-text-secondary, #666);
  }

  .drag-instruction {
    font-size: 14px;
    font-weight: 500;
    padding: 8px 18px;
    background: #e6f1fb;
    color: #185fa5;
    border-radius: 99px;
  }

  .drop-zones {
    display: flex;
    gap: 14px;
    justify-content: center;
    flex-wrap: wrap;
  }

  .drop-zone {
    width: 100px;
    height: 100px;
    border: 2.5px dashed #ccc;
    border-radius: var(--border-radius-md, 8px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 500;
    text-align: center;
    transition: border-color 0.15s, background 0.15s, transform 0.12s;
    cursor: default;
  }
  .drop-zone .zone-icon { font-size: 28px; line-height: 1; }
  .drop-zone.drag-over  { background: #f5f5f5; transform: scale(1.06); }
  .drop-zone.flash-ok   { background: #eaf3de; border-color: #639922; border-style: solid; }
  .drop-zone.flash-err  { background: #fcebeb; border-color: #e24b4a; border-style: solid; }
  /* ── END ANTAR KE RUMAH ── */

  .card-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    padding: 0.5rem 0;
  }
  .card {
    width: 86px;
    height: 86px;
    border: 0.5px solid var(--color-border-secondary, #ccc);
    border-radius: var(--border-radius-md, 8px);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 32px;
    background: var(--color-background-secondary, #f8f8f8);
    transition: transform 0.12s ease, background 0.15s;
    user-select: none;
  }
  .card:hover { transform: scale(1.05); }
  .card.matched {
    background: #eaf3de;
    border-color: #639922;
    pointer-events: none;
  }

  .number-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    padding: 0.5rem 0;
  }
  .number-tile {
    width: 72px;
    height: 72px;
    border: 0.5px solid var(--color-border-secondary, #ccc);
    border-radius: var(--border-radius-md, 8px);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 26px;
    font-weight: 500;
    background: var(--color-background-primary, #fff);
    transition: transform 0.12s ease, background 0.15s, opacity 0.2s;
  }
  .number-tile:hover { transform: scale(1.08); background: var(--color-background-secondary, #f5f5f5); }
  .number-tile:active { transform: scale(0.95); }

  .color-instruction {
    font-size: 16px;
    font-weight: 500;
    text-align: center;
    margin-bottom: 1.5rem;
    padding: 10px;
    background: var(--color-background-secondary, #f5f5f5);
    border-radius: var(--border-radius-md, 8px);
  }

  .finish-btn {
    display: block;
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: var(--border-radius-md, 8px);
    background: #185fa5;
    color: #fff;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s, transform 0.1s;
    margin-top: 0.5rem;
  }
  .finish-btn:hover { background: #0c447c; }
  .finish-btn:active { transform: scale(0.98); }

  .phase-indicator {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #faeeda;
    color: #854f0b;
    border-radius: 99px;
    padding: 4px 14px;
    font-size: 13px;
    font-weight: 500;
  }
</style>
</head>
<body>

<div class="header">
  <a class="back-btn" href="<?php echo e(route('game.show', ['slug' => $game->slug, 'anak_id' => $anak->id])); ?>">
    ← Kembali
  </a>
  <h2><?php echo e($game->nama_game); ?></h2>
  <span class="player-badge"><?php echo e($anak->nama); ?></span>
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
  Fase <?php echo e($setting->fase); ?> &nbsp;·&nbsp;
  Waktu <?php echo e($setting->batas_waktu); ?> detik &nbsp;·&nbsp;
  Kecepatan <?php echo e($setting->kecepatan_objek); ?>

</div>

<div class="game-area" id="gameArea">
  <div class="phase-indicator">Fase <span id="phaseIndicator">1</span></div>

  <?php if($game->slug == 'tap-si-merah'): ?>
    <p class="game-title">Tap si Merah</p>
    <p class="game-desc">Klik hanya lingkaran merah. Jangan klik warna lain!</p>
    <div class="circles-wrap" id="tapContainer"></div>

  <?php elseif($game->slug == 'antar-ke-rumah'): ?>
    <p class="game-title">Antar ke Rumah</p>
    <p class="game-desc">Seret kotak ke rumah dengan warna yang sama.</p>
    <div class="drag-scene" id="dragScene">
      <div class="drag-item-wrap">
        <div class="drag-item" id="dragItem" draggable="true"></div>
        <span class="drag-label" id="dragLabel"></span>
      </div>
      <div class="drag-instruction" id="dragInstruction"></div>
      <div class="drop-zones" id="dropZones"></div>
    </div>

  <?php elseif($game->slug == 'pasang-kartu'): ?>
    <p class="game-title">Pasang Kartu</p>
    <p class="game-desc">Cari pasangan kartu yang sama.</p>
    <div class="card-grid" id="cardContainer"></div>

  <?php elseif($game->slug == 'urutkan-angka'): ?>
    <p class="game-title">Urutkan Angka</p>
    <p class="game-desc">Klik angka secara berurutan dari kecil ke besar.</p>
    <div class="number-grid" id="numberContainer"></div>

  <?php elseif($game->slug == 'tangkap-warna'): ?>
    <p class="game-title">Tangkap Warna</p>
    <p class="color-instruction" id="colorInstruction">Menunggu...</p>
    <div class="circles-wrap" id="colorContainer"></div>
  <?php endif; ?>

</div>

<form id="resultForm" action="<?php echo e(route('game.simpan')); ?>" method="POST">
  <?php echo csrf_field(); ?>
  <input type="hidden" name="anak_id" value="<?php echo e($anak->id); ?>">
  <input type="hidden" name="game_id" value="<?php echo e($game->id); ?>">
  <input type="hidden" name="durasi" id="durasiInput">
  <input type="hidden" name="skor" id="skorInput">
  <input type="hidden" name="akurasi" id="akurasiInput">
  <input type="hidden" name="fase" id="faseInput">
  <input type="hidden" name="response_time" id="responseTimeInput">
  <button type="button" class="finish-btn" onclick="finishGame()">Selesai Bermain</button>
</form>

<div class="status-toast" id="statusToast"></div>

<script>
  const gameSlug = "<?php echo e($game->slug); ?>";
  let timeLeft = Number("<?php echo e($setting->batas_waktu ?? 60); ?>");
  let initialTime = Number("<?php echo e($setting->batas_waktu ?? 60); ?>");

  let score = 0;
  let correct = 0;
  let wrong = 0;
  let startTime = Date.now();

  let phase = 1;
  let objectSpeed = Number("<?php echo e($setting->kecepatan_objek ?? 1.0); ?>");

  let consecutiveCorrect = 0;
  let consecutiveWrong = 0;
  let isFinished = false;
  let phaseLock = false;

  const timerEl       = document.getElementById('timer');
  const scoreEl       = document.getElementById('score');
  const correctEl     = document.getElementById('correct');
  const wrongEl       = document.getElementById('wrong');
  const accuracyEl    = document.getElementById('accuracy');
  const phaseText     = document.getElementById('phaseText');
  const phaseIndicator= document.getElementById('phaseIndicator');
  const toastEl       = document.getElementById('statusToast');

  let toastTimeout;

  function showStatus(message, type = '') {
    clearTimeout(toastTimeout);
    toastEl.textContent = message;
    toastEl.className = 'status-toast show ' + type;
    toastTimeout = setTimeout(() => { toastEl.className = 'status-toast'; }, 1400);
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
    if (phaseLock) return;

    if (consecutiveCorrect >= 5 && phase < 3) {
      phaseLock = true;
      phase++;
      consecutiveCorrect = 0;
      consecutiveWrong = 0;
      phaseText.innerText = phase;
      phaseIndicator.innerText = phase;
      showStatus('Naik ke Fase ' + phase + '!', 'phase-up');
      restartCurrentGame();
      setTimeout(() => { phaseLock = false; }, 300);
      return;
    }

    if (consecutiveWrong >= 3 && phase > 1) {
      phaseLock = true;
      phase--;
      consecutiveCorrect = 0;
      consecutiveWrong = 0;
      phaseText.innerText = phase;
      phaseIndicator.innerText = phase;
      showStatus('Turun ke Fase ' + phase, 'phase-down');
      restartCurrentGame();
      setTimeout(() => { phaseLock = false; }, 300);
      return;
    }

    phaseText.innerText = phase;
    phaseIndicator.innerText = phase;
  }

  function flashStat(el, color) {
    el.style.transition = 'color 0.1s';
    el.style.color = color;
    setTimeout(() => { el.style.color = ''; }, 500);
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
    if (isFinished) return;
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

    document.getElementById('resultForm').submit();
  }

  function shuffle(array) {
    return array.slice().sort(() => Math.random() - 0.5);
  }

  function restartCurrentGame() {
    if (gameSlug === 'tap-si-merah') initTapSiMerah();
    if (gameSlug === 'antar-ke-rumah') renderAntarRound();
    if (gameSlug === 'pasang-kartu') {
      document.getElementById('cardContainer').innerHTML = '';
      initPasangKartu();
    }
    if (gameSlug === 'urutkan-angka') {
      document.getElementById('numberContainer').innerHTML = '';
      initUrutkanAngka();
    }
    if (gameSlug === 'tangkap-warna') initTangkapWarna();
  }

  // ─────────────────────────────────────────────
  // GAME 1: TAP SI MERAH
  // ─────────────────────────────────────────────
  function initTapSiMerah() {
    const container = document.getElementById('tapContainer');

    function renderCircles() {
      container.innerHTML = '';
      let colors = [];
      if (phase === 1)      colors = shuffle(['red', 'gray', 'gray']);
      else if (phase === 2) colors = shuffle(['red', 'gray', 'blue', 'green']);
      else                  colors = shuffle(['red', 'gray', 'blue', 'green', 'yellow', 'gray']);

      colors.forEach(color => {
        const circle = document.createElement('div');
        circle.className = 'circle ' + color;
        circle.onclick = function () {
          if (isFinished) return;
          if (color === 'red') {
            addCorrect(10);
            showStatus('Benar! +10', 'phase-up');
          } else {
            addWrong();
            showStatus('Bukan merah! -2', 'phase-down');
          }
          renderCircles();
        };
        container.appendChild(circle);
      });
    }

    renderCircles();
  }

  // ─────────────────────────────────────────────
  // GAME 2: ANTAR KE RUMAH
  // ─────────────────────────────────────────────
  const antarColorDefs = [
    { name: 'Merah',  bg: '#e24b4a', border: '#a32d2d', icon: '🏠' },
    { name: 'Biru',   bg: '#378add', border: '#185fa5', icon: '🏡' },
    { name: 'Hijau',  bg: '#639922', border: '#3b6d11', icon: '🏘️' },
    { name: 'Kuning', bg: '#ef9f27', border: '#854f0b', icon: '🏚️' },
  ];

  let antarTarget = null;
  let antarLocked = false;

  function getAntarColors() {
    if (phase === 1) return antarColorDefs.slice(0, 2);
    if (phase === 2) return antarColorDefs.slice(0, 3);
    return antarColorDefs.slice(0, 4);
  }

  function renderAntarRound() {
    if (isFinished) return;
    antarLocked = false;

    const active = shuffle(getAntarColors());
    antarTarget  = active[Math.floor(Math.random() * active.length)];

    const dragItem    = document.getElementById('dragItem');
    const dragLabel   = document.getElementById('dragLabel');
    const dragInstr   = document.getElementById('dragInstruction');
    const dropZones   = document.getElementById('dropZones');

    // Update kotak drag sesuai target
    dragItem.style.background  = antarTarget.bg;
    dragItem.style.borderColor = antarTarget.border;
    dragItem.innerText         = '';
    dragLabel.innerText        = antarTarget.name;
    dragInstr.innerText        = 'Seret kotak ' + antarTarget.name + ' ke rumah ' + antarTarget.name + '!';

    // Rebuild drop zones (posisi diacak tiap ronde)
    dropZones.innerHTML = '';
    active.forEach(col => {
      const zone = document.createElement('div');
      zone.className      = 'drop-zone';
      zone.dataset.color  = col.name;
      zone.style.borderColor = col.border;
      zone.style.color       = col.border;
      zone.innerHTML = '<div class="zone-icon">' + col.icon + '</div><span>' + col.name + '</span>';

      zone.addEventListener('dragover', e => {
        e.preventDefault();
        if (!antarLocked) zone.classList.add('drag-over');
      });
      zone.addEventListener('dragleave', () => {
        zone.classList.remove('drag-over');
      });
      zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('drag-over');
        if (isFinished || antarLocked) return;

        const dropped = e.dataTransfer.getData('antarTarget');
        if (dropped !== antarTarget.name) return; // stale drag, abaikan

        antarLocked = true;

        if (dropped === zone.dataset.color) {
          zone.classList.add('flash-ok');
          addCorrect(15);
          showStatus('Benar! +15', 'phase-up');
        } else {
          zone.classList.add('flash-err');
          addWrong();
          showStatus('Salah rumah! -2', 'phase-down');
        }

        setTimeout(() => {
          zone.classList.remove('flash-ok', 'flash-err');
          // hanya render ronde baru jika fase tidak berubah (updatePhase sudah handle restart)
          if (!phaseLock) renderAntarRound();
        }, 500);
      });

      dropZones.appendChild(zone);
    });
  }

  function initAntarKeRumah() {
    const dragItem = document.getElementById('dragItem');

    dragItem.addEventListener('dragstart', e => {
      if (!antarTarget) return;
      e.dataTransfer.setData('antarTarget', antarTarget.name);
    });

    renderAntarRound();
  }

  // ─────────────────────────────────────────────
  // GAME 3: PASANG KARTU
  // ─────────────────────────────────────────────
  function initPasangKartu() {
    const container = document.getElementById('cardContainer');
    let icons = [];
    if (phase === 1)      icons = shuffle(['☀️', '☀️', '⭐', '⭐']);
    else if (phase === 2) icons = shuffle(['☀️', '☀️', '⭐', '⭐', '🍎', '🍎']);
    else                  icons = shuffle(['☀️', '☀️', '⭐', '⭐', '🍎', '🍎', '🌙', '🌙']);

    let openedCards = [];
    let matchedCards = [];

    icons.forEach((icon, index) => {
      const card = document.createElement('div');
      card.className = 'card';
      card.dataset.icon = icon;
      card.dataset.index = index;
      card.innerText = '?';

      card.onclick = function () {
        if (isFinished) return;
        if (matchedCards.includes(index)) return;
        if (openedCards.length >= 2) return;
        if (openedCards.find(item => item.index == index)) return;

        card.innerText = icon;
        openedCards.push({ index, icon, element: card });

        if (openedCards.length === 2) {
          setTimeout(() => {
            if (openedCards[0].icon === openedCards[1].icon) {
              addCorrect(20);
              showStatus('Pasangan ditemukan! +20', 'phase-up');
              openedCards[0].element.classList.add('matched');
              openedCards[1].element.classList.add('matched');
              matchedCards.push(openedCards[0].index, openedCards[1].index);
            } else {
              addWrong();
              showStatus('Tidak cocok! -2', 'phase-down');
              openedCards[0].element.innerText = '?';
              openedCards[1].element.innerText = '?';
            }
            openedCards = [];
            if (matchedCards.length === icons.length) {
              setTimeout(() => {
                container.innerHTML = '';
                initPasangKartu();
              }, 700);
            }
          }, 600);
        }
      };

      container.appendChild(card);
    });
  }

  // ─────────────────────────────────────────────
  // GAME 4: URUTKAN ANGKA
  // ─────────────────────────────────────────────
  function initUrutkanAngka() {
    const container = document.getElementById('numberContainer');
    let maxNumber = 5;
    if (phase === 1)      maxNumber = 3;
    else if (phase === 2) maxNumber = 5;
    else                  maxNumber = 7;

    const numbers = shuffle(Array.from({ length: maxNumber }, (_, i) => i + 1));
    let nextNumber = 1;

    numbers.forEach(number => {
      const tile = document.createElement('div');
      tile.className = 'number-tile';
      tile.innerText = number;

      tile.onclick = function () {
        if (isFinished) return;
        if (number === nextNumber) {
          addCorrect(10);
          showStatus('Benar! +10', 'phase-up');
          tile.style.opacity = '0';
          tile.style.pointerEvents = 'none';
          nextNumber++;
          if (nextNumber > maxNumber) {
            setTimeout(() => {
              container.innerHTML = '';
              initUrutkanAngka();
            }, 700);
          }
        } else {
          addWrong();
          tile.style.background = '#fcebeb';
          setTimeout(() => { tile.style.background = ''; }, 400);
          showStatus('Bukan urutan berikutnya!', 'phase-down');
        }
      };

      container.appendChild(tile);
    });
  }

  // ─────────────────────────────────────────────
  // GAME 5: TANGKAP WARNA
  // ─────────────────────────────────────────────
  function initTangkapWarna() {
    const instruction = document.getElementById('colorInstruction');
    const container   = document.getElementById('colorContainer');

    const colorList = [
      { name: 'Merah',  class: 'red'   },
      { name: 'Biru',   class: 'blue'  },
      { name: 'Hijau',  class: 'green' },
      { name: 'Kuning', class: 'yellow'}
    ];

    function renderColorGame() {
      container.innerHTML = '';
      let options = [];
      if (phase === 1)      options = shuffle(colorList.slice(0, 2));
      else if (phase === 2) options = shuffle(colorList.slice(0, 3));
      else                  options = shuffle([...colorList]);

      const target = options[Math.floor(Math.random() * options.length)];
      instruction.innerText = 'Tangkap warna: ' + target.name;

      options.forEach(color => {
        const circle = document.createElement('div');
        circle.className = 'circle ' + color.class;
        circle.onclick = function () {
          if (isFinished) return;
          if (color.class === target.class) {
            addCorrect(10);
            showStatus('Benar! +10', 'phase-up');
          } else {
            addWrong();
            showStatus('Warna salah! -2', 'phase-down');
          }
          renderColorGame();
        };
        container.appendChild(circle);
      });
    }

    renderColorGame();
  }

  // ─────────────────────────────────────────────
  // INIT
  // ─────────────────────────────────────────────
  if (gameSlug === 'tap-si-merah')   initTapSiMerah();
  if (gameSlug === 'antar-ke-rumah') initAntarKeRumah();
  if (gameSlug === 'pasang-kartu')   initPasangKartu();
  if (gameSlug === 'urutkan-angka')  initUrutkanAngka();
  if (gameSlug === 'tangkap-warna')  initTangkapWarna();
</script>

</body>
</html><?php /**PATH C:\xampp\htdocs\pplayfocus\resources\views/game/play.blade.php ENDPATH**/ ?>