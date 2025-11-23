<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    public function loginForm() {
        $this->view('auth/login', ['title' => 'Login']);
    }

    public function registerForm() {
        $this->view('auth/register', ['title' => 'Register']);
    }

    public function register() {
        $userModel = new User();
        
        // Basic validation
        if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password'])) {
            // Handle error
            $this->view('auth/register', ['error' => 'All fields are required', 'title' => 'Register']);
            return;
        }

        $data = [
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'full_name' => $_POST['full_name'] ?? ''
        ];

        if ($userModel->register($data)) {
            $this->redirect('/login');
        } else {
            $this->view('auth/register', ['error' => 'Registration failed', 'title' => 'Register']);
        }
    }

    public function login() {
        $userModel = new User();
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $userModel->login($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $this->redirect('/feed');
        } else {
            $this->view('auth/login', ['error' => 'Invalid credentials', 'title' => 'Login']);
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/');
    }
}
