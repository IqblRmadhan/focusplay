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
        <div class="sheep-menu-panel" role="dialog" aria-label="Menu game">
            <button class="sheep-menu-action sheep-menu-continue" id="sheepContinueButton" type="button" aria-label="Lanjutkan"></button>
            <button class="sheep-menu-action sheep-menu-about" id="sheepAboutButton" type="button" aria-label="Petunjuk"></button>
            <button class="sheep-menu-action sheep-menu-exit" type="button" aria-label="Keluar" onclick="exitCurrentGame()"></button>
        </div>
    </div>

    <div class="sheep-about" id="sheepAboutText">
        Seret domba ke rumah dengan warna yang sama. Jawaban benar menambah skor dan membantu naik fase.
    </div>
</div>

<script>
    const antarAssetBase = "{{ asset($antarSiDombaPath) }}/";
    const antarColorDefs = [
        { name: 'biru', label: 'Biru', sheep: 'domba_biru.png', home: 'rumah_biru.png' },
        { name: 'kuning', label: 'Kuning', sheep: 'domba_kuning.png', home: 'rumah_kuning.png' },
        { name: 'pink', label: 'Pink', sheep: 'domba_pink.png', home: 'rumah_pink.png' },
        { name: 'putih', label: 'Putih', sheep: 'domba_putih.png', home: 'rumah_putih.png' },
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
        const continueButton = document.getElementById('sheepContinueButton');
        const aboutButton = document.getElementById('sheepAboutButton');
        const aboutText = document.getElementById('sheepAboutText');

        menuButton.addEventListener('click', () => {
            menuOverlay.classList.add('is-open');
            aboutText.classList.remove('is-open');
        });

        continueButton.addEventListener('click', () => {
            menuOverlay.classList.remove('is-open');
            aboutText.classList.remove('is-open');
        });

        aboutButton.addEventListener('click', () => {
            aboutText.classList.toggle('is-open');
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
