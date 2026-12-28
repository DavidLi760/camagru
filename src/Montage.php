<?php

declare(strict_types=1);

final class Montage
{
    public const WIDTH = 640;
    public const HEIGHT = 480;

    private const MAX_PIXELS = 40_000_000;

    public const STICKERS = [
        'cadre' => 'Cadre',
        'lunettes' => 'Lunettes',
        'chapeau' => 'Chapeau',
        'moustache' => 'Moustache',
        'chat' => 'Chat',
        'coeurs' => 'Cœurs',
    ];

    public static function create(string $photo, string $sticker): ?GdImage
    {
        $info = @getimagesizefromstring($photo);

        if ($info === false
            || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)
            || $info[0] * $info[1] > self::MAX_PIXELS) {
            return null;
        }

        $source = @imagecreatefromstring($photo);
        if ($source === false) {
            return null;
        }

        $angle = $info[2] === IMAGETYPE_JPEG ? self::rotation($photo) : 0;
        $result = $angle === 90 || $angle === 270
            ? self::resize($source, self::HEIGHT, self::WIDTH)
            : self::resize($source, self::WIDTH, self::HEIGHT);
        if ($angle !== 0) {
            $result = imagerotate($result, $angle, 0);
        }

        $overlay = imagecreatefrompng(__DIR__ . "/../public/stickers/$sticker.png");
        imagealphablending($result, true);
        imagecopy($result, $overlay, 0, 0, 0, 0, self::WIDTH, self::HEIGHT);

        return $result;
    }

    private static function resize(GdImage $source, int $width, int $height): GdImage
    {
        $scale = min(imagesx($source) / $width, imagesy($source) / $height);
        $cropWidth = max(1, (int) round($width * $scale));
        $cropHeight = max(1, (int) round($height * $scale));

        $result = imagecreatetruecolor($width, $height);
        imagefill($result, 0, 0, imagecolorallocate($result, 255, 255, 255));
        imagecopyresampled(
            $result,
            $source,
            0,
            0,
            intdiv(imagesx($source) - $cropWidth, 2),
            intdiv(imagesy($source) - $cropHeight, 2),
            $width,
            $height,
            $cropWidth,
            $cropHeight
        );

        return $result;
    }

    private static function rotation(string $photo): int
    {
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $photo);
        rewind($stream);
        $exif = @exif_read_data($stream);
        fclose($stream);

        return match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => 270,
            8 => 90,
            default => 0,
        };
    }
}
