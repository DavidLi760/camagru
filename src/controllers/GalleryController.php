<?php

declare(strict_types=1);

final class GalleryController
{
    public static function index(): void
    {
        $pageCount = max(1, (int) ceil(Image::count() / Image::PER_PAGE));
        $page = min(max(1, queryInt('page')), $pageCount);

        view('gallery', [
            'title' => 'Galerie',
            'images' => Image::findPage($page, currentUser()['id'] ?? null),
            'page' => $page,
            'pageCount' => $pageCount,
        ]);
    }

    public static function show(): void
    {
        self::showImage(self::findOr404(queryInt('id')));
    }

    public static function like(): void
    {
        $user = requireUser();
        $image = self::findOr404((int) input('id'));
        Image::toggleLike($image['id'], $user['id']);

        $page = (int) input('page');
        redirect($page > 0 ? "/?page=$page#photo-{$image['id']}" : "/image?id={$image['id']}");
    }

    public static function comment(): void
    {
        $user = requireUser();
        $image = self::findOr404((int) input('id'));
        $content = trim(str_replace("\r\n", "\n", input('content')));

        if ($content === '' || mb_strlen($content) > 500) {
            self::showImage($image, ['Le commentaire doit faire entre 1 et 500 caractères.'], $content);
            return;
        }

        Image::addComment($image['id'], $user['id'], $content);

        $author = User::findById($image['user_id']);
        if ($author['notify_comments']) {
            $link = getenv('APP_URL') . "/image?id={$image['id']}";
            sendMail(
                $author['email'],
                'Nouveau commentaire sur ta photo',
                "{$user['username']} a commenté ta photo :\n\n$content\n\nVoir la photo : $link\n\nTu peux désactiver ces emails dans ton profil.\n"
            );
        }

        flash('Commentaire ajouté.');
        redirect("/image?id={$image['id']}");
    }

    private static function showImage(array $image, array $errors = [], string $content = ''): void
    {
        view('image', [
            'title' => 'Photo de ' . $image['username'],
            'image' => $image,
            'comments' => Image::comments($image['id']),
            'errors' => $errors,
            'draft' => $content,
        ]);
    }

    private static function findOr404(int $id): array
    {
        $image = Image::find($id, currentUser()['id'] ?? null);

        if ($image === null) {
            http_response_code(404);
            view('error', ['title' => 'Photo introuvable', 'message' => "Cette photo n'existe pas ou a été supprimée."]);
            exit;
        }

        return $image;
    }
}
