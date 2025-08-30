<?php
class Router
{
    protected array $routes = [];
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function get(string $path, callable|array $handler)
    {   $this->add('GET', $path, $handler); }

    public function post(string $path, callable|array $handler)
    {   $this->add('POST', $path, $handler); }

    public function add(string $method, string $path, callable|array $handler)
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . rtrim($pattern, '/') . '/?$#';
        $this->routes[] = compact('method','pattern','handler');
    }

    public function dispatch(string $uri, string $method)
    {
        $base = parse_url($this->config['app']['base_url'], PHP_URL_PATH) ?? '';
        if ($base && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
            if ($uri === false) $uri = '/';
        }
        if ($uri === '') $uri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                return $this->invokeHandler($route['handler'], $params);
            }
        }
        http_response_code(404);
        echo '404 Not Found';
    }

    protected function invokeHandler($handler, array $params)
    {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }
        if (is_array($handler)) {
            [$controller, $method] = $handler;
            $instance = new $controller();
            return call_user_func_array([$instance, $method], $params);
        }
        throw new Exception('Invalid route handler');
    }
}
