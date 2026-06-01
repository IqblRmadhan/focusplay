<div class="number-game" id="numberGame">
    <div class="number-hud" aria-hidden="true">
        <div class="number-stat number-stat-time"><span id="numberTimer">0</span></div>
        <div class="number-stat number-stat-score"><span id="numberScore">0</span></div>
        <div class="number-stat number-stat-phase"><span id="numberPhase">1</span></div>
    </div>

    <button class="number-menu-btn" id="numberMenuButton" type="button" aria-label="Menu"></button>

    <div class="number-stage" id="numberStage">
        <div class="number-guide" id="numberGuide">
            <h3>Urutkan Angka</h3>
            <p>Klik angka dari kecil ke besar</p>
        </div>

        <div class="number-grid" id="numberContainer"></div>

        <button class="number-finish-btn" id="numberFinishBtn" type="button" aria-label="Selesai">Selesai</button>
    </div>

    <div class="number-menu-overlay" id="numberMenuOverlay">
        <div class="number-menu-panel" role="dialog" aria-label="Menu game">
            <button class="number-menu-action number-menu-continue" id="numberContinueButton" type="button" aria-label="Lanjutkan"></button>
            <button class="number-menu-action number-menu-about" id="numberAboutButton" type="button" aria-label="Tentang"></button>
            <button class="number-menu-action number-menu-exit" type="button" aria-label="Keluar" onclick="exitCurrentGame()"></button>
        </div>
    </div>

    <div class="number-about" id="numberAboutText">
        Klik angka secara berurutan dari angka terkecil hingga terbesar. Setiap jawaban benar menambah skor dan membantu naik fase.
    </div>
</div>

<script>
    let numberTarget = null;
    let numberLocked = false;
    let nextNumberToClick = 1;

    function syncNumberHud() {
        const numberTimer = document.getElementById('numberTimer');
        const numberScore = document.getElementById('numberScore');
        const numberPhase = document.getElementById('numberPhase');

        if (numberTimer) numberTimer.textContent = timeLeft;
        if (numberScore) numberScore.textContent = score;
        if (numberPhase) numberPhase.textContent = phase;
    }

    function renderUrutkanRound() {
        if (isFinished) return;

        numberLocked = false;
        nextNumberToClick = 1;

        const container = document.getElementById('numberContainer');
        container.innerHTML = '';

        let maxNumber = 5;
        if (phase === 1) {
            maxNumber = 3;
        } else if (phase === 2) {
            maxNumber = 5;
        } else {
            maxNumber = 7;
        }

        const numbers = shuffle(Array.from({ length: maxNumber }, (_, i) => i + 1));

        numbers.forEach(number => {
            const tile = document.createElement('button');
            tile.className = 'number-tile';
            tile.type = 'button';
            tile.textContent = number;
            tile.dataset.number = number;

            tile.addEventListener('click', () => {
                if (isFinished || numberLocked) return;

                if (number === nextNumberToClick) {
                    numberLocked = true;
                    addCorrect(10);
                    showStatus('Benar! +10', 'phase-up');

                    tile.style.opacity = '0';
                    tile.style.pointerEvents = 'none';
                    tile.style.transform = 'scale(0.8)';

                    nextNumberToClick++;

                    if (nextNumberToClick > maxNumber) {
                        setTimeout(() => {
                            if (!phaseLock) {
                                renderUrutkanRound();
                            }
                        }, 700);
                    } else {
                        numberLocked = false;
                    }
                } else {
                    numberLocked = true;
                    addWrong();
                    showStatus('Bukan urutan berikutnya!', 'phase-down');

                    tile.style.background = '#fcebeb';
                    tile.style.borderColor = '#e24b4a';

                    setTimeout(() => {
                        if (!isFinished) {
                            tile.style.background = '';
                            tile.style.borderColor = '';
                            numberLocked = false;
                        }
                    }, 500);
                }
            });

            container.appendChild(tile);
        });

        syncNumberHud();
    }

    function initUrutkanAngka() {
        const game = document.getElementById('numberGame');
        const menuButton = document.getElementById('numberMenuButton');
        const menuOverlay = document.getElementById('numberMenuOverlay');
        const continueButton = document.getElementById('numberContinueButton');
        const aboutButton = document.getElementById('numberAboutButton');
        const aboutText = document.getElementById('numberAboutText');
        const finishBtn = document.getElementById('numberFinishBtn');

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

        finishBtn.addEventListener('click', finishGame);

        const timerObserver = new MutationObserver(syncNumberHud);
        timerObserver.observe(document.getElementById('timer'), { childList: true });
        timerObserver.observe(document.getElementById('score'), { childList: true });
        timerObserver.observe(document.getElementById('phaseText'), { childList: true });

        game.addEventListener('contextmenu', e => e.preventDefault());

        renderUrutkanRound();
    }
</script>