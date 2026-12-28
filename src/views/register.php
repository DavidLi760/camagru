<form class="form" action="/register" method="post">
    <?= csrfField() ?>
    <label for="username">Pseudo</label>
    <input id="username" name="username" value="<?= e($username ?? '') ?>" required minlength="3" maxlength="20" pattern="[A-Za-z0-9_\-]+" title="Lettres sans accent, chiffres, _ ou -" autocomplete="username">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email ?? '') ?>" required maxlength="254" autocomplete="email">
    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password">
    <small>8 caractères minimum, avec une minuscule, une majuscule et un chiffre.</small>
    <button class="button">Créer mon compte</button>
</form>
<p>Déjà un compte ? <a href="/login">Se connecter</a></p>
