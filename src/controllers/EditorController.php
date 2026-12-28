<?php

declare(strict_types=1);

final class EditorController
{
    public static function index(): void
    {
        $user = requireUser();
        view('editor', ['title' => 'Éditeur', 'images' => Image::findByUser($user['id'])]);
    }

    public static function create(): void
    {
        $user = requireUser();
        $sticker = input('sticker');
        $photo = self::photo();

        if (!isset(Montage::STICKERS[$sticker])) {
            flash('Choisis une image à superposer.');
        } elseif ($photo === null) {
            flash("La photo n'a pas été reçue. Elle doit peser moins de 8 Mo.");
        } else {
            $picture = Montage::create($photo, $sticker);

            if ($picture === null) {
                flash("Ce fichier n'est pas une image JPEG ou PNG utilisable.");
            } else {
                Image::create($user['id'], $picture);
                flash('Photo enregistrée !');
            }
        }

        redirect('/editor');
    }

    public static function delete(): void
    {
        $user = requireUser();
        flash(Image::delete((int) input('id'), $user['id']) ? 'Photo supprimée.' : "Cette photo n'existe pas ou n'est pas à toi.");
        redirect('/editor');
    }

    private static function photo(): ?string
    {
        $file = $_FILES['upload'] ?? null;

        if (is_array($file) && $file['error'] === UPLOAD_ERR_OK) {
            return file_get_contents($file['tmp_name']);
        }

        $prefix = 'data:image/jpeg;base64,';
        $capture = input('capture');
        if (!str_starts_with($capture, $prefix)) {
            return null;
        }

        return base64_decode(substr($capture, strlen($prefix)), true) ?: null;
    }
}
