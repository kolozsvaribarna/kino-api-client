<?php

namespace App\Controllers;

//use App\Views\Auth\LoginView;

class AuthController extends BaseController
{
    /** GET /login */
    public function showLogin(): void
    {
        $this->view('Login', function () {
            LoginView::render();
        });
    }

    /** POST /login */
    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');

        if (!$username) {
            $this->flash('danger', 'Username is required.');
            $this->redirect('/login');
        }

        $result = $this->api->post('/users/login', ['username' => $username]);

        if (($result['code'] ?? 0) === 200) {
            $_SESSION['logged_in_user'] = $username;
            $this->flash('success', "Welcome, $username!");
        } else {
            $this->flash('danger', 'Login failed.');
        }

        $this->redirect('/films');
    }

    /** POST /logout */
    public function logout(): void
    {
        $this->api->post('/users/logout');
        session_destroy();
        session_start();
        $this->flash('success', 'Logged out successfully.');
        $this->redirect('/films');
    }
}
