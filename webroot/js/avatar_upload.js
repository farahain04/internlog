(function () {
    function clamp(value, min, max) {
        return Math.max(min, Math.min(max, value));
    }

    function toast(message, isError) {
        var el = document.createElement('div');
        el.className = 'avatar-toast' + (isError ? ' error' : '');
        el.textContent = message;
        document.body.appendChild(el);
        requestAnimationFrame(function () { el.classList.add('show'); });
        setTimeout(function () {
            el.classList.remove('show');
            setTimeout(function () { el.remove(); }, 180);
        }, 2400);
    }

    function fileToObjectUrl(file) {
        return URL.createObjectURL(file);
    }

    function loadImage(src) {
        return new Promise(function (resolve, reject) {
            var image = new Image();
            image.onload = function () { resolve(image); };
            image.onerror = reject;
            image.src = src;
        });
    }

    async function canvasToWebpFile(canvas) {
        var quality = 0.9;
        var blob = await new Promise(function (resolve) {
            canvas.toBlob(resolve, 'image/webp', quality);
        });

        while (blob && blob.size > 1024 * 1024 && quality > 0.3) {
            quality = Math.max(0.3, quality - 0.1);
            blob = await new Promise(function (resolve) {
                canvas.toBlob(resolve, 'image/webp', quality);
            });
        }

        return new File([blob], 'avatar.webp', { type: 'image/webp' });
    }

    async function cropToFile(sourceImage, stageImage, cropBox, stageBox) {
        var imageScale = Math.min(stageBox.width / sourceImage.naturalWidth, stageBox.height / sourceImage.naturalHeight);
        var renderedWidth = sourceImage.naturalWidth * imageScale;
        var renderedHeight = sourceImage.naturalHeight * imageScale;
        var renderedLeft = stageBox.left + ((stageBox.width - renderedWidth) / 2);
        var renderedTop = stageBox.top + ((stageBox.height - renderedHeight) / 2);
        var cropX = (cropBox.left - renderedLeft) / imageScale;
        var cropY = (cropBox.top - renderedTop) / imageScale;
        var cropSize = cropBox.width / imageScale;
        var outputSize = 512;
        var canvas = document.createElement('canvas');
        canvas.width = outputSize;
        canvas.height = outputSize;
        var ctx = canvas.getContext('2d');

        ctx.save();
        ctx.beginPath();
        ctx.arc(outputSize / 2, outputSize / 2, outputSize / 2, 0, Math.PI * 2);
        ctx.clip();
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, outputSize, outputSize);
        ctx.drawImage(
            sourceImage,
            cropX,
            cropY,
            cropSize,
            cropSize,
            0,
            0,
            outputSize,
            outputSize
        );
        ctx.restore();

        return canvasToWebpFile(canvas);
    }

    function init(root) {
        var trigger = root.querySelector('[data-profile-trigger]');
        var input = root.querySelector('[data-profile-file]');
        var previewFrame = root.querySelector('[data-profile-preview-frame]');
        var previewImage = root.querySelector('[data-profile-preview-image]');
        var modal = root.querySelector('[data-photo-modal]');
        var modalImage = root.querySelector('[data-photo-modal-image]');
        var stage = root.querySelector('[data-photo-stage-inner]');
        var crop = root.querySelector('[data-photo-crop]');
        var saveButton = root.querySelector('[data-photo-save]');
        var cancelButtons = root.querySelectorAll('[data-photo-cancel]');
        var csrf = root.querySelector('input[name="_csrfToken"]');
        var currentUrl = null;
        var sourceImage = null;
        var cropState = { x: 0, y: 0, size: 240 };
        var dragState = null;

        if (!trigger || !input || !modal || !modalImage || !stage || !crop || !saveButton) {
            return;
        }

        function updateCrop() {
            crop.style.left = cropState.x + 'px';
            crop.style.top = cropState.y + 'px';
            crop.style.width = cropState.size + 'px';
            crop.style.height = cropState.size + 'px';
        }

        function resetCrop() {
            var box = stage.getBoundingClientRect();
            var size = Math.max(60, Math.round(Math.min(box.width, box.height) * 0.72));
            cropState = {
                x: Math.round((box.width - size) / 2),
                y: Math.round((box.height - size) / 2),
                size: size
            };
            updateCrop();
        }

        function openModal() {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            requestAnimationFrame(resetCrop);
        }

        function closeModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            if (currentUrl) {
                URL.revokeObjectURL(currentUrl);
                currentUrl = null;
            }
            input.value = '';
        }

        function setLoading(isLoading) {
            saveButton.disabled = isLoading;
            saveButton.classList.toggle('is-loading', isLoading);
            previewFrame && previewFrame.classList.toggle('avatar-uploading', isLoading);
        }

        trigger.addEventListener('click', function () {
            input.click();
        });

        input.addEventListener('change', async function () {
            var file = input.files && input.files[0];
            if (!file) return;
            if (currentUrl) URL.revokeObjectURL(currentUrl);
            currentUrl = fileToObjectUrl(file);
            modalImage.src = currentUrl;
            sourceImage = await loadImage(currentUrl);
            openModal();
        });

        crop.addEventListener('pointerdown', function (event) {
            event.preventDefault();
            crop.setPointerCapture(event.pointerId);
            var target = event.target;
            dragState = {
                mode: target.dataset.handle ? 'resize' : 'move',
                handle: target.dataset.handle || '',
                startX: event.clientX,
                startY: event.clientY,
                initial: Object.assign({}, cropState)
            };
        });

        crop.addEventListener('pointermove', function (event) {
            if (!dragState) return;
            var box = stage.getBoundingClientRect();
            var dx = event.clientX - dragState.startX;
            var dy = event.clientY - dragState.startY;

            if (dragState.mode === 'move') {
                cropState.x = clamp(dragState.initial.x + dx, 0, box.width - cropState.size);
                cropState.y = clamp(dragState.initial.y + dy, 0, box.height - cropState.size);
            } else {
                var delta = Math.max(dx, dy);
                var size = clamp(dragState.initial.size + delta, 60, Math.min(box.width, box.height));
                cropState.size = size;
                cropState.x = clamp(dragState.initial.x, 0, box.width - size);
                cropState.y = clamp(dragState.initial.y, 0, box.height - size);
            }
            updateCrop();
        });

        crop.addEventListener('pointerup', function () {
            dragState = null;
        });

        cancelButtons.forEach(function (button) {
            button.addEventListener('click', closeModal);
        });

        saveButton.addEventListener('click', async function () {
            try {
                if (!sourceImage) return;
                setLoading(true);
                var cropRect = crop.getBoundingClientRect();
                var stageRect = stage.getBoundingClientRect();
                var avatarFile = await cropToFile(sourceImage, modalImage, cropRect, stageRect);
                var formData = new FormData();
                formData.append('file', avatarFile);

                var uploadUrl = root.getAttribute('data-avatar-upload-url') || '/users/upload-avatar';
                if (uploadUrl.charAt(0) === '/' && window.location.pathname.indexOf('/internlog/') === 0 && uploadUrl.indexOf('/internlog/') !== 0) {
                    uploadUrl = '/internlog' + uploadUrl;
                }
                var response = await fetch(uploadUrl, {
                    method: 'POST',
                    headers: csrf ? { 'X-CSRF-Token': csrf.value } : {},
                    body: formData
                });
                var json = {};
                var responseText = await response.text();
                try {
                    json = responseText ? JSON.parse(responseText) : {};
                } catch (parseError) {
                    throw new Error(response.status === 403 ? 'Session expired. Please refresh and try again.' : 'Upload did not return JSON.');
                }
                if (!response.ok || !json.success) {
                    throw new Error(json.message || 'Upload failed');
                }

                if (!previewImage) {
                    previewFrame.innerHTML = '';
                    previewImage = document.createElement('img');
                    previewImage.setAttribute('data-profile-preview-image', '');
                    previewFrame.appendChild(previewImage);
                }
                previewFrame.classList.add('has-image');
                previewImage.src = json.avatar_url;
                document.querySelectorAll('.avatar.avatar-has-image img, .avatar img').forEach(function (img) {
                    img.src = json.avatar_url;
                });
                toast('Profile picture updated!');
                closeModal();
            } catch (error) {
                toast(error && error.message ? error.message : 'Failed to upload photo', true);
            } finally {
                setLoading(false);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-avatar-upload]').forEach(init);
    });
}());
