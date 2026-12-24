<?php

namespace App\Http\Controllers;

use App\Models\PriceOffer;

class PriceOfferController extends Controller
{
    public function index()
    {
        $priceOffers = PriceOffer::all();

        request()->attributes->set('translation_complete', $priceOffers->every(fn (PriceOffer $offer): bool => $offer->hasEnglishTranslation('title')));

        return view('prices', compact('priceOffers'));
    }
}
