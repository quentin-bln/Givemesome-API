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
        DB::unprepared("DROP TRIGGER IF EXISTS tr_trades_deleted_blocked");

        DB::unprepared("
        CREATE TRIGGER tr_trades_deleted_blocked
        BEFORE DELETE ON trades
        FOR EACH ROW
        BEGIN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Suppression interdite : l’historique des transactions doit rester intact.';
        END
    ");
    }

    public function down()
    {
        DB::unprepared("DROP TRIGGER IF EXISTS tr_trades_deleted_blocked");
    }
};
