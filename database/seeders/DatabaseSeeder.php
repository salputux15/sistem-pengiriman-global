<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PositiveWord;
use App\Models\NegativeWord;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password')
        ]);

        $positiveWords = ['growth', 'increase', 'profit', 'stable', 'improve', 'boom', 'surge', 'recovery', 'success'];
        foreach ($positiveWords as $word) {
            PositiveWord::create(['word' => $word]);
        }

        $negativeWords = ['war', 'crisis', 'inflation', 'delay', 'disaster', 'decline', 'drop', 'crash', 'shortage'];
        foreach ($negativeWords as $word) {
            NegativeWord::create(['word' => $word]);
        }
    }
}
