<?php

class Router {
    private $routes = [];

    public function add($path, $view) {
        $this->routes[$path] = $view;
    }

    public function route($uri) {
        $uri = parse_url($uri, PHP_URL_PATH);
        $uri = $uri === '/' ? $uri : rtrim($uri, '/');

        if (array_key_exists($uri, $this->routes)) {
            return $this->routes[$uri];
        }

        return 'views/404.php'; // You can create a 404 page later
    }
}
