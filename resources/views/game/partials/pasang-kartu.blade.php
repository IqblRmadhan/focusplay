<p class="game-title">Pasang Kartu</p>
<p class="game-desc">Cari pasangan kartu yang sama.</p>

<div class="card-grid" id="cardContainer"></div>

<script>
    function initPasangKartu() {
        const container = document.getElementById('cardContainer');

        let icons = [];

        if (phase === 1) {
            icons = shuffle(['☀️', '☀️', '⭐', '⭐']);
        } else if (phase === 2) {
            icons = shuffle(['☀️', '☀️', '⭐', '⭐', '🍎', '🍎']);
        } else {
            icons = shuffle(['☀️', '☀️', '⭐', '⭐', '🍎', '🍎', '🌙', '🌙']);
        }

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

                openedCards.push({
                    index: index,
                    icon: icon,
                    element: card
                });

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
</script>