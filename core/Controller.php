<?php
class Controller
{
    protected function view(string $view, array $data = [])
    {
        extract($data);
        $config = require BASE_PATH . '/config/config.php';
        $baseUrl = $config['app']['base_url'];
        $viewFile = BASE_PATH . '/app/views/' . $view . '.php';
        if (!file_exists($viewFile)) throw new Exception("View $view not found");
        include BASE_PATH . '/app/views/layouts/main.php';
    }

    protected function redirect(string $path)
    {
        $base = (require BASE_PATH . '/config/config.php')['app']['base_url'];
        header('Location: ' . rtrim($base, '/') . '/' . ltrim($path, '/'));
        exit;
    }

    protected function requireLogin()
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('login');
        }
    }
}
