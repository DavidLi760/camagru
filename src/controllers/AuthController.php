<?php

declare(strict_types=1);

final class AuthController
{
    private const FAKE_HASH = '$2y$12$9erBGdW.67zM3dChPyzAPOJvvnkYx.mVIu6/BgnGhWLonq/3D2EjS';

    public static function registerForm(): void
    {
        self::guestOnly();
        view('register', ['title' => 'Inscription']);
    }

    public static function register(): void
    {
        self::guestOnly();
        $username = trim(input('username'));
        $email = trim(input('email'));
        $password = input('password');
        $errors = array_merge(self::usernameErrors($username), self::emailErrors($email), self::passwordErrors($password));

        if ($errors === []) {
            $id = User::create($username, $email, $password);

            if ($id !== null) {
                flash(self::sendConfirmation($id, $email)
                    ? 'Compte créé ! Clique sur le lien reçu par email pour le confirmer.'
                    : "Compte créé, mais l'email n'est pas parti. Connecte-toi pour en recevoir un autre.");
                redirect('/login');
            }
            $errors[] = 'Ce pseudo ou cet email est déjà utilisé.';
        }

        view('register', ['title' => 'Inscription', 'errors' => $errors, 'username' => $username, 'email' => $email]);
    }

    public static function confirm(): void
    {
        flash(User::confirm(self::tokenFromUrl())
            ? 'Adresse email confirmée.'
            : "Ce lien n'est pas valide ou a déjà été utilisé.");
        redirect('/login');
    }

    public static function loginForm(): void
    {
        self::guestOnly();
        view('login', ['title' => 'Connexion']);
    }

    public static function login(): void
    {
        self::guestOnly();
        $username = trim(input('username'));

        if (LoginFailure::isBlocked($username)) {
            $error = "Trop d'essais ratés. Réessaie dans 15 minutes.";
            view('login', ['title' => 'Connexion', 'errors' => [$error], 'username' => $username]);
            return;
        }

        $user = User::findByUsername($username);

        $passwordOk = password_verify(input('password'), $user['password_hash'] ?? self::FAKE_HASH);

        if ($user === null || !$passwordOk) {
            LoginFailure::add($username);
            $error = 'Pseudo ou mot de passe incorrect.';
        } elseif (!$user['is_confirmed']) {
            $error = self::sendConfirmation($user['id'], $user['email'])
                ? "Ton compte n'est pas confirmé. Un nouveau lien vient de t'être envoyé."
                : "Ton compte n'est pas confirmé et l'email n'est pas parti. Réessaie plus tard.";
        } else {
            LoginFailure::clear($username);
            session_regenerate_id(true);
            unset($_SESSION['csrf']);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['key'] = sessionKey($user);
            redirect('/');
        }

        view('login', ['title' => 'Connexion', 'errors' => [$error], 'username' => $username]);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        flash('Tu es déconnecté.');
        redirect('/');
    }

    public static function forgotForm(): void
    {
        view('forgot', ['title' => 'Mot de passe oublié']);
    }

    public static function forgot(): void
    {
        $user = User::findByEmail(trim(input('email')));

        if ($user !== null) {
            $link = getenv('APP_URL') . '/reset?token=' . User::newResetToken($user['id']);
            sendMail($user['email'], 'Nouveau mot de passe', "Pour choisir un nouveau mot de passe (lien valable 1 heure) :\n\n$link\n\nSi tu n'as rien demandé, ignore ce message.\n");
        }

        flash('Si cette adresse a un compte, un email vient de lui être envoyé.');
        redirect('/login');
    }

    public static function resetForm(): void
    {
        $token = self::tokenFromUrl();
        $user = self::userFromResetToken($token);
        view('reset', ['title' => 'Nouveau mot de passe', 'token' => $token, 'username' => $user['username']]);
    }

    public static function reset(): void
    {
        $token = input('token');
        $user = self::userFromResetToken($token);
        $errors = self::passwordErrors(input('password'));

        if ($errors !== []) {
            view('reset', ['title' => 'Nouveau mot de passe', 'token' => $token, 'username' => $user['username'], 'errors' => $errors]);
            return;
        }

        User::setPassword($user['id'], input('password'));
        flash('Mot de passe modifié, tu peux te connecter.');
        redirect('/login');
    }

    public static function usernameErrors(string $username): array
    {
        return preg_match('/^[A-Za-z0-9_-]{3,20}$/D', $username)
            ? []
            : ['Le pseudo doit faire 3 à 20 caractères : lettres sans accent, chiffres, _ ou -.'];
    }

    public static function emailErrors(string $email): array
    {
        return strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL)
            ? []
            : ["L'adresse email n'est pas valide."];
    }

    public static function passwordErrors(string $password): array
    {
        $ok = strlen($password) >= 8 && strlen($password) <= 72
            && !str_contains($password, "\0")
            && preg_match('/[a-z]/', $password)
            && preg_match('/[A-Z]/', $password)
            && preg_match('/[0-9]/', $password);

        return $ok ? [] : ['Le mot de passe doit faire 8 à 72 caractères, avec une minuscule, une majuscule et un chiffre.'];
    }

    private static function sendConfirmation(int $id, string $email): bool
    {
        $link = getenv('APP_URL') . '/confirm?token=' . User::newConfirmToken($id);

        return sendMail($email, 'Confirme ton compte Camagru', "Bienvenue ! Pour confirmer ton compte :\n\n$link\n");
    }

    private static function userFromResetToken(string $token): array
    {
        $user = User::findByResetToken($token);

        if ($user === null) {
            flash("Ce lien n'est pas valide ou a expiré.");
            redirect('/forgot');
        }

        return $user;
    }

    private static function tokenFromUrl(): string
    {
        $token = $_GET['token'] ?? '';

        return is_string($token) ? $token : '';
    }

    private static function guestOnly(): void
    {
        if (currentUser() !== null) {
            redirect('/');
        }
    }
}
