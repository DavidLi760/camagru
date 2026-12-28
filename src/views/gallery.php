<?php if (currentUser() === null && $page === 1): ?>
    <div class="intro">
        <p>Prends-toi en photo, ajoute une moustache ou des oreilles de chat, et montre le résultat.</p>
        <a class="button" href="/register">Créer un compte</a>
    </div>
<?php endif ?>

<?php if ($images === []): ?>
    <div class="empty">
        <p>Aucune photo pour l'instant.</p>
        <a class="button" href="/editor">Prendre la première</a>
    </div>
<?php endif ?>

<div class="gallery">
    <?php foreach ($images as $image): ?>
        <article class="card" id="photo-<?= $image['id'] ?>">
            <a class="card-photo" href="/image?id=<?= $image['id'] ?>">
                <img src="/uploads/<?= e($image['filename']) ?>" alt="Photo de <?= e($image['username']) ?>" width="640" height="480">
            </a>
            <div class="card-info">
                <p class="author"><strong><?= e($image['username']) ?></strong><small><?= e(formatDate($image['created_at'])) ?></small></p>
                <?php require __DIR__ . '/like.php' ?>
                <a class="action" href="/image?id=<?= $image['id'] ?>">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v12H10l-5 4v-4H4z"/></svg>
                    <span aria-hidden="true"><?= $image['comment_count'] ?></span>
                    <span class="sr-only">Commentaires (<?= $image['comment_count'] ?>)</span>
                </a>
            </div>
        </article>
    <?php endforeach ?>
</div>

<?php if ($pageCount > 1): ?>
    <nav class="pagination" aria-label="Pages">
        <?php if ($page > 1): ?>
            <a class="button button-light" href="/?page=<?= $page - 1 ?>">Précédente</a>
        <?php endif ?>
        <span>Page <?= $page ?> sur <?= $pageCount ?></span>
        <?php if ($page < $pageCount): ?>
            <a class="button button-light" href="/?page=<?= $page + 1 ?>">Suivante</a>
        <?php endif ?>
    </nav>
<?php endif ?>
