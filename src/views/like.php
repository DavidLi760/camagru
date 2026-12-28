<?php
$heart = '<svg class="icon icon-heart" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5C5 15.5 2.5 12 2.5 8.3A5 5 0 0 1 12 6a5 5 0 0 1 9.5 2.3C21.5 12 19 15.5 12 20.5z"/></svg>';
?>
<?php if (currentUser() !== null): ?>
    <form action="/like" method="post">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= $image['id'] ?>">
        <input type="hidden" name="page" value="<?= $page ?? 0 ?>">
        <button class="action <?= $image['liked'] ? 'is-liked' : '' ?>">
            <?= $heart ?>
            <span aria-hidden="true"><?= $image['like_count'] ?></span>
            <span class="sr-only"><?= $image['liked'] ? 'Je n\'aime plus' : 'J\'aime' ?> (<?= $image['like_count'] ?>)</span>
        </button>
    </form>
<?php else: ?>
    <span class="action">
        <?= $heart ?>
        <span aria-hidden="true"><?= $image['like_count'] ?></span>
        <span class="sr-only">J'aime (<?= $image['like_count'] ?>)</span>
    </span>
<?php endif ?>
