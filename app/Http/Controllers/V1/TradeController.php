<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTradeRequest;
use App\Http\Requests\UpdateTradeRequest;
use App\Models\Trade;
use App\Models\User;
use Illuminate\Http\Request;


class TradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function tradeGimes(Request $request)
    {
        $userFrom = auth()->user();
        $userTo = User::findOrFail($request->userto_id);
        $amount = $request->gimes;

        $currentBalance = 100;
        $trades = Trade::where('userfrom_id', $userFrom->id)->orWhere('userto_id', $userFrom->id)->get();
        foreach ($trades as $trade) {
            $currentBalance += ($trade->userto_id == $userFrom->id) ? $trade->gimes : -$trade->gimes;
        }

        if ($currentBalance < $amount) {
            return response()->json('Opération refusée, solde insuffisant',400);
        }

        $newTrade = Trade::create([
            'userfrom_id' => $userFrom->id,
            'userto_id' => $userTo->id,
            'gimes' => $amount,
        ]);

        foreach ([$userFrom, $userTo] as $user) {
            $balance = 100;
            $allTrades = Trade::where('userfrom_id', $user->id)->orWhere('userto_id', $user->id)->get();
            foreach ($allTrades as $trade) {
                $balance += ($trade->userto_id == $user->id) ? $trade->gimes : -$trade->gimes;
            }
            $user->update(['balance' => $balance]);
        }

        return response()->json(['trade' => $newTrade, 'new_balance' => $userFrom->balance], 201);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTradeRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Trade $trade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trade $trade)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTradeRequest $request, Trade $trade)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trade $trade)
    {
        //
    }
}
