<?php
class Router {
    private $routes = [];

    public function get($url, $action) {
        $this->routes['GET'][$url] = $action;
    }

    public function post($url, $action) {
        $this->routes['POST'][$url] = $action;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if(isset($this->routes[$method][$uri])) {
            $action = $this->routes[$method][$uri];

            if(is_callable($action)) {
                call_user_func($action);
            } elseif(is_string($action)) {
                list($controllerName, $methodName) = explode('@', $action);
                require_once "controllers/{$controllerName}.php";
                $controller = new $controllerName();
                $controller->$methodName();
            }
        } else {
            http_response_code(404);
            echo "404 - Pagina niet gevonden";
        }
    }
}
?>
