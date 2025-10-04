<?php

namespace App\Http\Controllers;

use App\Models\GiftCardCodes;
use Illuminate\Http\Request;

class GiftCardController extends Controller
{
   public function showGiftCards()
{
    $giftCardPrices = config('services.gift_cards');

    return view('pages.gift-card', compact('giftCardPrices'));
}
 public function check(Request $request)
    {
        $code = $request->query('code');

        $giftCard = GiftCardCodes::where('code', $code)
            ->where('status', 'active')
            ->first();

        if (!$giftCard) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid or expired gift card code'
            ]);
        }

        return response()->json([
            'valid'  => true,
            'amount' => $giftCard->amount,
            'code'   => $giftCard->code,
        ]);
    }
}
