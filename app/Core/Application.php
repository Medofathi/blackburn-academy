<?php

namespace App\Core;

class Application
{
    protected Router $router;

    protected Request $request;

    protected Response $response;

    public function __construct()
    {
        $this->request = new Request();

        $this->response = new Response();

        $this->router = new Router(
            $this->request,
            $this->response
        );
    }

    /**
     * Return Router
     */
    public function router(): Router
    {
        return $this->router;
    }

    /**
     * Run Application
     */
    public function run(): void
    {
        /* Check for remember me token and auto-login if valid */
        \App\Middleware\RememberMeMiddleware::handle();

        echo $this->router->resolve();
    }
}