<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * php artisan migrate:fresh --seed  ->  a complete working demo.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,             // departments, admin, trainer, 10 learners
            TrainingContentSeeder::class,  // 4 topics with lessons, quizzes and scenarios
            DemoActivitySeeder::class,     // assignments + sample learner activity for reports
        ]);
    }
}
