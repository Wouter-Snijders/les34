<?php

namespace Database\Seeders;

use App\Models\Book;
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
        User::factory()
            ->admin()
            ->has(Book::factory()->count(3))
            ->create([
                'name' => 'Administrator',
                'email' => 'admin@example.com',
            ]);

        User::factory()
            ->count(3)
            ->has(Book::factory()->count(3))
            ->create();
    }
}
