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

<script>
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
        antarTarget = active[Math.floor(Math.random() * active.length)];

        const dragItem = document.getElementById('dragItem');
        const dragLabel = document.getElementById('dragLabel');
        const dragInstr = document.getElementById('dragInstruction');
        const dropZones = document.getElementById('dropZones');

        dragItem.style.background = antarTarget.bg;
        dragItem.style.borderColor = antarTarget.border;
        dragItem.innerText = '';
        dragLabel.innerText = antarTarget.name;
        dragInstr.innerText = 'Seret kotak ' + antarTarget.name + ' ke rumah ' + antarTarget.name + '!';

        dropZones.innerHTML = '';

        active.forEach(col => {
            const zone = document.createElement('div');
            zone.className = 'drop-zone';
            zone.dataset.color = col.name;
            zone.style.borderColor = col.border;
            zone.style.color = col.border;
            zone.innerHTML = '<div class="zone-icon">' + col.icon + '</div><span>' + col.name + '</span>';

            zone.addEventListener('dragover', e => {
                e.preventDefault();

                if (!antarLocked) {
                    zone.classList.add('drag-over');
                }
            });

            zone.addEventListener('dragleave', () => {
                zone.classList.remove('drag-over');
            });

            zone.addEventListener('drop', e => {
                e.preventDefault();
                zone.classList.remove('drag-over');

                if (isFinished || antarLocked) return;

                const dropped = e.dataTransfer.getData('antarTarget');

                if (dropped !== antarTarget.name) return;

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

                    if (!phaseLock) {
                        renderAntarRound();
                    }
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
</script>