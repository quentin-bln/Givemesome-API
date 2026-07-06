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

    public function getReceivedTotal()
    {
        $user = auth()->user();

        $totalReceived = Trade::where('userto_id', $user->id)->sum('gimes');

        return response()->json([
            'user_id' => $user->id,
            'total_received' => (int) $totalReceived,
            'message' => "You've received $totalReceived gimes since the creation of your account."
        ], 200);
    }

    public function getSentTotal()
    {
        $user = auth()->user();

        $trades = Trade::where('userfrom_id', $user->id);
        $totalSent= $trades->sum('gimes');

        return response()->json([
            'user_id' => $user->id,
            'total_sent' => (int) $totalSent,
            'message' => "You generously offered a total of $totalSent gimes !"
        ], 200);
    }
}
