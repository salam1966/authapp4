<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserFromEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // Only take employees with a valid email
        $employees = Employee::whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        foreach ($employees as $emp) {
            // Avoid duplicate users by email
            User::updateOrCreate(
                ['email' => $emp->email],
                [
                    'name'     => $emp->name,
                    'password' => Hash::make('Password123'), // default password
                    'role'     => 'user', // assign default role
                ]
            );
        }

        $this->command->info('Seeded users for ' . $employees->count() . ' employees');
    }
}
