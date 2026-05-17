<p class="game-title">Tangkap Warna</p>
<p class="color-instruction" id="colorInstruction">Menunggu...</p>

<div class="circles-wrap" id="colorContainer"></div>

<script>
    function initTangkapWarna() {
        const instruction = document.getElementById('colorInstruction');
        const container = document.getElementById('colorContainer');

        const colorList = [
            { name: 'Merah',  class: 'red' },
            { name: 'Biru',   class: 'blue' },
            { name: 'Hijau',  class: 'green' },
            { name: 'Kuning', class: 'yellow' }
        ];

        function renderColorGame() {
            container.innerHTML = '';

            let options = [];

            if (phase === 1) {
                options = shuffle(colorList.slice(0, 2));
            } else if (phase === 2) {
                options = shuffle(colorList.slice(0, 3));
            } else {
                options = shuffle([...colorList]);
            }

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
</script>