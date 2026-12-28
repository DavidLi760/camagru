(function () {
    'use strict';

    const WIDTH = 640;
    const HEIGHT = 480;
    const MAX_SIZE = 8 * 1024 * 1024;

    const form = document.getElementById('editor-form');
    const webcam = document.getElementById('webcam');
    const preview = document.getElementById('preview');
    const overlay = document.getElementById('overlay');
    const statusText = document.getElementById('status');
    const upload = document.getElementById('upload');
    const useWebcam = document.getElementById('use-webcam');
    const shoot = document.getElementById('shoot');

    var webcamReady = false;
    var webcamMessage = statusText.textContent;

    function update() {
        const sticker = form.querySelector('input[name="sticker"]:checked');
        const hasFile = upload.files.length > 0;

        overlay.hidden = !sticker;
        if (sticker) {
            overlay.src = '/stickers/' + sticker.value + '.png';
        }

        preview.hidden = !hasFile;
        useWebcam.hidden = !hasFile;
        statusText.textContent = hasFile ? 'Ton image remplace la webcam.' : webcamMessage;
        shoot.textContent = hasFile ? 'Créer le montage' : 'Prendre la photo';

        shoot.disabled = !sticker || !(hasFile || webcamReady);
    }

    function setWebcam(ready, message) {
        webcamReady = ready;
        webcamMessage = message;
        update();
    }

    function startWebcam() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            setWebcam(false, 'Webcam indisponible ici : envoie une image.');
            return;
        }

        navigator.mediaDevices.getUserMedia({ video: { width: WIDTH, height: HEIGHT }, audio: false })
            .then(function (stream) {
                webcam.addEventListener('loadeddata', function () {
                    setWebcam(true, 'Webcam prête.');
                });
                webcam.srcObject = stream;
            })
            .catch(function () {
                setWebcam(false, 'Webcam refusée ou absente : envoie une image.');
            });
    }

    function capture() {
        const canvas = document.createElement('canvas');
        canvas.width = WIDTH;
        canvas.height = HEIGHT;

        const scale = Math.min(webcam.videoWidth / WIDTH, webcam.videoHeight / HEIGHT);
        const cropWidth = WIDTH * scale;
        const cropHeight = HEIGHT * scale;
        canvas.getContext('2d').drawImage(
            webcam,
            (webcam.videoWidth - cropWidth) / 2, (webcam.videoHeight - cropHeight) / 2, cropWidth, cropHeight,
            0, 0, WIDTH, HEIGHT
        );

        return canvas.toDataURL('image/jpeg', 0.92);
    }

    upload.addEventListener('change', function () {
        const file = upload.files[0];

        if (file && file.size > MAX_SIZE) {
            upload.value = '';
            window.alert('Cette image dépasse 8 Mo.');
        } else if (file) {
            preview.src = URL.createObjectURL(file);
        }
        update();
    });

    useWebcam.addEventListener('click', function () {
        upload.value = '';
        update();
    });

    form.addEventListener('change', update);

    form.addEventListener('submit', function () {
        document.getElementById('capture').value = upload.files.length > 0 ? '' : capture();
        shoot.disabled = true;
    });

    Array.prototype.forEach.call(document.querySelectorAll('.delete-form'), function (deleteForm) {
        deleteForm.addEventListener('submit', function (event) {
            if (!window.confirm('Supprimer cette photo ?')) {
                event.preventDefault();
            }
        });
    });

    update();
    startWebcam();
}());
