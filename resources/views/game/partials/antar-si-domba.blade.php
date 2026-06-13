@php
    $antarSiDombaPath = 'images/games/antar-si-domba/';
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
                <img src="{{ asset($antarSiDombaPath . 'domba_biru.webp') }}" alt="">
                <span class="sheep-about-arrow">&rarr;</span>
                <img src="{{ asset($antarSiDombaPath . 'rumah_biru.webp') }}" alt="">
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
    const antarAssetBase = "{{ asset($antarSiDombaPath) }}/";
    const antarColorDefs = [
        { name: 'biru', label: 'Biru', sheep: 'domba_biru.webp', home: 'rumah_biru.webp' },
        { name: 'kuning', label: 'Kuning', sheep: 'domba_kuning.webp', home: 'rumah_kuning.webp' },
        { name: 'pink', label: 'Pink', sheep: 'domba_pink.webp', home: 'rumah_pink.webp' },
        { name: 'putih', label: 'Putih', sheep: 'domba_putih.webp', home: 'rumah_putih.webp' },
    ];

    let antarTarget = null;
    let antarLocked = false;
    let antarDrag = null;

    function getAntarColors() {
        if (phase === 1) return antarColorDefs.slice(0, 2);
        if (phase === 2) return antarColorDefs.slice(0, 3);
        return antarColorDefs.slice(0, 4);
    }

    function syncSheepHud() {
        const sheepTimer = document.getElementById('sheepTimer');
        const sheepScore = document.getElementById('sheepScore');
        const sheepPhase = document.getElementById('sheepPhase');

        if (sheepTimer) sheepTimer.textContent = timeLeft;
        if (sheepScore) sheepScore.textContent = score;
        if (sheepPhase) sheepPhase.textContent = phase;
    }

    function resetSheepPosition() {
        const sheep = document.getElementById('sheepDrag');
        sheep.style.left = '50%';
        sheep.style.top = '43%';
        sheep.style.transform = 'translate(-50%, -50%)';
    }

    function setRandomSheepPosition() {
        const sheep = document.getElementById('sheepDrag');
        const stage = document.getElementById('sheepStage');
        const stageRect = stage.getBoundingClientRect();
        const sheepRect = sheep.getBoundingClientRect();
        const paddingX = Math.max(sheepRect.width / 2, stageRect.width * 0.18);
        const minY = stageRect.height * 0.68;
        const maxY = stageRect.height * 0.84;
        const minX = paddingX;
        const maxX = stageRect.width - paddingX;
        const x = minX + Math.random() * Math.max(1, maxX - minX);
        const y = minY + Math.random() * Math.max(1, maxY - minY);

        sheep.style.left = (x / stageRect.width * 100) + '%';
        sheep.style.top = (y / stageRect.height * 100) + '%';
        sheep.style.transform = 'translate(-50%, -50%)';
    }

    function renderAntarRound() {
        if (isFinished) return;

        antarLocked = false;
        antarDrag = null;

        const active = shuffle(getAntarColors());
        antarTarget = active[Math.floor(Math.random() * active.length)];

        const sheep = document.getElementById('sheepDrag');
        const sheepImage = document.getElementById('sheepDragImage');
        const targets = document.getElementById('sheepTargets');

        sheepImage.src = antarAssetBase + antarTarget.sheep;
        sheepImage.alt = 'Domba ' + antarTarget.label;
        sheep.setAttribute('aria-label', 'Domba ' + antarTarget.label);
        resetSheepPosition();
        requestAnimationFrame(setRandomSheepPosition);

        targets.className = 'sheep-targets count-' + active.length;
        targets.innerHTML = '';

        active.forEach(col => {
            const home = document.createElement('button');
            home.className = 'sheep-home';
            home.type = 'button';
            home.dataset.color = col.name;
            home.setAttribute('aria-label', 'Rumah ' + col.label);
            home.innerHTML = '<img src="' + antarAssetBase + col.home + '" alt="Rumah ' + col.label + '" draggable="false">';
            targets.appendChild(home);
        });

        syncSheepHud();
    }

    function finishAntarDrop(home) {
        if (isFinished || antarLocked || !home) return;

        antarLocked = true;

        if (home.dataset.color === antarTarget.name) {
            home.classList.add('flash-ok');
            addCorrect(15);
            showStatus('Benar! +15', 'phase-up');
        } else {
            home.classList.add('flash-err');
            addWrong();
            showStatus('Salah rumah! -2', 'phase-down');
        }

        syncSheepHud();

        setTimeout(() => {
            home.classList.remove('flash-ok', 'flash-err');

            if (!phaseLock) {
                renderAntarRound();
            }
        }, 500);
    }

    function getHomeUnderPointer(clientX, clientY) {
        return [...document.querySelectorAll('.sheep-home')].find(home => {
            const rect = home.getBoundingClientRect();
            return clientX >= rect.left && clientX <= rect.right && clientY >= rect.top && clientY <= rect.bottom;
        });
    }

    function initAntarSiDomba() {
        const game = document.getElementById('sheepGame');
        const stage = document.getElementById('sheepStage');
        const sheep = document.getElementById('sheepDrag');
        const menuButton = document.getElementById('sheepMenuButton');
        const menuOverlay = document.getElementById('sheepMenuOverlay');
        const menuPanel = document.getElementById('sheepMenuPanel');
        const continueButton = document.getElementById('sheepContinueButton');
        const aboutButton = document.getElementById('sheepAboutButton');
        const aboutText = document.getElementById('sheepAboutText');
        const aboutCloseButton = document.getElementById('sheepAboutCloseButton');

        const closeSheepMenu = () => {
            menuOverlay.classList.remove('is-open');
            menuPanel.classList.remove('is-hidden');
            aboutText.classList.remove('is-open');
            menuButton.focus();
        };

        const showSheepMenuPanel = () => {
            aboutText.classList.remove('is-open');
            menuPanel.classList.remove('is-hidden');
            aboutButton.focus();
        };

        menuButton.addEventListener('click', () => {
            menuOverlay.classList.add('is-open');
            menuPanel.classList.remove('is-hidden');
            aboutText.classList.remove('is-open');
            continueButton.focus();
        });

        continueButton.addEventListener('click', closeSheepMenu);

        aboutButton.addEventListener('click', () => {
            menuPanel.classList.add('is-hidden');
            aboutText.classList.add('is-open');
            aboutCloseButton.focus();
        });

        aboutCloseButton.addEventListener('click', showSheepMenuPanel);

        menuOverlay.addEventListener('click', e => {
            if (e.target === menuOverlay) closeSheepMenu();
        });

        menuOverlay.addEventListener('keydown', e => {
            if (e.key !== 'Escape') return;

            if (aboutText.classList.contains('is-open')) {
                showSheepMenuPanel();
            } else {
                closeSheepMenu();
            }
        });

        sheep.addEventListener('pointerdown', e => {
            if (!antarTarget || antarLocked || isFinished) return;

            e.preventDefault();
            sheep.setPointerCapture(e.pointerId);

            const stageRect = stage.getBoundingClientRect();
            const sheepRect = sheep.getBoundingClientRect();

            antarDrag = {
                pointerId: e.pointerId,
                offsetX: e.clientX - sheepRect.left,
                offsetY: e.clientY - sheepRect.top,
                stageLeft: stageRect.left,
                stageTop: stageRect.top,
            };

            sheep.classList.add('is-dragging');
        });

        sheep.addEventListener('pointermove', e => {
            if (!antarDrag || antarDrag.pointerId !== e.pointerId) return;

            const stageRect = stage.getBoundingClientRect();
            const sheepRect = sheep.getBoundingClientRect();
            const nextLeft = e.clientX - stageRect.left - antarDrag.offsetX + sheepRect.width / 2;
            const nextTop = e.clientY - stageRect.top - antarDrag.offsetY + sheepRect.height / 2;
            const x = Math.max(sheepRect.width / 2, Math.min(stageRect.width - sheepRect.width / 2, nextLeft));
            const y = Math.max(sheepRect.height / 2, Math.min(stageRect.height - sheepRect.height / 2, nextTop));
            const hoverHome = getHomeUnderPointer(e.clientX, e.clientY);

            sheep.style.left = (x / stageRect.width * 100) + '%';
            sheep.style.top = (y / stageRect.height * 100) + '%';
            sheep.style.transform = 'translate(-50%, -50%)';

            document.querySelectorAll('.sheep-home').forEach(home => {
                home.classList.toggle('is-hover', home === hoverHome);
            });
        });

        sheep.addEventListener('pointerup', e => {
            if (!antarDrag || antarDrag.pointerId !== e.pointerId) return;

            const home = getHomeUnderPointer(e.clientX, e.clientY);
            antarDrag = null;
            sheep.classList.remove('is-dragging');
            document.querySelectorAll('.sheep-home').forEach(item => item.classList.remove('is-hover'));

            if (home) {
                finishAntarDrop(home);
            }
        });

        sheep.addEventListener('pointercancel', () => {
            antarDrag = null;
            sheep.classList.remove('is-dragging');
        });

        const timerObserver = new MutationObserver(syncSheepHud);
        timerObserver.observe(document.getElementById('timer'), { childList: true });
        timerObserver.observe(document.getElementById('score'), { childList: true });
        timerObserver.observe(document.getElementById('phaseText'), { childList: true });

        game.addEventListener('contextmenu', e => e.preventDefault());

        renderAntarRound();
    }
</script>
