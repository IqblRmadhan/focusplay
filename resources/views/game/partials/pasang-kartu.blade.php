<div class="memory-game" id="memoryGame">
    <div class="memory-hud" aria-hidden="true">
        <div class="memory-stat memory-stat-time"><span id="memoryTimer">0</span></div>
        <div class="memory-stat memory-stat-score"><span id="memoryScore">0</span></div>
        <div class="memory-stat memory-stat-phase"><span id="memoryPhase">1</span></div>
    </div>

    <button class="memory-menu-btn" id="memoryMenuButton" type="button" aria-label="Menu"></button>

    <div class="memory-memorize-guide" id="memoryMemorizeGuide" role="status" aria-live="polite">
        Ingat posisi setiap kartu!
    </div>

    <div class="memory-stage" id="memoryStage">
        <div class="card-grid" id="cardContainer"></div>
    </div>

    <div class="memory-menu-overlay" id="memoryMenuOverlay">
        <div class="memory-menu-panel" id="memoryMenuPanel" role="dialog" aria-label="Menu game">
            <h2 class="memory-menu-title">Menu Game</h2>
            <button class="memory-menu-action memory-menu-continue" id="memoryContinueButton" type="button">Lanjutkan</button>
            <button class="memory-menu-action memory-menu-about" id="memoryAboutButton" type="button">Petunjuk</button>
            <button class="memory-menu-action memory-menu-exit" type="button" onclick="exitCurrentGame()">Keluar</button>
        </div>

        <div class="memory-about" id="memoryAboutText" role="dialog" aria-labelledby="memoryAboutTitle">
            <h2 class="memory-about-title" id="memoryAboutTitle">Cara Bermain</h2>

            <div class="memory-about-visual" aria-hidden="true">
                <img src="{{ asset('images/games/pasang-kartu/owl.webp') }}" alt="">
                <span>=</span>
                <img src="{{ asset('images/games/pasang-kartu/owl.webp') }}" alt="">
            </div>

            <ol class="game-about-steps">
                <li>Ingat posisi gambar saat semua kartu terbuka.</li>
                <li>Setelah kartu tertutup, buka dua kartu.</li>
                <li>Temukan pasangan gambar yang sama untuk menambah skor.</li>
            </ol>

            <button class="game-about-close" id="memoryAboutCloseButton" type="button">Kembali ke Menu</button>
        </div>
    </div>
</div>

