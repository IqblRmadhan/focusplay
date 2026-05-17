<p class="game-title">Tap si Merah</p>
<p class="game-desc">Klik hanya lingkaran merah. Jangan klik warna lain!</p>

<div class="circles-wrap" id="tapContainer"></div>

<script>
    function initTapSiMerah() {
        const container = document.getElementById('tapContainer');

        function renderCircles() {
            container.innerHTML = '';

            let colors = [];

            if (phase === 1) {
                colors = shuffle(['red', 'gray', 'gray']);
            } else if (phase === 2) {
                colors = shuffle(['red', 'gray', 'blue', 'green']);
            } else {
                colors = shuffle(['red', 'gray', 'blue', 'green', 'yellow', 'gray']);
            }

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
</script>