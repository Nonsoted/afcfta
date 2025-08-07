<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

         \App\Models\User::factory()->create([
             'name' => 'Francis Admin',
             'email' => 'admin@afcta.com',
             'role' => 'admin',
             'password' => Hash::make('afcta1010')
         ]);

         \App\Models\User::factory()->create([
             'name' => 'James Obioma',
             'email' => 'exporter@afcta.com',
             'role' => 'exporter',
             'password' => Hash::make('afcta1010')
         ]);

         \App\Models\User::factory()->create([
             'name' => 'Aminu DCA',
             'email' => 'dca@afcta.com',
             'role' => 'dca',
             'password' => Hash::make('afcta1010')
         ]);
    }
}
