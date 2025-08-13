<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PointRedeem;
use Illuminate\Support\Facades\Auth;

class RedeemController extends Controller
{
    protected $items = [
        'beras_10kg' => 50,
        'beras_50kg' => 200,
        'minyak_1l' => 100,
        'minyak_500ml' => 50,
        'gas_3kg' => 50,
    ];

    public function index()
    {
        return view('redeem');
    }

    public function store(Request $request)
    {
        $request->validate([
            'item' => 'required|in:beras_10kg,beras_50kg,minyak_1l,minyak_500ml,gas_3kg',
        ]);

        $item = $request->item;
        $points_needed = $this->items[$item];
        $user = Auth::user();

        if ($user->points < $points_needed) {
            return redirect()->route('redeem.index')->with('error', 'Poin Anda tidak cukup untuk menukar item ini.');
        }

        // simpan penukaran
        PointRedeem::create([
            'user_id' => $user->id,
            'item' => $item,
            'quantity' => $this->parseQuantity($item),
            'points_used' => $points_needed,
        ]);

        // kurangi poin user
        $user->points -= $points_needed;
        $user->save();

        return redirect()->route('redeem.index')->with('success', 'Poin Anda telah ditukar.');
    }

    private function parseQuantity($item)
    {
        return match($item) {
            'beras_10kg' => '10 kg',
            'beras_50kg' => '50 kg',
            'minyak_1l' => '1 liter',
            'minyak_500ml' => '500 ml',
            'gas_3kg' => '3 kg',
            default => '',
        };
    }
}
