<div class="editor">
    <section class="editor-main">
        <form id="editor-form" action="/editor" method="post" enctype="multipart/form-data" autocomplete="off">
            <?= csrfField() ?>
            <input type="hidden" name="capture" id="capture">

            <div class="booth">
                <div class="stage-frame">
                    <div class="stage">
                        <video id="webcam" autoplay playsinline muted></video>
                        <img id="preview" alt="Aperçu de ton image" hidden>
                        <img id="overlay" alt="" hidden>
                        <p id="status" class="status">Démarrage de la webcam...</p>
                    </div>
                </div>

                <fieldset class="stickers">
                    <legend>Choisis ce que tu ajoutes à la photo</legend>
                    <?php foreach (Montage::STICKERS as $sticker => $label): ?>
                        <label class="sticker">
                            <input class="sr-only" type="radio" name="sticker" value="<?= e($sticker) ?>">
                            <span class="sticker-tile sticker-<?= e($sticker) ?>">
                                <span class="sticker-image"><img src="/stickers/<?= e($sticker) ?>.png" alt=""></span>
                                <?= e($label) ?>
                            </span>
                        </label>
                    <?php endforeach ?>
                </fieldset>
            </div>

            <div class="editor-actions">
                <button id="shoot" class="button button-shoot" disabled>Prendre la photo</button>
                <span class="file">
                    <input id="upload" class="sr-only" name="upload" type="file" accept="image/jpeg,image/png" aria-describedby="upload-help">
                    <label class="button button-light" for="upload">Envoyer une image</label>
                </span>
                <button id="use-webcam" class="link" type="button" hidden>Revenir à la webcam</button>
            </div>
            <p id="upload-help"><small>Pas de webcam ? Envoie un JPEG ou un PNG de 8 Mo maximum.</small></p>
        </form>
    </section>

    <aside class="editor-side">
        <h2>Mes photos</h2>
        <?php if ($images === []): ?>
            <p>Tes photos apparaîtront ici.</p>
        <?php endif ?>
        <div class="thumbs">
            <?php foreach ($images as $image): ?>
                <div class="thumb">
                    <a href="/image?id=<?= $image['id'] ?>"><img src="/uploads/<?= e($image['filename']) ?>" alt="Photo du <?= e(formatDate($image['created_at'])) ?>" width="640" height="480"></a>
                    <form class="delete-form" action="/editor/delete" method="post">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= $image['id'] ?>">
                        <button class="link">Supprimer</button>
                    </form>
                </div>
            <?php endforeach ?>
        </div>
    </aside>
</div>
<script src="/editor.js"></script>
