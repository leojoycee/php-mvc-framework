<?php
class Router {
    private $routes = [];
    public function get($path, $handler) {
        $this->routes["GET"][$path] = $handler;
    }
    public function dispatch($method, $path) {
        if (isset($this->routes[$method][$path])) {
            call_user_func($this->routes[$method][$path]);
        }
    }
}
