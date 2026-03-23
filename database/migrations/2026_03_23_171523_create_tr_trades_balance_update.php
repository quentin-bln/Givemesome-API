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
        DB::unprepared("DROP TRIGGER IF EXISTS tr_trades_balance_update");

        DB::unprepared("
        CREATE TRIGGER tr_trades_balance_update
        AFTER INSERT ON trades
        FOR EACH ROW
        BEGIN
            UPDATE users SET balance = balance - NEW.gimes WHERE id = NEW.userfrom_id;
            UPDATE users SET balance = balance + NEW.gimes WHERE id = NEW.userto_id;
        END
    ");
    }

    public function down()
    {
        DB::unprepared("DROP TRIGGER IF EXISTS tr_trades_balance_update");
    }
};
