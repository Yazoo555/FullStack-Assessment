<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Contracts\View\View;

class TemplateController extends Controller
{
    /**
     * Display the publicly available card templates.
     */
    public function index(): View
    {
        $templates = Template::active()
            ->orderBy('title')
            ->paginate(9);

        return view('templates.index', compact('templates'));
    }

    /**
     * Display the details of a single active card template.
     */
    public function show(Template $template): View
    {
        abort_unless($template->is_active, 404);

        return view('templates.show', compact('template'));
    }
}
