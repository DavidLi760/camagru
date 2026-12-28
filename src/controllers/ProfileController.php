<?php

declare(strict_types=1);

final class ProfileController
{
    public static function index(): void
    {
        self::show(requireUser());
    }

    public static function updateInfo(): void
    {
        $user = requireUser();
        $username = trim(input('username'));
        $email = trim(input('email'));
        $emailChanged = $email !== $user['email'];

        $errors = array_merge(
            AuthController::usernameErrors($username),
            AuthController::emailErrors($email),
            self::currentPasswordErrors($user)
        );

        $owner = $errors === [] && $emailChanged ? User::findByEmail($email) : null;
        if ($owner !== null && $owner['id'] !== $user['id']) {
            $errors[] = 'Cet email est déjà utilisé.';
        }
        if ($errors === [] && !User::setUsername($user['id'], $username)) {
            $errors[] = 'Ce pseudo est déjà utilisé.';
        }
        if ($errors !== []) {
            self::show($user, $errors, $username, $email);
            return;
        }

        $message = 'Informations enregistrées.';
        if ($emailChanged) {
            $link = getenv('APP_URL') . '/confirm?token=' . User::newConfirmToken($user['id'], $email);
            $message = sendMail($email, 'Confirme ta nouvelle adresse', "Pour utiliser cette adresse sur Camagru :\n\n$link\n")
                ? 'Clique sur le lien envoyé à ta nouvelle adresse pour terminer le changement.'
                : "L'email de confirmation n'est pas parti, ton adresse n'a pas changé. Réessaie plus tard.";
        }

        flash($message);
        redirect('/profile');
    }

    public static function updatePassword(): void
    {
        $user = requireUser();
        $errors = array_merge(
            self::currentPasswordErrors($user),
            AuthController::passwordErrors(input('new_password'))
        );

        if ($errors !== []) {
            self::show($user, $errors);
            return;
        }

        User::setPassword($user['id'], input('new_password'));

        session_regenerate_id(true);
        $_SESSION['key'] = sessionKey(User::findById($user['id']));

        flash('Mot de passe modifié.');
        redirect('/profile');
    }

    public static function updateNotifications(): void
    {
        $user = requireUser();
        User::setNotifyComments($user['id'], input('notify_comments') === '1');
        flash('Préférence enregistrée.');
        redirect('/profile');
    }

    private static function show(array $user, array $errors = [], ?string $username = null, ?string $email = null): void
    {
        view('profile', [
            'title' => 'Mon profil',
            'errors' => $errors,
            'user' => $user,
            'username' => $username ?? $user['username'],
            'email' => $email ?? $user['email'],
            'notify' => (bool) $user['notify_comments'],
        ]);
    }

    private static function currentPasswordErrors(array $user): array
    {
        return password_verify(input('current_password'), $user['password_hash'])
            ? []
            : ['Le mot de passe actuel est incorrect.'];
    }
}
