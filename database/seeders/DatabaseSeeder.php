<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Listing;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Sequence;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'admin nidejia',
            'email' => 'admin@nidejia.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'user',
            'email' => 'user@hmail.com',
            'role' => 'customer',
        ]);

        $users = User::factory(10)->create();
        $listing = Listing::factory(10)->create();

        Transaction::factory(10)
        ->state(
            new Sequence(
                fn(Sequence $sequence)=>[
                    'user_id'=>$users->random(),
                    'listing_id'=>$listing->random(),
                ]
            )
        )
        ->create();
    }
}
