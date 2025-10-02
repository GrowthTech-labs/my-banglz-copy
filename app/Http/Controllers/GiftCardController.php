<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GiftCardController extends Controller
{
   public function showGiftCards()
{
    $giftCardPrices = config('services.gift_cards');

    return view('pages.gift-card', compact('giftCardPrices'));
}

}
