<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTradeRequest;
use App\Http\Requests\UpdateTradeRequest;
use App\Models\Trade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class TradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function tradeGimesS1(Request $request)
    {

        $userFrom = auth()->user();
        $userTo = User::find($request->userto_id);
        $amount = $request->gimes;



        if ($userFrom->balance < $amount) {
            return response()->json([
                'message' => 'Échec de la transaction',
                'raison' => 'Solde insuffisant'
            ], 400);
        }

        $usersConcerned = [$userFrom, $userTo];

        return DB::transaction(function () use ($userFrom, $userTo, $amount,) {

            $newTrade = Trade::create([
                'userfrom_id' => $userFrom->id,
                'userto_id' => $userTo->id,
                'gimes' => $amount,
            ]);

            $userFrom->decrement('balance', $amount);
            $userTo->increment('balance', $amount);

            return response()->json([
                'trade' => $newTrade,
                'new_balance' => $userFrom->balance,
                'message' => 'Trade successfully done !'
            ], 201);
        });
    }


    public function tradeGimesS2(Request $request)
    {
        $userFrom = auth()->user();
        $userTo = User::findOrFail($request->userto_id);
        $amount = $request->gimes;

        if ($userFrom->balance < $amount) {
            return response()->json(['message' => 'Solde insuffisant'], 400);
        }

        $newTrade = Trade::create([
            'userfrom_id' => $userFrom->id,
            'userto_id' => $userTo->id,
            'gimes' => $amount,
        ]);

        DB::statement("CALL sp_trades_balance_update(?, ?)", [$userFrom->id, $userTo->id]);

        return response()->json([
            'trade' => $newTrade,
            'new_balance' => $userFrom->refresh()->balance,
            'message' => 'Trade successfully done !'
        ], 201);
    }

    public function tradeGimesS3(Request $request)
    {
        $userFrom = auth()->user();
        $userTo = User::findOrFail($request->userto_id);
        $amount = $request->gimes;

        if ($userFrom->balance < $amount) {
            return response()->json(['message' => 'Solde insuffisant'], 400);
        }

        $newTrade = Trade::create([
            'userfrom_id' => $userFrom->id,
            'userto_id' => $userTo->id,
            'gimes' => $amount,
        ]);

        return response()->json([
            'trade' => $newTrade,
            'new_balance' => $userFrom->refresh()->balance,
            'message' => 'Transaction gérée automatiquement par le Trigger !'
        ], 201);
    }

    public function getHistory()
    {
        $user = auth()->user();

        $trades = Trade::where('userfrom_id', $user->id)
            ->orWhere('userto_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($trade) use ($user) {
                return [
                    'id' => $trade->id,
                    'type' => ($trade->userfrom_id == $user->id) ? 'SENT' : 'RECEIVED',
                    'with_user_id' => ($trade->userfrom_id == $user->id) ? $trade->userto_id : $trade->userfrom_id,
                    'amount' => $trade->gimes,
                    'date' => $trade->created_at
                ];
            });

        return response()->json([
            "user_id" => $user->id,
            "history" => $trades
        ], 200);
    }

}
