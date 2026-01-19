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
        // Usuario de ejemplo previo
        User::factory()->create([
            'name' => 'Victor Arana',
            'email' => 'victor@codersfree.com',
            'password' => bcrypt('12345678'),
        ]);

        //Nuestro usuario personalizado
        User::factory()->create([
            'name' => 'Klvst3r',
            'email' => 'klvst3r@gmail.com',
            'password' => bcrypt('desarrollo'),
        ]);
    }
}
