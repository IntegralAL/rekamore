<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
<<<<<<< HEAD
=======
        $this->call(EmployersMainSeeder::class);
        $this->command->info('Таблица работодатели на главной загружена!');

        $this->call(JobTitlesMainSeeder::class);
        $this->command->info('Таблица должности на главной загружена!');


>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
