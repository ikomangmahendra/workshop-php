<?php

namespace App\Core;

class View
{
    public static function render(string $template, array $data = []): string
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../../resources/views/' . $template . '.php';
        $content = ob_get_clean();

        ob_start();
        require __DIR__ . '/../../resources/views/layout.php';

        return ob_get_clean();
    }
}
