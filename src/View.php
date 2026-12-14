<?php
declare(strict_types=1);

class View
{
    public static function render(string $page, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');

        $pageFile = BASE_PATH . '/views/pages/' . $page . '.php';
        if (!is_file($pageFile)) {
            http_response_code(500);
            echo 'Sayfa şablonu bulunamadı.';
            return;
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $pageFile;
        $content = ob_get_clean();

        $layoutFile = BASE_PATH . '/views/layouts/main.php';
        require $layoutFile;
    }

    public static function partial(string $name, array $data = []): void
    {
        $file = BASE_PATH . '/views/partials/' . $name . '.php';
        if (!is_file($file)) {
            return;
        }
        extract($data, EXTR_SKIP);
        require $file;
    }
}
