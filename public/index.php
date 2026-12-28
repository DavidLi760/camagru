<?php

declare(strict_types=1);

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/Montage.php';
require __DIR__ . '/../src/models/User.php';
require __DIR__ . '/../src/models/Image.php';
require __DIR__ . '/../src/models/LoginFailure.php';
require __DIR__ . '/../src/controllers/GalleryController.php';
require __DIR__ . '/../src/controllers/AuthController.php';
require __DIR__ . '/../src/controllers/ProfileController.php';
require __DIR__ . '/../src/controllers/EditorController.php';

header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

$routes = [
    'GET /'          => [GalleryController::class, 'index'],
    'GET /image'     => [GalleryController::class, 'show'],
    'POST /like'     => [GalleryController::class, 'like'],
    'POST /comment'  => [GalleryController::class, 'comment'],
    'GET /register'  => [AuthController::class, 'registerForm'],
    'POST /register' => [AuthController::class, 'register'],
    'GET /confirm'   => [AuthController::class, 'confirm'],
    'GET /login'     => [AuthController::class, 'loginForm'],
    'POST /login'    => [AuthController::class, 'login'],
    'POST /logout'   => [AuthController::class, 'logout'],
    'GET /forgot'    => [AuthController::class, 'forgotForm'],
    'POST /forgot'   => [AuthController::class, 'forgot'],
    'GET /reset'     => [AuthController::class, 'resetForm'],
    'POST /reset'    => [AuthController::class, 'reset'],
    'GET /profile'   => [ProfileController::class, 'index'],
    'POST /profile'  => [ProfileController::class, 'updateInfo'],
    'POST /profile/password'      => [ProfileController::class, 'updatePassword'],
    'POST /profile/notifications' => [ProfileController::class, 'updateNotifications'],
    'GET /editor'    => [EditorController::class, 'index'],
    'POST /editor'   => [EditorController::class, 'create'],
    'POST /editor/delete' => [EditorController::class, 'delete'],
];

$path = explode('?', $_SERVER['REQUEST_URI'])[0];
$method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
$action = $routes["$method $path"] ?? null;

try {
    session_start();

    if ($action === null) {
        http_response_code(404);
        view('error', ['title' => 'Page introuvable', 'message' => "Cette page n'existe pas."]);
    } elseif ($method === 'POST' && !csrfIsValid()) {
        http_response_code(403);
        view('error', ['title' => 'Formulaire expiré', 'message' => 'Recharge la page et réessaie. Si tu envoyais une image, elle est peut-être trop lourde.']);
    } else {
        $action();
    }
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    view('error', ['title' => 'Erreur', 'message' => 'Un problème est survenu, réessaie plus tard.', 'failed' => true]);
}
