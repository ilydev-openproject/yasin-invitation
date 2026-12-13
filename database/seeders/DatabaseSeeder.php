<?php

namespace Database\Seeders;

use App\Models\Bank;
use App\Models\Invitation;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        foreach (['BCA', 'BRI', 'BNI', 'Mandiri', 'BSI', 'CIMB Niaga', 'Bank Jago', 'SeaBank', 'DANA', 'OVO', 'GoPay', 'ShopeePay'] as $bankName) {
            Bank::firstOrCreate(['name' => $bankName]);
        }

        if (Invitation::count() === 0) {
            $this->call(YasinNailiSeeder::class);
        }
    }
}
