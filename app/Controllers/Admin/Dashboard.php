<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        $data['title'] = 'Admin Dashboard - NOVA';
        return view('admin/dashboard', $data);
    }
}
