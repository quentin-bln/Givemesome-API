<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

class CreateTrTradesUpdatedBlocked extends Migration
{
    public function up()
    {
        DB::unprepared("DROP TRIGGER IF EXISTS tr_trades_updated_blocked");

        DB::unprepared("
            CREATE TRIGGER tr_trades_updated_blocked
            BEFORE UPDATE ON trades
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Modification interdite : une transaction est définitive.';
            END
        ");
    }

    public function down()
    {
        DB::unprepared("DROP TRIGGER IF EXISTS tr_trades_updated_blocked");
    }
}
