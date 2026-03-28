<?php

namespace App\Controllers;

use App\Core\View;

abstract class BaseController
{
    protected function json(mixed $data, int $status = 200): never
    {
        View::json($data, $status);
    }

    protected function redirect(string $path): never
    {
        View::redirect($path);
    }

    protected function isJson(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
    }

    protected function body(): array
    {
        if ($this->isJson()) {
            return json_decode(file_get_contents('php://input'), true) ?? [];
        }
        return $_POST;
    }
}
