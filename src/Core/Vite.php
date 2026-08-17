<?php

namespace App\Core;

class Vite
{
    private static ?array $manifest = null;

    // TODO: static asset(string $entry): string
    //       lazily load public/build/.vite/manifest.json into self::$manifest,
    //       look up $entry, return '/build/' . file, or throw RuntimeException
}
