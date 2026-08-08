<?php
namespace App\Core;
class Response
{
    /**
     * Set HTTP Status Code
     */
    public function setStatusCode(int $code): void
    {
        http_response_code($code);
    }

    /**
     * Redirect to another page
     */
    public function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Return JSON Response
     */
    public function json(array $data, int $status = 200): void
    {
        $this->setStatusCode($status);

        header('Content-Type: application/json');

        echo json_encode($data, JSON_PRETTY_PRINT);

        exit;
    }

    /**
     * Set Header
     */
    public function header(string $name, string $value): void
    {
        header("{$name}: {$value}");
    }

    /**
     * Return Plain Text
     */
    public function text(string $text, int $status = 200): void
    {
        $this->setStatusCode($status);

        header('Content-Type: text/plain; charset=UTF-8');

        echo $text;

        exit;
    }

    /**
     * Return HTML
     */
    public function html(string $html, int $status = 200): void
    {
        $this->setStatusCode($status);

        header('Content-Type: text/html; charset=UTF-8');

        echo $html;

        exit;
    }

    /**
     * Force File Download
     */
    public function download(string $filePath, ?string $fileName = null): void
    {
        if (!file_exists($filePath)) {

            $this->setStatusCode(404);

            exit('File not found.');

        }

        $fileName ??= basename($filePath);

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.$fileName.'"');
        header('Content-Length: '.filesize($filePath));

        readfile($filePath);

        exit;
    }

    /**
     * Redirect Back
     */
    public function back(): void
    {
        $url = $_SERVER['HTTP_REFERER'] ?? '/';

        $this->redirect($url);
    }

    /**
     * Refresh Current Page
     */
    public function refresh(): void
    {
        $this->redirect($_SERVER['REQUEST_URI']);
    }
}