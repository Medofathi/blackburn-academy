<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    /**
     * Render View
     *
     * @param string $view    Relative path under app/Views/ (without .php)
     * @param array  $data    Variables extracted into the view
     * @param string $layout  Layout file name under app/Views/layouts/ (default: public-layout)
     *                        The $data array may also contain a 'layout' key to override.
     */
    public static function render(
        string $view,
        array $data = [],
        string $layout = 'public-layout'
    ): void
    {
        // Allow the controller to pass layout via the $data array
        if (!empty($data['layout'])) {
            $layout = $data['layout'];
            unset($data['layout']); // don't leak it as a view variable
        }

        extract($data);

        $viewFile = BASE_PATH . '/app/Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            self::error(404, "View [{$view}] not found.");
        }

        /*
        |----------------------------------------------------------------------
        | Capture page body output
        |----------------------------------------------------------------------
        */
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        /*
        |----------------------------------------------------------------------
        | Load layout — wraps $content in the full HTML shell
        |----------------------------------------------------------------------
        */
        $layoutFile = BASE_PATH . '/app/Views/layouts/' . $layout . '.php';

        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            // Fallback: render without layout
            echo $content;
        }
    }

    /**
     * Render Partial
     * Silently skips missing partials instead of throwing a fatal error.
     */
    public static function partial(
        string $view,
        array $data = []
    ): void
    {
        $file = BASE_PATH . '/app/Views/' . $view . '.php';

        if (!file_exists($file)) {
            // Silently skip missing partials — prevents fatal errors
            // during development when sections are not yet built.
            return;
        }

        extract($data);

        require $file;
    }

    /**
     * Component
     */
    public static function component(
        string $component,
        array $data = []
    ): void
    {
        extract($data);

        $file = BASE_PATH .
            '/app/Views/components/' .
            $component .
            '.php';

        if (file_exists($file)) {

            require $file;

        }
    }

    /**
     * Escape
     */
    public static function escape($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }

    /**
     * Error Page
     */
    public static function error(
        int $code = 404,
        string $message = 'Page Not Found'
    ): void
    {
        http_response_code($code);

        echo "<h1>{$code}</h1>";

        echo "<p>{$message}</p>";

        exit;
    }
}