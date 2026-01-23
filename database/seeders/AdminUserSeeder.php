<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update admin user - find by email first
        User::updateOrCreate(
            ['email' => 'admin@mimiftahululum.sch.id'],
            [
                'name' => 'Administrator',
                'username' => 'Mimiful01',
                'email' => 'admin@mimiftahululum.sch.id',
                'password' => Hash::make('Tegalsari01'),
            ]
        );

        $this->command->info('Admin user created/updated successfully!');
        $this->command->info('Username: Mimiful01');
        $this->command->info('Password: Tegalsari01');
    }
}
