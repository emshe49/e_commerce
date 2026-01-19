<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

/**
 * Auth Controller
 * Handles user authentication (login, register, logout)
 */
class Auth extends Controller
{
    /**
     * Show login page
     */
    public function login()
    {
        // Load login view
        return view('auth/login');
    }

    /**
     * Show registration page
     */
    public function register()
    {
        // Load register view
        return view('auth/register');
    }

    /**
     * Handle login form submission
     */
    public function attemptLogin()
    {
        // Start session
        $session = session();

        // Load user model
        $userModel = new UserModel();

        // Get email and password from form
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Find user by email
        $user = $userModel->where('email', $email)->first();

        // Check if user exists and password is correct
        if (!$user || !password_verify($password, $user['password'])) {
            // Redirect back if login fails
            return redirect()->back()->with('error', 'Invalid email or password');
        }

        // Store user data in session
        $session->set([
            'user_id'    => $user['id'],      // User ID
            'name'       => $user['name'],    // User name
            'email'      => $user['email'],   // User email
            'role'       => $user['role'],    // User role (admin/user)
            'isLoggedIn' => true,              // Login status
        ]);

        // Role-based redirection
        if ($user['role'] === 'admin') {
            // Redirect admin to admin dashboard
            return redirect()->to('/admin/dashboard');
        } else {
            // Redirect normal user to user home
            return redirect()->to('/user/home');
        }
    }

    /**
     * Handle registration form submission
     */
    public function attemptRegister()
    {
        // Load user model
        $userModel = new UserModel();

        // Prepare user data
        $data = [
            'name'     => $this->request->getPost('name'), // User name
            'email'    => $this->request->getPost('email'), // User email
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ), // Hashed password
            'role'     => 'user', // Default role
        ];

        // Insert user into database
        $userModel->insert($data);

        // Redirect to login page after successful registration
        return redirect()->to('/login')->with(
            'success',
            'Registration successful. Please login.'
        );
    }

    /**
     * Logout user
     */
    public function logout()
    {
        // Destroy session data
        session()->destroy();

        // Redirect to login page
        return redirect()->to('/login');
    }
}

 