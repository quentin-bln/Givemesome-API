<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_trades_balance_update");

        DB::unprepared("
        CREATE PROCEDURE sp_trades_balance_update(IN i_userfrom INT, IN i_userto INT)
        BEGIN
            UPDATE users SET balance = 100 + (
                (SELECT COALESCE(SUM(gimes), 0) FROM trades WHERE userto_id = i_userfrom) -
                (SELECT COALESCE(SUM(gimes), 0) FROM trades WHERE userfrom_id = i_userfrom)
            ) WHERE id = i_userfrom;

            UPDATE users SET balance = 100 + (
                (SELECT COALESCE(SUM(gimes), 0) FROM trades WHERE userto_id = i_userto) -
                (SELECT COALESCE(SUM(gimes), 0) FROM trades WHERE userfrom_id = i_userto)
            ) WHERE id = i_userto;
        END
    ");
    }

    public function down()
    {
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_trades_balance_update;");
    }
};
