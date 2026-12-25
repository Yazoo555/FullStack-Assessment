<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Contracts\View\View;

class SharedCardController extends Controller
{
    /**
     * Display a card via its unique share token.
     */
    public function show(string $shareToken): View
    {
        $card = Card::with('template:id,title')
            ->where('share_token', $shareToken)
            ->firstOrFail();

        return view('shared.show', compact('card'));
    }
}
