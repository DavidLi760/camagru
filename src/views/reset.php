<form class="form" action="/reset" method="post">
    <?= csrfField() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <input type="text" value="<?= e($username) ?>" autocomplete="username" hidden>
    <label for="password">Nouveau mot de passe</label>
    <input id="password" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password">
    <small>8 caractères minimum, avec une minuscule, une majuscule et un chiffre.</small>
    <button class="button">Enregistrer</button>
</form>
