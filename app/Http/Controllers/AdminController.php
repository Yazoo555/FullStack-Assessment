<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    /**
     * Show the admin-only landing page.
     */
    public function index(): View
    {
        return view('admin.index');
    }
}
