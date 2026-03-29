<?php

namespace Database\Seeders;

use App\Models\Conference;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            ['first_name' => 'System', 'last_name' => 'Admin', 'password' => Hash::make('password')]
        );

        $employee = User::query()->updateOrCreate(
            ['email' => 'employee@example.com'],
            ['first_name' => 'Conference', 'last_name' => 'Staff', 'password' => Hash::make('password')]
        );

        $client = User::query()->updateOrCreate(
            ['email' => 'client@example.com'],
            ['first_name' => 'Demo', 'last_name' => 'Client', 'password' => Hash::make('password')]
        );

        $admin->roles()->syncWithoutDetaching([Role::query()->where('name', Role::ADMIN)->value('id')]);
        $employee->roles()->syncWithoutDetaching([Role::query()->where('name', Role::EMPLOYEE)->value('id')]);
        $client->roles()->syncWithoutDetaching([Role::query()->where('name', Role::CLIENT)->value('id')]);

        $client->conferences()->syncWithoutDetaching(Conference::query()->pluck('id')->take(2)->all());
    }
}
