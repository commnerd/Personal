<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();

        if(User::where('email', 'commnerd@gmail.com')->count() <= 0) {
            User::factory()->create([
                'name' => 'Michael J. Miller',
                'email' => 'commnerd@gmail.com',
            ]);
        }

        $this->call([
            TagSeeder::class,
            PostSeeder::class,
            PostTagSeeder::class,
        ]);
    }
}
