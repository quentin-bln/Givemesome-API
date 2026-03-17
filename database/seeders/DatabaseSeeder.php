<?php

namespace Database\Seeders;

use App\Models\Trade;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'fullname' => 'Pierre Dupond',
            'pseudo' => 'pierredupond',
            'email' => 'pierredupond@gmail.com',
        ]);

        User::factory(100)->create();

        $users = User::all();

        foreach ($users as $user) {
            $tradeNumber = random_int(5, 10);

            for ($i = 0; $i < $tradeNumber; $i++) {
                $receiver = $users->except($user->id)->random();

                Trade::factory()->create([
                    'userfrom_id' => $user->id,
                    'userto_id' => $receiver->id,
                    'gimes' => random_int(1, 15),
                ]);
            }
        }
    }
}
