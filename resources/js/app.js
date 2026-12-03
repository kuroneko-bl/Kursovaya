
document.addEventListener('change', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || input.type !== 'file' || !input.files?.[0]) {
        return;
    }

    const preview = document.querySelector('[data-image-preview]');
    if (preview instanceof HTMLImageElement) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.hidden = false;
    }
});

