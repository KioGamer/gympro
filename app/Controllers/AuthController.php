<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;

class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $email    = $this->input('email');
            $password = $this->input('password');

            if (!$email || !$password) {
                Session::flash('error', 'Email y contraseña son requeridos.');
                $this->redirect('/login');
                return;
            }

            $user = Auth::attempt($email, $password);

            if ($user) {
                $this->redirect('/dashboard');
            } else {
                Session::flash('error', 'Credenciales incorrectas o cuenta bloqueada. Intente más tarde.');
                $this->redirect('/login');
            }
            return;
        }

        $error   = Session::getFlash('error');
        $success = Session::getFlash('success');
        $csrf    = Session::generateCsrf();

        $this->view('auth.login', compact('error', 'success', 'csrf'), 'auth');
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'Sesión cerrada exitosamente.');
        $this->redirect('/login');
    }
}
