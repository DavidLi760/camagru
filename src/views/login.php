<form class="form" action="/login" method="post">
    <?= csrfField() ?>
    <label for="username">Pseudo</label>
    <input id="username" name="username" value="<?= e($username ?? '') ?>" required maxlength="20" autocomplete="username">
    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="password" required maxlength="72" autocomplete="current-password">
    <button class="button">Se connecter</button>
</form>
<p><a href="/forgot">Mot de passe oublié ?</a></p>
<p>Pas encore de compte ? <a href="/register">S'inscrire</a></p>
