<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTemplateRequest;
use App\Http\Requests\UpdateTemplateRequest;
use App\Models\Template;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AdminTemplateController extends Controller
{
    /**
     * Show all templates, including inactive ones.
     */
    public function index(): View
    {
        $templates = Template::withCount('cards')
            ->orderBy('title')
            ->paginate(15);

        return view('admin.templates.index', compact('templates'));
    }

    /**
     * Show the template creation form.
     */
    public function create(): View
    {
        return view('admin.templates.create');
    }

    /**
     * Store a newly created template.
     */
    public function store(StoreTemplateRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['title', 'description', 'is_active']);
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('template-images', 'public');
        }

        Template::create($data);

        return redirect()->route('admin.templates.index')->with('success', 'Template created successfully.');
    }

    /**
     * Show the template edit form.
     */
    public function edit(Template $template): View
    {
        return view('admin.templates.edit', compact('template'));
    }

    /**
     * Update a template's details, image, or active state.
     */
    public function update(UpdateTemplateRequest $request, Template $template): RedirectResponse
    {
        $data = $request->safe()->only(['title', 'description', 'is_active']);
        $previousImage = $template->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('template-images', 'public');
        }

        $template->update($data);

        if ($request->hasFile('image') && $previousImage && ! Template::where('image_path', $previousImage)->exists()) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.templates.index')->with('success', 'Template updated successfully.');
    }

    /**
     * Toggle whether a template is available to users.
     */
    public function toggle(Template $template): RedirectResponse
    {
        $template->update(['is_active' => ! $template->is_active]);

        return redirect()->route('admin.templates.index')
            ->with('success', $template->is_active ? 'Template activated.' : 'Template deactivated.');
    }

    /**
     * Delete a template only when no cards reference it.
     */
    public function destroy(Template $template): RedirectResponse
    {
        if ($template->cards()->exists()) {
            return redirect()->route('admin.templates.index')
                ->with('error', 'This template is used by existing cards. Deactivate it instead of deleting it.');
        }

        $imagePath = $template->image_path;

        try {
            $template->delete();
        } catch (QueryException) {
            return redirect()->route('admin.templates.index')
                ->with('error', 'This template is used by existing cards. Deactivate it instead of deleting it.');
        }

        if ($imagePath && ! Template::where('image_path', $imagePath)->exists()) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.templates.index')->with('success', 'Template deleted successfully.');
    }
}
