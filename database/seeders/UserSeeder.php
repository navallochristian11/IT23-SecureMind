<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Departments and demo accounts. Every password is "password". */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $departments = collect([
            'College of Computer Studies',
            'College of Business',
            'College of Education',
            "Registrar's Office",
            'Finance Office',
        ])->mapWithKeys(fn ($name) => [$name => Department::create(['name' => $name])]);

        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@securemind.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Training Coordinator',
            'email' => 'trainer@securemind.test',
            'password' => 'password',
            'role' => 'trainer',
            'department_id' => $departments['College of Computer Studies']->id,
        ]);

        // 10 learners spread across departments.
        // learner@securemind.test (Juan) is left with NO activity so the live demo starts from zero.
        $learners = [
            ['Juan Dela Cruz', 'learner@securemind.test', 'College of Computer Studies'],
            ['Maria Santos', 'maria.santos@securemind.test', 'College of Computer Studies'],
            ['Paolo Mendoza', 'paolo.mendoza@securemind.test', 'College of Computer Studies'],
            ['Jose Reyes', 'jose.reyes@securemind.test', 'College of Business'],
            ['Liza Fernandez', 'liza.fernandez@securemind.test', 'College of Business'],
            ['Ana Garcia', 'ana.garcia@securemind.test', 'College of Education'],
            ['Carlo Ramos', 'carlo.ramos@securemind.test', 'College of Education'],
            ['Mark Villanueva', 'mark.villanueva@securemind.test', "Registrar's Office"],
            ['Kristine Bautista', 'kristine.bautista@securemind.test', 'Finance Office'],
            ['Grace Aquino', 'grace.aquino@securemind.test', 'Finance Office'],
        ];

        foreach ($learners as [$name, $email, $department]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password',
                'role' => 'learner',
                'department_id' => $departments[$department]->id,
            ]);
        }
    }
}
