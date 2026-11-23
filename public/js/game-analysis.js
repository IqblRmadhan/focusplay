const analysisForm = document.querySelector('[data-ai-form]');

if (analysisForm) {
    const submit = analysisForm.querySelector('button[type="submit"]');
    const status = analysisForm.querySelector('[data-ai-progress]');

    analysisForm.addEventListener('submit', event => {
        if (submit.disabled) {
            event.preventDefault();
            return;
        }
        submit.disabled = true;
        status.textContent = 'Permintaan analisis sedang diproses…';
    });

    window.addEventListener('pageshow', () => {
        submit.disabled = false;
        status.textContent = '';
    });
}
