<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * An admin account is seeded here so the dashboard is reachable
     * immediately after deploy — change the password before going live.
     * GroomerImportSeeder is the Wave 0 one-time Google Places import
     * (PRD §8.2/§8.3) and is safe to re-run (place_id upsert) but will
     * never be scheduled — see that seeder's docblock.
     */
    public function run(): void
    {
        // Only create the admin once, so re-running the seeder never fails on the
        // unique email or resets a password that has since been changed.
        if (! User::where('email', 'admin@mobiledoggroomer.co.uk')->exists()) {
            User::factory()->create([
                'name' => 'Praveen',
                'email' => 'admin@mobiledoggroomer.co.uk',
                'role' => 'admin',
            ]);
        }

        $this->call(GroomerImportSeeder::class);
    }
}
