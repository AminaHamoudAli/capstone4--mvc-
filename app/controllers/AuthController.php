<?php
class AuthController extends Controller
{
    public function showLogin()
    {
        if (!empty($_SESSION['user'])) return $this->redirect('users');
        return $this->view('auth/login');
    }

    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            return $this->view('auth/login', ['error' => 'الرجاء إدخال البريد وكلمة المرور']);
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            return $this->view('auth/login', ['error' => 'البيانات  غير صحيحة']);
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];
        return $this->redirect('users');
    }

    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'], $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        return $this->redirect('login');
    }
}
