<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrashDeposit;
use Illuminate\Support\Facades\Auth;

class TrashController extends Controller
{
    public function index()
    {
        $deposits = Auth::user()->trashDeposits()->latest()->get();
        return view('setor', compact('deposits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'trash_type' => 'required|in:plastik,kertas,besi',
            'weight' => 'required|numeric|min:0.1',
        ]);

        $weight = $request->weight;
        $points = 0;
        if ($weight < 10) {
            $points = 5;
        } elseif ($weight >= 10 && $weight < 50) {
            $points = 40;
        } elseif ($weight >= 50 && $weight < 100) {
            $points = 100;
        } elseif ($weight >= 100) {
            $points = 200;
        }

        $deposit = TrashDeposit::create([
            'user_id' => Auth::id(),
            'trash_type' => $request->trash_type,
            'weight' => $weight,
            'points_earned' => $points,
        ]);

        // update user points
        $user = Auth::user();
        $user->points += $points;
        $user->save();

        return redirect()->route('setor.index')->with('success', "Sampah telah disetor, dan Anda mendapat $points poin.");
    }
}
