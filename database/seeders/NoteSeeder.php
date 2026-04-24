<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Note; 
use App\Models\User;   
class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@uatf.bo')->first();
    $users = User::where('email', '!=', 'admin@uatf.bo')->get();

    Note::factory(15)->create()->each(function ($note) use ($admin, $users) {
        $note->users()->attach($admin->id, ['role' => 'owner']);

        $colaboradores = $users->random(rand(1, 2));
        foreach ($colaboradores as $user) {
            $note->users()->attach($user->id, [
                'role' => fake()->randomElement(['editor', 'viewer'])
            ]);
        }
    });
    }
}
