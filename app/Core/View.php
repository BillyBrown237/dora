<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'base'): never
    {
        extract($data, EXTR_SKIP);
        ob_start();
        include self::path($view);
        $content = ob_get_clean();
        include self::path("layout/{$layout}");
        exit;
    }

    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function redirect(string $path): never
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    private static function path(string $view): string
    {
        return BASE_PATH . "/app/Views/{$view}.php";
    }
}
