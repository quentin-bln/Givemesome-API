<?php

namespace App\Http\Controllers\V1;

use App\Models\Trade;

class UserController
{

    public function getBalance()
    {
        $user = auth()->user();
        $initBalance = 100;

        $made = Trade::where('userfrom_id', $user->id)->sum('gimes');

        $received = Trade::where('userto_id', $user->id)->sum('gimes');

        $calculated = $initBalance + $received - $made;

        $user->refresh();
        $realtime = $user->balance;

        return response()->json([
            "id"       => $user->id,
            "realtime" => $realtime,
            "calculated" => $calculated,
            "init"     => $initBalance,
            "made"     => (int) $made,
            "received" => (int) $received
        ], 200);
    }

}
