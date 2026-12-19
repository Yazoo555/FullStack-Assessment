<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Show the signed-in user's home page.
     */
    public function index(): View
    {
        return view('dashboard');
    }
}
