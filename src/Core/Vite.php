<?php

namespace App\Core;

class Vite
{
    private static ?array $manifest = null;

    public static function asset(string $entry): string
    {
        if (self::$manifest === null) {
            $path = __DIR__ . '/../../public/build/.vite/manifest.json';
            self::$manifest = json_decode(file_get_contents($path), true);
        }

        $file = self::$manifest[$entry]['file'] ?? null;

        if ($file === null) {
            throw new \RuntimeException("Asset \"{$entry}\" not found. Did you run npm run build?");
        }

        return '/build/' . $file;
    }
}
