<?php
require_once Config::get('base_path') . 'app/models/User.php';

class AuthController extends Controller {
    public function __construct($data) {
        parent::__construct($data);
        $this->data['title'] = 'Auth';
    }

    public function loginAction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();
            $users = $userModel->findByEmail($_POST['email']);
           if ($users && password_verify($_POST['password'], $users[0]['password'])) {
                $_SESSION['user_id'] = $users[0]['id'];        // ← MUST HAVE
                $_SESSION['role']    = $users[0]['role'];      // ← admin/user
                Utility::setFlashMessage('Welcome back!', 'success');
                Utility::redirect('/menu');
            } else {
                Utility::setFlashMessage('Invalid email or password', 'danger');
            }
        }
        $this->render('auth/login');
    }

    public function registerAction() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new User();
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $success = $userModel->create([
                'username' => $_POST['username'],
                'email'    => $_POST['email'],
                'password' => $hash
            ]);
            if ($success) {
                Utility::setFlashMessage('Registered! Please login.', 'success');
                Utility::redirect('/auth/login');
            } else {
                Utility::setFlashMessage('Email/username already exists', 'danger');
            }
        }
        $this->render('auth/register');
    }

    public function logoutAction() {
        session_destroy();
        Utility::redirect('/');
    }
}