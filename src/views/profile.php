<section>
    <h2>Mes informations</h2>
    <form class="form" action="/profile" method="post">
        <?= csrfField() ?>
        <label for="username">Pseudo</label>
        <input id="username" name="username" value="<?= e($username) ?>" required minlength="3" maxlength="20" pattern="[A-Za-z0-9_\-]+" title="Lettres sans accent, chiffres, _ ou -" autocomplete="username">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" required maxlength="254" autocomplete="email">
        <label for="info_password">Mot de passe actuel</label>
        <input id="info_password" name="current_password" type="password" required maxlength="72" autocomplete="current-password">
        <button class="button">Enregistrer</button>
    </form>
</section>

<section>
    <h2>Mot de passe</h2>
    <form class="form" action="/profile/password" method="post">
        <?= csrfField() ?>
        <input type="text" value="<?= e($user['username']) ?>" autocomplete="username" hidden>
        <label for="current_password">Mot de passe actuel</label>
        <input id="current_password" name="current_password" type="password" required maxlength="72" autocomplete="current-password">
        <label for="new_password">Nouveau mot de passe</label>
        <input id="new_password" name="new_password" type="password" required minlength="8" maxlength="72" autocomplete="new-password">
        <small>8 caractères minimum, avec une minuscule, une majuscule et un chiffre.</small>
        <button class="button">Changer le mot de passe</button>
    </form>
</section>

<section>
    <h2>Notifications</h2>
    <form class="form" action="/profile/notifications" method="post">
        <?= csrfField() ?>
        <label class="checkbox">
            <input name="notify_comments" type="checkbox" value="1" <?= $notify ? 'checked' : '' ?>>
            M'envoyer un email quand une de mes photos est commentée
        </label>
        <button class="button">Enregistrer</button>
    </form>
</section>
