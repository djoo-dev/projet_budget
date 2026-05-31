<?php
/**
 * Routeur HTTP simple avec support des segments dynamiques {id}.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, string $controller, string $method): void
    {
        $this->routes[] = ['GET', $path, $controller, $method];
    }

    public function post(string $path, string $controller, string $method): void
    {
        $this->routes[] = ['POST', $path, $controller, $method];
    }

    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Enlever le préfixe du sous-dossier
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($base && strpos($requestUri, $base) === 0) {
            $requestUri = substr($requestUri, strlen($base));
        }
        $requestUri = '/' . trim($requestUri, '/');
        if ($requestUri === '/') {
            $requestUri = '/';
        }

        foreach ($this->routes as [$method, $path, $controller, $action]) {
            if ($method !== $requestMethod) continue;

            $pattern = preg_replace('/\{[a-zA-Z_]+\}/', '([^/]+)', $path);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches); // Supprimer le match complet

                // Charger le contrôleur
                $file = ROOT_PATH . '/app/controllers/' . $controller . '.php';
                if (!file_exists($file)) {
                    $this->notFound("Contrôleur introuvable: $controller");
                    return;
                }
                require_once $file;
                $ctrl = new $controller();
                call_user_func_array([$ctrl, $action], $matches);
                return;
            }
        }

        $this->notFound();
    }

    private function notFound(string $msg = '404 — Page introuvable'): void
    {
        http_response_code(404);
        require_once ROOT_PATH . '/app/views/errors/404.php';
    }
}
