<form class="form" action="/forgot" method="post">
    <?= csrfField() ?>
    <label for="email">Email de ton compte</label>
    <input id="email" name="email" type="email" required maxlength="254" autocomplete="email">
    <button class="button">Recevoir un lien</button>
</form>
