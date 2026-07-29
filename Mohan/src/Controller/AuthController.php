<?php

namespace App\Controller;

use App\Core\Auth;
use App\Service\AuthService;
use Exception;
use Throwable;

/**
 * Login, logout, and account creation (replacement for a Spring Security Controller).
 */
class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        Auth::start();
        $this->authService = new AuthService();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/');
        }

        render('auth/login', ['title' => 'Login']);
    }

    public function login(): void
    {
        try {
            Auth::verifyCsrf($_POST[Auth::csrfFieldName()] ?? null);

            $user = $this->authService->attempt($_POST['username'] ?? '', $_POST['password'] ?? '');
            Auth::login($user);

            redirect('/');
        } catch (Exception $e) {
            render('auth/login', ['title' => 'Login', 'error' => $e->getMessage(), 'old' => $_POST]);
        } catch (Throwable $e) {
            log_error($e);
            render('auth/login', ['title' => 'Login', 'error' => 'An unexpected error occurred.', 'old' => $_POST]);
        }
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            redirect('/');
        }

        render('auth/register', ['title' => 'Create Account']);
    }

    public function register(): void
    {
        try {
            Auth::verifyCsrf($_POST[Auth::csrfFieldName()] ?? null);

            $user = $this->authService->register(
                $_POST['username'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? '',
                $_POST['password_confirm'] ?? ''
            );

            Auth::login($user);
            flash_set('success', 'Account created successfully, welcome!');
            redirect('/');
        } catch (Exception $e) {
            render('auth/register', ['title' => 'Create Account', 'error' => $e->getMessage(), 'old' => $_POST]);
        } catch (Throwable $e) {
            log_error($e);
            render('auth/register', ['title' => 'Create Account', 'error' => 'An unexpected error occurred.', 'old' => $_POST]);
        }
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}
