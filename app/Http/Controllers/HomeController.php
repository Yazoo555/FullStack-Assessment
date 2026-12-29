<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Show the LoveNote homepage with featured active templates.
     */
    public function index(): View
    {
        $featuredTemplates = Template::active()
            ->orderBy('title')
            ->limit(3)
            ->get();

        $createUrl = $featuredTemplates->isNotEmpty()
            ? route('cards.create', $featuredTemplates->first())
            : route('templates.index');

        return view('home', compact('featuredTemplates', 'createUrl'));
    }
}
