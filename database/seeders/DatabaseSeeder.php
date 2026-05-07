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
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@utfpr.br'],
            [
                'name' => 'Admin UTFPR',
                'password' => 'SenhaTeste123!',
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'usuario@utfpr.br'],
            [
                'name' => 'Usuário UTFPR',
                'password' => 'SenhaTeste123!',
                'role' => 'user',
            ],
        );

        $this->call(DemoSeeder::class);
    }
}
