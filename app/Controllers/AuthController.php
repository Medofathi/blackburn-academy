<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Middleware\GuestMiddleware;
use App\Models\User;

class AuthController extends Controller
{
    /* ── Login ──────────────────────────────────────────────── */

    public function showLogin(): void
    {
        GuestMiddleware::handle();

        $this->view('auth/login', [
            'title' => 'Login',
            'page'  => 'login',
        ]);
    }

    public function login(): void
    {
        $identifier = trim($this->request->post('email', ''));
        $password   = $this->request->post('password', '');
        $remember   = (bool) $this->request->post('remember', false);

        /* Validate */
        $v = new Validator(['identifier' => $identifier, 'password' => $password]);
        $v->required('identifier')->required('password');

        if ($v->fails()) {
            Session::flash('error', 'Please enter your email/username and password.');
            $this->redirect(BASE_URL . '/login');
            return;
        }

        /* Attempt login — supports email OR username */
        if ($this->attemptLogin($identifier, $password, $remember)) {
            $name = Auth::name();
            Session::flash('success', "Welcome back, {$name}!");
            $this->redirect(BASE_URL . $this->dashboardUrl());
            return;
        }

        Session::flash('error', 'Invalid email/username or password. Please try again.');
        Session::oldInput(['email' => $identifier]);
        $this->redirect(BASE_URL . '/login');
    }

    /* ── Register ───────────────────────────────────────────── */

    public function showRegister(): void
    {
        GuestMiddleware::handle();

        $this->view('auth/register', [
            'title' => 'Create Account',
            'page'  => 'register',
        ]);
    }

    public function register(): void
    {
        $data = $this->request->all();

        $v = new Validator($data);
        $v->required('first_name')
          ->required('last_name')
          ->required('email')
          ->email('email')
          ->required('password')
          ->min('password', 8)
          ->same('password', 'confirm_password');

        if ($v->fails()) {
            Session::flash('error', array_values($v->errors())[0][0]);
            Session::oldInput($data);
            $this->redirect(BASE_URL . '/register');
            return;
        }

        $userModel = new User();

        if ($userModel->findByEmail($data['email'])) {
            Session::flash('error', 'An account with this email already exists.');
            Session::oldInput($data);
            $this->redirect(BASE_URL . '/register');
            return;
        }

        $created = $userModel->createUser([
            'first_name' => htmlspecialchars(trim($data['first_name'])),
            'last_name'  => htmlspecialchars(trim($data['last_name'])),
            'username'   => strtolower(trim($data['first_name'])) . rand(100, 999),
            'email'      => strtolower(trim($data['email'])),
            'password'   => $data['password'],
            'role_id'    => 3,
            'status'     => 'active',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$created) {
            Session::flash('error', 'Registration failed. Please try again.');
            $this->redirect(BASE_URL . '/register');
            return;
        }

        $user = $userModel->findByEmail($data['email']);
        Auth::login($user);

        Session::flash('success', 'Welcome to Blackburn Business Academy!');
        $this->redirect(BASE_URL . '/student/dashboard');
    }

    /* ── Logout ─────────────────────────────────────────────── */

    public function logout(): void
    {
        $userModel = new User();
        
        /* Clear remember token from DB if user is logged in */
        if (Auth::check()) {
            $userModel->clearRememberToken((int) Auth::id());
        }

        /* Clear remember cookie */
        Auth::clearRememberCookie();

        Auth::logout();
        Session::destroy();
        Session::flash('success', 'You have been signed out.');
        $this->redirect(BASE_URL . '/login');
    }

    /* ── Helpers ────────────────────────────────────────────── */

    /**
     * Try to authenticate by email or username.
     * Handles: failed login attempts, account locking, remember me.
     */
    private function attemptLogin(string $identifier, string $password, bool $remember = false): bool
    {
        $userModel = new User();

        try {
            $user = $userModel->findByEmailOrUsername($identifier);
        } catch (\Throwable) {
            /* Fallback for installs where username column may not exist yet */
            $user = $userModel->findByEmail($identifier);
        }

        if (!$user) {
            return false;
        }

        /* Check if user is soft-deleted */
        if ($user['deleted_at'] !== null) {
            Session::flash('error', 'This account is no longer available.');
            return false;
        }

        /* Check if account is locked due to failed login attempts */
        if ($userModel->isAccountLocked((int)$user['id'])) {
            Session::flash('error', 'Your account is temporarily locked due to too many failed login attempts. Please try again in 15 minutes.');
            return false;
        }

        /* Support both status schemas — 'active' is the valid state */
        if (!in_array($user['status'], ['active'], true)) {
            Session::flash('error', 'This account is not active. Please contact support.');
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            /* Increment failed login attempts */
            $userModel->incrementFailedLogin((int)$user['id']);
            
            $failedAttempts = (int)$user['failed_login_attempts'] + 1;
            if ($failedAttempts >= 5) {
                $userModel->lockAccount((int)$user['id']);
                Session::flash('error', 'Too many failed login attempts. Your account is temporarily locked for 15 minutes.');
            }
            
            return false;
        }

        /* Password verified — reset failed attempts and login */
        $userModel->resetFailedLogin((int)$user['id']);
        Auth::login($user);

        /* Handle "Remember Me" if checkbox was checked */
        if ($remember) {
            $token = Auth::generateRememberToken();
            $hashedToken = Auth::hashRememberToken($token);
            
            $userModel->updateRememberToken((int)$user['id'], $hashedToken);
            Auth::setRememberCookie($hashedToken, 30);
        }

        /* Update last login timestamp (non-critical, ignore failures) */
        try {
            $userModel->touchLastLogin((int) $user['id']);
        } catch (\Throwable) {}

        return true;
    }

    /**
     * Map role ID to dashboard path.
     */
    private function dashboardUrl(): string
    {
        return match (Auth::role()) {
            1 => '/admin/dashboard',
            2 => '/instructor/dashboard',
            default => '/student/dashboard',
        };
    }
}
