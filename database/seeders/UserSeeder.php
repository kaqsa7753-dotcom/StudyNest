<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $instructors = [
            ['name' => 'Dr. Elena Vance', 'email' => 'elena.vance@studynest.test', 'role' => 'instructor'],
            ['name' => 'Marcus Sterling', 'email' => 'marcus.sterling@studynest.test', 'role' => 'instructor'],
        ];

        $students = [
            ['name' => 'Aisha Rahman', 'email' => 'aisha.rahman@studynest.test', 'role' => 'student'],
            ['name' => 'Liam O\'Connor', 'email' => 'liam.oconnor@studynest.test', 'role' => 'student'],
            ['name' => 'Sofia Martinez', 'email' => 'sofia.martinez@studynest.test', 'role' => 'student'],
            ['name' => 'Noah Takahashi', 'email' => 'noah.takahashi@studynest.test', 'role' => 'student'],
            ['name' => 'Zara Patel', 'email' => 'zara.patel@studynest.test', 'role' => 'student'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan.brooks@studynest.test', 'role' => 'student'],
        ];

        foreach (array_merge($instructors, $students) as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('StudyNest#2026'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
