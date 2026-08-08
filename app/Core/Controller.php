<?php
namespace App\Core;

class Controller
{
    /**
     * Request Instance
     */
    protected Request $request;

    /**
     * Response Instance
     */
    protected Response $response;

    /**
     * Constructor
     */
    public function __construct()
    {
        // Default instances for standalone use; Router will inject the application Request/Response when available
        $this->request = new Request();

        $this->response = new Response();
    }

    /**
     * Inject the application Request instance (used by Router)
     */
    public function setRequest(Request $request): void
    {
        $this->request = $request;
    }

    /**
     * Inject the application Response instance (used by Router)
     */
    public function setResponse(Response $response): void
    {
        $this->response = $response;
    }

    /**
     * Render View
     */
    protected function view(string $view, array $data = []): void
    {
        View::render($view, $data);
    }

    /**
     * Redirect
     */
    protected function redirect(string $url): void
    {
        $this->response->redirect($url);
    }

    /**
     * JSON Response
     */
    protected function json(array $data, int $status = 200): void
    {
        $this->response->json($data, $status);
    }

    /**
     * Success Message
     */
    protected function success(string $message, string $redirect = null): void
    {
        Session::flash('success', $message);

        if ($redirect) {

            $this->redirect($redirect);

        }
    }

    /**
     * Error Message
     */
    protected function error(string $message, string $redirect = null): void
    {
        Session::flash('error', $message);

        if ($redirect) {

            $this->redirect($redirect);

        }
    }

    /**
     * Old Input
     */
    protected function old(string $key, $default = '')
    {
        return Session::old($key, $default);
    }

    /**
     * Logged User
     */
    protected function user()
    {
        return Auth::user();
    }

    /**
     * Check Login
     */
    protected function isLoggedIn(): bool
    {
        return Auth::check();
    }
}