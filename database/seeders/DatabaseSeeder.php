<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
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
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        User::create([
            'name' => 'Admin',
            'email' => 'admin@prof.ru',
            'password' => 1111
        ]);
        User::create([
            'name' => 'User1',
            'email' => 'user1@prof.ru',
            'password' => 1111
        ]);
        User::create([
            'name' => 'User2',
            'email' => 'user2@prof.ru',
            'password' => 1111
        ]);
        Category::factory(20)->create();
        Post::factory(100)->create();
    }
}