<script>
    const memoryCards = [
        { name: 'Owl', image: "{{ asset('images/games/pasang-kartu/owl.webp') }}" },
        { name: 'Rabbit', image: "{{ asset('images/games/pasang-kartu/rabbit.webp') }}" },
        { name: 'Flamingo', image: "{{ asset('images/games/pasang-kartu/flamingo.webp') }}" },
        { name: 'Fox', image: "{{ asset('images/games/pasang-kartu/fox.webp') }}" },
        { name: 'Panda', image: "{{ asset('images/games/pasang-kartu/panda.webp') }}" },
        { name: 'Deer', image: "{{ asset('images/games/pasang-kartu/deer.webp') }}" },
        { name: 'Giraffe', image: "{{ asset('images/games/pasang-kartu/giraffe.webp') }}" },
        { name: 'Dog', image: "{{ asset('images/games/pasang-kartu/dog.webp') }}" },
        { name: 'Lion', image: "{{ asset('images/games/pasang-kartu/lion.webp') }}" },
        { name: 'Bear', image: "{{ asset('images/games/pasang-kartu/bear.webp') }}" },
        { name: 'Monkey', image: "{{ asset('images/games/pasang-kartu/monkey.webp') }}" },
        { name: 'Tiger', image: "{{ asset('images/games/pasang-kartu/tiger.webp') }}" },
    ];

    let memoryLocked = false;
    let openedCards = [];
    let matchedCards = [];
    let memoryPeekTimeout = null;
    let memoryRoundHadWrong = false;

    function syncMemoryHud() {
        const memoryTimer = document.getElementById('memoryTimer');
        const memoryScore = document.getElementById('memoryScore');
        const memoryPhase = document.getElementById('memoryPhase');

        if (memoryTimer) memoryTimer.textContent = timeLeft;
        if (memoryScore) memoryScore.textContent = score;
        if (memoryPhase) memoryPhase.textContent = phase;
    }

    function renderPasangRound() {
        if (isFinished) return;

        const container = document.getElementById('cardContainer');
        const gameArea = document.getElementById('gameArea');
        const memorizeGuide = document.getElementById('memoryMemorizeGuide');
        clearTimeout(memoryPeekTimeout);
        container.innerHTML = '';
        openedCards = [];
        matchedCards = [];
        memoryLocked = true;
        memoryRoundHadWrong = false;
        memorizeGuide.classList.add('is-visible');
        gameArea.classList.add('memory-layout-wide');
        gameArea.dataset.memoryPhase = phase;

        let pairCount = 2;
        if (phase === 1) {
            pairCount = 2;
        } else if (phase === 2) {
            pairCount = 3;
        } else {
            pairCount = 4;
        }

        const selectedCards = shuffle(memoryCards).slice(0, pairCount);
        const roundCards = shuffle([...selectedCards, ...selectedCards]);

        container.className = 'card-grid memory-count-' + roundCards.length;

        roundCards.forEach((item, index) => {
            const card = document.createElement('button');
            card.className = 'card is-open';
            card.type = 'button';
            card.dataset.name = item.name;
            card.dataset.index = index;
            card.setAttribute('aria-label', 'Buka kartu ' + (index + 1));

            const image = document.createElement('img');
            image.src = item.image;
            image.alt = item.name;
            image.loading = 'eager';
            card.appendChild(image);

            card.addEventListener('click', () => {
                if (isFinished || memoryLocked) return;
                if (matchedCards.includes(index)) return;
                if (openedCards.find(opened => opened.index === index)) return;

                card.classList.add('is-open');
                openedCards.push({ index, name: item.name, element: card });

                if (openedCards.length !== 2) return;

                    memoryLocked = true;
                    setTimeout(() => {
                        if (openedCards[0].name === openedCards[1].name) {
                        addMemoryCorrect(20);
                        showStatus('Pasangan ditemukan! +20', 'phase-up');

                        openedCards[0].element.classList.add('matched');
                        openedCards[1].element.classList.add('matched');
                        matchedCards.push(openedCards[0].index, openedCards[1].index);
                    } else {
                        addMemoryWrong();
                        showStatus('Tidak cocok! -2', 'phase-down');

                        openedCards[0].element.classList.remove('is-open');
                        openedCards[1].element.classList.remove('is-open');
                    }

                    openedCards = [];
                    memoryLocked = false;
                    syncMemoryHud();

                    if (matchedCards.length === roundCards.length && !phaseLock) {
                        handleMemoryRoundFinished();
                    }
                }, 650);
            });

            container.appendChild(card);
        });

        memoryPeekTimeout = setTimeout(() => {
            if (isFinished) return;

            container.querySelectorAll('.card').forEach(card => {
                if (!card.classList.contains('matched')) {
                    card.classList.remove('is-open');
                }
            });

            memoryLocked = false;
            memorizeGuide.classList.remove('is-visible');
        }, 3000);

        syncMemoryHud();
    }

    function addMemoryCorrect(point = 20) {
        correct++;
        score += point;
        flashStat(scoreEl, '#0f6e56');
        updateStats();
        syncMemoryHud();
    }

    function addMemoryWrong() {
        wrong++;
        if (score > 0) score -= 2;
        memoryRoundHadWrong = true;
        flashStat(wrongEl, '#993c1d');
        updateStats();
        syncMemoryHud();
    }

    function handleMemoryRoundFinished() {
        if (adaptiveMode) {
            if (memoryRoundHadWrong) {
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
                syncMemoryHud();
                showStatus('Naik ke Fase ' + phase + '!', 'phase-up');
                setTimeout(renderPasangRound, 850);
                return;
            }

            if (consecutiveWrong >= adaptiveDownThreshold && phase > 1) {
                phase--;
                consecutiveCorrect = 0;
                consecutiveWrong = 0;
                phaseText.innerText = phase;
                phaseIndicator.innerText = phase;
                syncMemoryHud();
                showStatus('Turun ke Fase ' + phase, 'phase-down');
                setTimeout(renderPasangRound, 850);
                return;
            }
        }

        setTimeout(renderPasangRound, 850);
    }

    function initPasangKartu() {
        const game = document.getElementById('memoryGame');
        const menuButton = document.getElementById('memoryMenuButton');
        const menuOverlay = document.getElementById('memoryMenuOverlay');
        const menuPanel = document.getElementById('memoryMenuPanel');
        const continueButton = document.getElementById('memoryContinueButton');
        const aboutButton = document.getElementById('memoryAboutButton');
        const aboutText = document.getElementById('memoryAboutText');
        const aboutCloseButton = document.getElementById('memoryAboutCloseButton');

        document.body.appendChild(menuOverlay);

        const closeMemoryMenu = () => {
            menuOverlay.classList.remove('is-open');
            menuPanel.classList.remove('is-hidden');
            aboutText.classList.remove('is-open');
            menuButton.focus();
        };

        const showMemoryMenuPanel = () => {
            aboutText.classList.remove('is-open');
            menuPanel.classList.remove('is-hidden');
            aboutButton.focus();
        };

        if (!game.dataset.ready) {
            menuButton.addEventListener('click', () => {
                menuOverlay.classList.add('is-open');
                menuPanel.classList.remove('is-hidden');
                aboutText.classList.remove('is-open');
                continueButton.focus();
            });

            continueButton.addEventListener('click', closeMemoryMenu);

            aboutButton.addEventListener('click', () => {
                menuPanel.classList.add('is-hidden');
                aboutText.classList.add('is-open');
                aboutCloseButton.focus();
            });

            aboutCloseButton.addEventListener('click', showMemoryMenuPanel);

            menuOverlay.addEventListener('click', e => {
                if (e.target === menuOverlay) closeMemoryMenu();
            });

            menuOverlay.addEventListener('keydown', e => {
                if (e.key !== 'Escape') return;

                if (aboutText.classList.contains('is-open')) {
                    showMemoryMenuPanel();
                } else {
                    closeMemoryMenu();
                }
            });

            const timerObserver = new MutationObserver(syncMemoryHud);
            timerObserver.observe(document.getElementById('timer'), { childList: true });
            timerObserver.observe(document.getElementById('score'), { childList: true });
            timerObserver.observe(document.getElementById('phaseText'), { childList: true });

            game.addEventListener('contextmenu', e => e.preventDefault());
            game.dataset.ready = 'true';
        }

        renderPasangRound();
    }
</script>
