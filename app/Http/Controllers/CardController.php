<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCardRequest;
use App\Http\Requests\UpdateCardRequest;
use App\Models\Card;
use App\Models\Template;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CardController extends Controller
{
    /**
     * Show only the signed-in user's cards.
     */
    public function index(Request $request): View
    {
        $cards = $request->user()->cards()
            ->with('template')
            ->latest()
            ->paginate(9);

        return view('cards.index', compact('cards'));
    }

    /**
     * Show the form for creating a card from an active template.
     */
    public function create(Template $template): View
    {
        abort_unless($template->is_active, 404);

        return view('cards.create', compact('template'));
    }

    /**
     * Store a card owned by the authenticated user.
     */
    public function store(StoreCardRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $template = Template::active()->findOrFail($validated['template_id']);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('card-photos', 'public');
        }

        $card = $request->user()->cards()->create([
            'template_id' => $template->id,
            'recipient_name' => $validated['recipient_name'],
            'message' => $validated['message'],
            'photo_path' => $photoPath,
            'share_token' => $this->generateShareToken(),
        ]);

        return redirect()->route('cards.show', $card)->with('success', 'Card created successfully.');
    }

    /**
     * Show a card preview to its owner.
     */
    public function show(Card $card): View
    {
        Gate::authorize('view', $card);

        return view('cards.show', compact('card'));
    }

    /**
     * Show the edit form for a card owned by the signed-in user.
     */
    public function edit(Card $card): View
    {
        Gate::authorize('update', $card);

        return view('cards.edit', compact('card'));
    }

    /**
     * Update a card owned by the signed-in user.
     */
    public function update(UpdateCardRequest $request, Card $card): RedirectResponse
    {
        Gate::authorize('update', $card);

        $data = $request->safe()->only(['recipient_name', 'message']);
        $previousPhoto = $card->photo_path;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('card-photos', 'public');
        }

        $card->update($data);

        if ($request->hasFile('photo') && $previousPhoto && ! Card::where('photo_path', $previousPhoto)->exists()) {
            Storage::disk('public')->delete($previousPhoto);
        }

        return redirect()->route('cards.show', $card)->with('success', 'Card updated successfully.');
    }

    /**
     * Delete a card owned by the signed-in user.
     */
    public function destroy(Card $card): RedirectResponse
    {
        Gate::authorize('delete', $card);

        $photoPath = $card->photo_path;
        $card->delete();

        if ($photoPath && ! Card::where('photo_path', $photoPath)->exists()) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('cards.index')->with('success', 'Card deleted successfully.');
    }

    /**
     * Create a random token that is not used by another card.
     */
    private function generateShareToken(): string
    {
        do {
            $token = Str::random(64);
        } while (Card::where('share_token', $token)->exists());

        return $token;
    }
}
