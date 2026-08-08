<?php

namespace App\Core;

class Router
{
    protected Request $request;

    protected Response $response;

    protected array $routes = [];

    public function __construct(Request $request, Response $response)
    {
        $this->request = $request;

        $this->response = $response;
    }

    /**
     * Register GET Route
     */
    public function get(string $path, $callback): void
    {
        $this->routes['GET'][$path] = $callback;
    }

    /**
     * Register POST Route
     */
    public function post(string $path, $callback): void
    {
        $this->routes['POST'][$path] = $callback;
    }

    /**
     * Resolve Current Route
     */
    public function resolve()
    {
        $method = $this->request->method();

        $path = $this->request->path();

        // First try exact match
        $callback = $this->routes[$method][$path] ?? null;

        // If no exact match, try parameterized routes
        if ($callback === null) {
            foreach ($this->routes[$method] ?? [] as $routePath => $routeCallback) {
                if ($this->matchRoute($routePath, $path)) {
                    $callback = $routeCallback;
                    break;
                }
            }
        }

        if ($callback === null) {
            $this->response->setStatusCode(404);
            return "404 - Page Not Found";
        }

        if (is_callable($callback)) {
            return call_user_func($callback);
        }

        if (is_array($callback)) {
            $controller = new $callback[0];

            // Inject the application Request/Response into the controller so it uses the same instances
            if (method_exists($controller, 'setRequest')) {
                $controller->setRequest($this->request);
            }
            if (method_exists($controller, 'setResponse')) {
                $controller->setResponse($this->response);
            }

            $action = $callback[1];

            return call_user_func([$controller, $action]);
        }

        return "Invalid Route";
    }

    /**
     * Match parameterized routes
     */
    protected function matchRoute(string $pattern, string $path): bool
    {
        // Convert pattern like /instructor/lesson/:lesson_id/resource/file
        // to regex like /instructor/lesson/(\d+)/resource/file
        $regex = preg_replace('/:(\w+)/', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        if (preg_match($regex, $path, $matches)) {
            // Extract parameter names from pattern
            preg_match_all('/:(\w+)/', $pattern, $paramNames);
            
            // Store parameters in request for controller access
            if (!empty($paramNames[1])) {
                $params = [];
                foreach ($paramNames[1] as $index => $paramName) {
                    // matches[0] is full string, matches start at 1
                    $params[$paramName] = $matches[$index + 1];
                }
                $this->request->setRouteParams($params);
            }
            
            return true;
        }

        return false;
    }

    /**
     * Return All Routes
     */
    public function routes(): array
    {
        return $this->routes;
    }
}