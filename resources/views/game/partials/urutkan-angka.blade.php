<div class="number-game" id="numberGame">
    <div class="number-hud" aria-hidden="true">
        <div class="number-stat number-stat-time"><span id="numberTimer">0</span></div>
        <div class="number-stat number-stat-score"><span id="numberScore">0</span></div>
        <div class="number-stat number-stat-phase"><span id="numberPhase">1</span></div>
    </div>

    <button class="number-menu-btn" id="numberMenuButton" type="button" aria-label="Menu"></button>

    <div class="number-stage" id="numberStage">
        <div class="number-grid" id="numberContainer"></div>
    </div>

    <div class="number-menu-overlay" id="numberMenuOverlay">
        <div class="number-menu-panel" id="numberMenuPanel" role="dialog" aria-label="Menu game">
            <h2 class="number-menu-title">Menu Game</h2>
            <button class="number-menu-action number-menu-continue" id="numberContinueButton" type="button">Lanjutkan</button>
            <button class="number-menu-action number-menu-about" id="numberAboutButton" type="button">Petunjuk</button>
            <button class="number-menu-action number-menu-exit" type="button" onclick="exitCurrentGame()">Keluar</button>
        </div>

        <div class="number-about" id="numberAboutText" role="dialog" aria-labelledby="numberAboutTitle">
            <h2 class="number-about-title" id="numberAboutTitle">Cara Bermain</h2>

            <div class="number-about-visual" aria-hidden="true">
                <span>1</span>
                <b>&rarr;</b>
                <span>2</span>
                <b>&rarr;</b>
                <span>3</span>
            </div>

            <ol class="game-about-steps">
                <li>Cari angka yang paling kecil.</li>
                <li>Tekan angka secara berurutan hingga angka terbesar.</li>
                <li>Selesaikan urutan dengan benar untuk menambah skor dan naik fase.</li>
            </ol>

            <button class="game-about-close" id="numberAboutCloseButton" type="button">Kembali ke Menu</button>
        </div>
    </div>
</div>

<script>
    let numberTarget = null;
    let numberLocked = false;
    let nextNumberToClick = 1;
    let numberRoundHadWrong = false;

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
        numberRoundHadWrong = false;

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
                    addNumberCorrect(10);
                    showStatus('Benar! +10', 'phase-up');

                    tile.style.opacity = '0';
                    tile.style.pointerEvents = 'none';
                    tile.style.transform = 'scale(0.8)';

                    nextNumberToClick++;

                    if (nextNumberToClick > maxNumber) {
                        handleNumberRoundFinished();
                    } else {
                        numberLocked = false;
                    }
                } else {
                    numberLocked = true;
                    addNumberWrong();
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

    function addNumberCorrect(point = 10) {
        correct++;
        score += point;
        flashStat(scoreEl, '#0f6e56');
        updateStats();
        syncNumberHud();
    }

    function addNumberWrong() {
        wrong++;
        if (score > 0) score -= 2;
        numberRoundHadWrong = true;
        flashStat(wrongEl, '#993c1d');
        updateStats();
        syncNumberHud();
    }

    function handleNumberRoundFinished() {
        if (adaptiveMode) {
            if (numberRoundHadWrong) {
                consecutiveWrong++;
                consecutiveCorrect = 0;
            } else {
                consecutiveCorrect++;
                consecutiveWrong = 0;
            }

            if (consecutiveCorrect >= adaptiveUpThreshold && phase < 3) {
                phase++;
                consecutiveCorrect = 0;
                consecutiveWrong = 0;
                phaseText.innerText = phase;
                phaseIndicator.innerText = phase;
                syncNumberHud();
                showStatus('Naik ke Fase ' + phase + '!', 'phase-up');
                setTimeout(renderUrutkanRound, 850);
                return;
            }

            if (consecutiveWrong >= adaptiveDownThreshold && phase > 1) {
                phase--;
                consecutiveCorrect = 0;
                consecutiveWrong = 0;
                phaseText.innerText = phase;
                phaseIndicator.innerText = phase;
                syncNumberHud();
                showStatus('Turun ke Fase ' + phase, 'phase-down');
                setTimeout(renderUrutkanRound, 850);
                return;
            }
        }

        setTimeout(renderUrutkanRound, 700);
    }

    function initUrutkanAngka() {
        const game = document.getElementById('numberGame');
        const menuButton = document.getElementById('numberMenuButton');
        const menuOverlay = document.getElementById('numberMenuOverlay');
        const menuPanel = document.getElementById('numberMenuPanel');
        const continueButton = document.getElementById('numberContinueButton');
        const aboutButton = document.getElementById('numberAboutButton');
        const aboutText = document.getElementById('numberAboutText');
        const aboutCloseButton = document.getElementById('numberAboutCloseButton');

        const closeNumberMenu = () => {
            menuOverlay.classList.remove('is-open');
            menuPanel.classList.remove('is-hidden');
            aboutText.classList.remove('is-open');
            menuButton.focus();
        };

        const showNumberMenuPanel = () => {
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

        continueButton.addEventListener('click', closeNumberMenu);

        aboutButton.addEventListener('click', () => {
            menuPanel.classList.add('is-hidden');
            aboutText.classList.add('is-open');
            aboutCloseButton.focus();
        });

        aboutCloseButton.addEventListener('click', showNumberMenuPanel);

        menuOverlay.addEventListener('click', e => {
            if (e.target === menuOverlay) closeNumberMenu();
        });

        menuOverlay.addEventListener('keydown', e => {
            if (e.key !== 'Escape') return;

            if (aboutText.classList.contains('is-open')) {
                showNumberMenuPanel();
            } else {
                closeNumberMenu();
            }
        });

        const timerObserver = new MutationObserver(syncNumberHud);
        timerObserver.observe(document.getElementById('timer'), { childList: true });
        timerObserver.observe(document.getElementById('score'), { childList: true });
        timerObserver.observe(document.getElementById('phaseText'), { childList: true });

        game.addEventListener('contextmenu', e => e.preventDefault());

        renderUrutkanRound();
    }
</script>
