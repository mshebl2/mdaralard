<?php
namespace Madar;

class Router {
    private array $routes = [];
    private array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function get(string $path, array|callable $handler, array $middlewares = []): void {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, array|callable $handler, array $middlewares = []): void {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, array|callable $handler, array $middlewares = []): void {
        $this->routes[] = [
            'method'      => $method,
            'path'        => '/' . trim($path, '/'),
            'handler'     => $handler,
            'middlewares' => $middlewares
        ];
    }

    public function dispatch(): void {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($requestMethod === 'HEAD') {
            $requestMethod = 'GET';
        }
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        // Normalize base path if project runs in subfolder
        $scriptName = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        if ($scriptName !== '/' && $scriptName !== '\\' && str_starts_with($requestUri, $scriptName)) {
            $requestUri = substr($requestUri, strlen($scriptName));
        }

        $requestUri = '/' . trim($requestUri, '/');
        if ($requestUri === '') $requestUri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $requestUri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // CSRF Protection for all state-changing POST requests unless skipped
                if ($requestMethod === 'POST' && !in_array('skip_csrf', $route['middlewares'], true)) {
                    if (!Security::verifyCsrf()) {
                        View::setFlash('error', 'انتهت صلاحية جلسة الأمان (رمز CSRF غير صالح)، يرجى إعادة إرسال النموذج.');
                        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? View::url()));
                        exit;
                    }
                }

                // Execute middlewares
                foreach ($route['middlewares'] as $mw) {
                    if ($mw === 'staff') {
                        Auth::requireStaff();
                    } elseif ($mw === 'admin') {
                        Auth::requireAdmin();
                    } elseif ($mw === 'client') {
                        Auth::requireClient();
                    }
                }

                // Execute Handler
                $handler = $route['handler'];
                if (is_callable($handler)) {
                    call_user_func_array($handler, $params);
                    return;
                }

                if (is_array($handler) && count($handler) === 2) {
                    [$class, $method] = $handler;
                    $controller = new $class($this->config);
                    call_user_func_array([$controller, $method], $params);
                    return;
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        View::render('errors.404', [
            'pageTitle' => 'الصفحة غير موجودة | 404',
            'metaDescription' => 'عذراً، الصفحة التي تبحث عنها غير موجودة في موقع مؤسسة مدار الأرض للتخليص الجمركي.'
        ], 'main');
    }
}
