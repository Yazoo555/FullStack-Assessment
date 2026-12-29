<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Show the signed-in user's home page.
     */
    public function index(): View
    {
        $firstTemplate = Template::active()->orderBy('title')->first();

        $createUrl = $firstTemplate
            ? route('cards.create', $firstTemplate)
            : route('templates.index');

        return view('dashboard', compact('createUrl'));
    }
}
