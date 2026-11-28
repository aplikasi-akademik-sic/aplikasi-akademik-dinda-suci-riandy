<?php

namespace App\Http\Controllers;

/**
 * Halaman pertama setelah login.
 */
class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
}
