<?php
class Router {
    public function dispatch($url) {
        $url = rtrim($url, '/');
        $segments = explode('/', $url);
        $controllerName = !empty($segments[0]) ? ucfirst($segments[0]) . 'Controller' : 'AuthController';
        $action = $segments[1] ?? 'index';
        $params = array_slice($segments, 2);
        if (!class_exists($controllerName)) {
            http_response_code(404);
            echo "Controller non trouvé : $controllerName";
            exit;
        }
        $controller = new $controllerName();
        if (!method_exists($controller, $action)) {
            http_response_code(404);
            echo "Action non trouvée : $action";
            exit;
        }
        call_user_func_array([$controller, $action], $params);
    }
}
?>