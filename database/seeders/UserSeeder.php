<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\User;  
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(5)->create();

        User::firstOrCreate(
            ['email' => 'admin@uatf.bo'],
            ['name' => 'Admin', 'password' => bcrypt('password')]
        );
    }
}
