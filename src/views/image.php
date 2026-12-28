<div class="photo">
    <div class="photo-main">
        <img src="/uploads/<?= e($image['filename']) ?>" alt="Photo de <?= e($image['username']) ?>" width="640" height="480">
        <div class="card-info">
            <p class="author"><small><?= e(formatDate($image['created_at'])) ?></small></p>
            <?php require __DIR__ . '/like.php' ?>
        </div>
    </div>

    <section class="photo-comments">
        <h2>Commentaires (<?= $image['comment_count'] ?>)</h2>
        <?php if ($comments === []): ?>
            <p>Personne n'a encore commenté.</p>
        <?php endif ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <strong><?= e($comment['username']) ?></strong> <small><?= e(formatDate($comment['created_at'])) ?></small>
                <p><?= e($comment['content']) ?></p>
            </div>
        <?php endforeach ?>

        <?php if (currentUser() !== null): ?>
            <form class="form" action="/comment" method="post">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= $image['id'] ?>">
                <label for="content">Ton commentaire</label>
                <textarea id="content" name="content" rows="3" required maxlength="500"><?= e($draft) ?></textarea>
                <button class="button">Commenter</button>
            </form>
        <?php else: ?>
            <p><a href="/login">Connecte-toi</a> pour aimer ou commenter.</p>
        <?php endif ?>
    </section>
</div>
<p><a href="/">Retour à la galerie</a></p>
