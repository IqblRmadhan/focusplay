<p class="game-title">Urutkan Angka</p>
<p class="game-desc">Klik angka secara berurutan dari kecil ke besar.</p>

<div class="number-grid" id="numberContainer"></div>

<script>
    function initUrutkanAngka() {
        const container = document.getElementById('numberContainer');

        let maxNumber = 5;

        if (phase === 1) {
            maxNumber = 3;
        } else if (phase === 2) {
            maxNumber = 5;
        } else {
            maxNumber = 7;
        }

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

                    setTimeout(() => {
                        tile.style.background = '';
                    }, 400);

                    showStatus('Bukan urutan berikutnya!', 'phase-down');
                }
            };

            container.appendChild(tile);
        });
    }
</script>