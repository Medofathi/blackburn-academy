<?php

declare(strict_types=1);

namespace App\Core;

class Request
{
    /**
     * Route parameters (populated by Router)
     */
    protected array $routeParams = [];
    /**
     * Get HTTP request method
     */
    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    /**
     * Get current request path
     *
     * Handles both root and XAMPP sub-directory installs:
     *   localhost/about                              → /about
     *   localhost/Blackburn-Business-Academy/about   → /about
     */
    public function path(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        // Remove query string
        if (($pos = strpos($uri, '?')) !== false) {
            $uri = substr($uri, 0, $pos);
        }

        // Decode URL encoding
        $uri = rawurldecode($uri);

        // Derive project base from SCRIPT_NAME.
        // SCRIPT_NAME is e.g. /Blackburn-Business-Academy/index.php
        // dirname → /Blackburn-Business-Academy  (this is the project base)
        $scriptName  = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
        $projectBase = rtrim(dirname($scriptName), '/');

        // Strip the project base from the URI so the router only sees /slug
        if ($projectBase !== '' && $projectBase !== '/' && str_starts_with($uri, $projectBase)) {
            $uri = substr($uri, strlen($projectBase));
        }

        $uri = trim($uri, '/');

        return $uri === '' ? '/' : '/' . $uri;
    }

    /**
     * Check GET request
     */
    public function isGet(): bool
    {
        return $this->method() === 'GET';
    }

    /**
     * Check POST request
     */
    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }

    /**
     * Check PUT request
     */
    public function isPut(): bool
    {
        return $this->method() === 'PUT';
    }

    /**
     * Check DELETE request
     */
    public function isDelete(): bool
    {
        return $this->method() === 'DELETE';
    }

    /**
     * Get GET parameter
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $_GET[$key] ?? $default;
    }

    /**
     * Cached JSON-decoded body (if Content-Type: application/json)
     */
    protected ?array $jsonBody = null;

    /**
     * Decode JSON request body (lazy)
     */
    protected function decodeJsonBody(): array
    {
        if ($this->jsonBody !== null) return $this->jsonBody;
        $this->jsonBody = [];
        $ct = $_SERVER['HTTP_CONTENT_TYPE'] ?? $_SERVER['CONTENT_TYPE'] ?? '';
        if (stripos($ct, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            if ($raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $this->jsonBody = $decoded;
                }
            }
        }
        return $this->jsonBody;
    }

    /**
     * Get POST parameter (supports application/json body fallback)
     */
    public function post(string $key, mixed $default = null): mixed
    {
        if (isset($_POST[$key])) {
            return $_POST[$key];
        }

        $json = $this->decodeJsonBody();
        if (isset($json[$key])) {
            return $json[$key];
        }

        return $default;
    }

    /**
     * Get request parameter
     */
    public function input(string $key, mixed $default = null): mixed
    {
        if (isset($_POST[$key])) return $_POST[$key];
        if (isset($_GET[$key])) return $_GET[$key];
        $json = $this->decodeJsonBody();
        if (isset($json[$key])) return $json[$key];
        return $default;
    }

    /**
     * Get all request data (merges GET, POST and JSON body)
     */
    public function all(): array
    {
        return array_merge($_GET, $_POST, $this->decodeJsonBody());
    }

    /**
     * Uploaded files
     */
    public function files(): array
    {
        return $_FILES;
    }

    /**
     * Client IP
     */
    public function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    /**
     * User Agent
     */
    public function userAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }

    /**
     * Is AJAX request
     */
    public function ajax(): bool
    {
        return (
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        );
    }

    /**
     * Is HTTPS request
     */
    public function secure(): bool
    {
        return (
            (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
            ($_SERVER['SERVER_PORT'] ?? 80) == 443
        );
    }

    /**
     * Full URL
     */
    public function url(): string
    {
        $protocol = $this->secure() ? 'https://' : 'http://';

        return $protocol .
               ($_SERVER['HTTP_HOST'] ?? 'localhost') .
               ($_SERVER['REQUEST_URI'] ?? '/');
    }

    /**
     * HTTP Referer
     */
    public function referer(): ?string
    {
        return $_SERVER['HTTP_REFERER'] ?? null;
    }

    /**
     * Set route parameters (called by Router)
     */
    public function setRouteParams(array $params): void
    {
        $this->routeParams = $params;
    }

    /**
     * Get route parameter
     */
    public function routeParam(string $key, mixed $default = null): mixed
    {
        return $this->routeParams[$key] ?? $default;
    }

    /**
     * Get all route parameters
     */
    public function routeParams(): array
    {
        return $this->routeParams;
    }
}