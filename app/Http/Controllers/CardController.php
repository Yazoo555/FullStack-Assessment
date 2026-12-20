<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCardRequest;
use App\Models\Card;
use App\Models\Template;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CardController extends Controller
{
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

        return redirect()->route('cards.show', $card);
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
