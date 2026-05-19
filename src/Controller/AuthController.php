<?php

class AuthController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function login()
    {
        $this->render('auth/login');
    }

    private function render(string $view, array $params = [])
    {
        extract($params);

        ob_start();
        require "../views/$view.php";
        $content = ob_get_clean();

        require "../views/layouts/default.php";
    }

    public function authenticate()
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header('Location: /jeux');
            exit();
        }

        $this->render('auth/login', [
            'error' => 'Identifiants incorrects'
        ]);
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: /jeux');
        exit();
    }
}