const DEFAULT_MAX_DIMENSION = 1600;
const DEFAULT_TARGET_BYTES = 1536000;
const DEFAULT_QUALITY = 0.82;

function bytesLabel(bytes) {
    if (bytes < 1024 * 1024) {
        return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }

    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
}

function normalizeJpegName(name) {
    const base = name.replace(/\.[^.]+$/, '').trim() || 'upload';

    return `${base}.jpg`;
}

function getStatusElement(input) {
    const statusId = input.dataset.compressStatus;
    if (statusId) {
        return document.getElementById(statusId);
    }

    return input.parentElement?.querySelector('[data-upload-status]') ?? null;
}

function setStatus(input, message) {
    const status = getStatusElement(input);
    if (!status) {
        return;
    }

    status.textContent = message;
}

function setFormBusy(form, delta) {
    if (!form) {
        return;
    }

    const current = Number(form.dataset.activeCompressions || '0');
    const next = Math.max(0, current + delta);
    form.dataset.activeCompressions = String(next);

    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
        button.disabled = next > 0;
    });
}

function loadImageSource(file) {
    if ('createImageBitmap' in window) {
        return createImageBitmap(file, { imageOrientation: 'from-image' })
            .catch(() => createImageBitmap(file))
            .then((bitmap) => ({
                source: bitmap,
                width: bitmap.width,
                height: bitmap.height,
                cleanup: () => bitmap.close(),
            }));
    }

    return new Promise((resolve, reject) => {
        const url = URL.createObjectURL(file);
        const image = new Image();

        image.onload = () => resolve({
            source: image,
            width: image.naturalWidth,
            height: image.naturalHeight,
            cleanup: () => URL.revokeObjectURL(url),
        });
        image.onerror = () => {
            URL.revokeObjectURL(url);
            reject(new Error('Image load failed'));
        };
        image.src = url;
    });
}

function canvasToBlob(canvas, type, quality) {
    return new Promise((resolve) => {
        canvas.toBlob((blob) => resolve(blob), type, quality);
    });
}

async function compressImageFile(file, options) {
    const maxDimension = options.maxDimension;
    const targetBytes = options.targetBytes;
    const quality = options.quality;

    if (!file.type.startsWith('image/')) {
        return { file, changed: false, skipped: true };
    }

    const { source, width, height, cleanup } = await loadImageSource(file);

    try {
        const scale = Math.min(1, maxDimension / Math.max(width, height));
        const targetWidth = Math.max(1, Math.round(width * scale));
        const targetHeight = Math.max(1, Math.round(height * scale));
        const shouldResize = targetWidth !== width || targetHeight !== height;

        if (!shouldResize && file.size <= targetBytes) {
            return { file, changed: false, skipped: true };
        }

        const canvas = document.createElement('canvas');
        canvas.width = targetWidth;
        canvas.height = targetHeight;

        const context = canvas.getContext('2d');
        if (!context) {
            return { file, changed: false, skipped: true };
        }

        context.fillStyle = '#ffffff';
        context.fillRect(0, 0, targetWidth, targetHeight);
        context.drawImage(source, 0, 0, targetWidth, targetHeight);

        const blob = await canvasToBlob(canvas, 'image/jpeg', quality);
        if (!blob) {
            return { file, changed: false, skipped: true };
        }

        const shouldUseCompressed = blob.size < file.size || shouldResize || file.type !== 'image/jpeg';
        if (!shouldUseCompressed) {
            return { file, changed: false, skipped: true };
        }

        const compressed = new File([blob], normalizeJpegName(file.name), {
            type: 'image/jpeg',
            lastModified: Date.now(),
        });

        return { file: compressed, changed: true, skipped: false };
    } finally {
        cleanup();
    }
}

async function handleFileInputChange(event) {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || input.type !== 'file') {
        return;
    }

    const file = input.files?.[0];
    if (!file) {
        setStatus(input, '');
        return;
    }

    if (!file.type.startsWith('image/')) {
        setStatus(input, 'Berkas siap diunggah.');
        return;
    }

    const options = {
        maxDimension: Number(input.dataset.maxDimension || DEFAULT_MAX_DIMENSION),
        targetBytes: Number(input.dataset.targetBytes || DEFAULT_TARGET_BYTES),
        quality: Number(input.dataset.quality || DEFAULT_QUALITY),
    };

    const form = input.closest('form');
    setFormBusy(form, 1);
    setStatus(input, 'Menyiapkan foto...');

    try {
        const originalSize = file.size;
        const result = await compressImageFile(file, options);

        if (result.changed && typeof DataTransfer !== 'undefined') {
            const transfer = new DataTransfer();
            transfer.items.add(result.file);
            input.files = transfer.files;
            setStatus(input, `Foto siap: ${bytesLabel(originalSize)} menjadi ${bytesLabel(result.file.size)}.`);
            return;
        }

        setStatus(input, file.size > options.targetBytes
            ? 'Foto asli dipakai.'
            : 'Foto siap diunggah.');
    } catch (error) {
        setStatus(input, 'Foto asli dipakai.');
    } finally {
        setFormBusy(form, -1);
    }
}

export function initImageUploadCompression() {
    document.querySelectorAll('input[type="file"][data-compress-image]').forEach((input) => {
        if (input.dataset.compressionBound === 'true') {
            return;
        }

        input.dataset.compressionBound = 'true';
        input.addEventListener('change', handleFileInputChange);
    });
}
