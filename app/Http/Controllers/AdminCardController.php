<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AdminCardController extends Controller
{
    /**
     * Show a paginated list of all user-created cards.
     */
    public function index(): View
    {
        $cards = Card::with(['user:id,name,email', 'template:id,title'])
            ->latest()
            ->paginate(15);

        return view('admin.cards.index', compact('cards'));
    }

    /**
     * Show the details of a card for moderation.
     */
    public function show(Card $card): View
    {
        $card->load(['user:id,name,email', 'template:id,title']);

        return view('admin.cards.show', compact('card'));
    }

    /**
     * Remove an inappropriate card.
     */
    public function destroy(Card $card): RedirectResponse
    {
        $photoPath = $card->photo_path;
        $card->delete();

        if ($photoPath && ! Card::where('photo_path', $photoPath)->exists()) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('admin.cards.index')->with('success', 'Card removed successfully.');
    }
}
