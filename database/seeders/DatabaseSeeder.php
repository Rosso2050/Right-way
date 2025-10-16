<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create permissions
        $permissions = [
            'view patients',
            'create patients',
            'edit patients',
            'delete patients',
            'view transactions',
            'create transactions',
            'edit transactions',
            'delete transactions',
            'view sessions',
            'create sessions',
            'edit sessions',
            'delete sessions',
            'view services',
            'create services',
            'edit services',
            'delete services',
            'view packages',
            'create packages',
            'edit packages',
            'delete packages',
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',
            'view referral doctors',
            'create referral doctors',
            'edit referral doctors',
            'delete referral doctors',
            'view reports',
            'manage users',
            'manage roles',
            'manage permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $doctorRole = Role::firstOrCreate(['name' => 'Doctor']);
        $receptionistRole = Role::firstOrCreate(['name' => 'Receptionist']);

        // Assign all permissions to Super Admin
        $superAdminRole->syncPermissions($permissions);

        // Assign specific permissions to other roles
        $adminRole->syncPermissions([
            'view patients', 'create patients', 'edit patients',
            'view transactions', 'create transactions', 'edit transactions',
            'view sessions', 'create sessions', 'edit sessions',
            'view services', 'view packages', 'view orders', 'create orders',
            'view referral doctors', 'view reports'
        ]);

        $doctorRole->syncPermissions([
            'view patients', 'edit patients',
            'view sessions', 'edit sessions',
            'view services', 'view packages',
            'view orders', 'create orders'
        ]);

        $receptionistRole->syncPermissions([
            'view patients', 'create patients', 'edit patients',
            'view transactions', 'create transactions',
            'view sessions', 'create sessions', 'edit sessions',
            'view orders', 'create orders'
        ]);

        // Create Super Admin user
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@rightway.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'mobile_1' => '1234567890',
                'user_type' => User::USER_TYPE_SUPERADMIN,
                'email_verified_at' => now(),
            ]
        );

        $superAdmin->assignRole('Super Admin');

        // Create additional test users
        $admin = User::firstOrCreate(
            ['email' => 'admin2@rightway.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'mobile_1' => '1234567891',
                'user_type' => User::USER_TYPE_EMPLOYEE,
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('Admin');

        $doctor = User::firstOrCreate(
            ['email' => 'doctor@rightway.com'],
            [
                'name' => 'Dr. Ahmed Ali',
                'password' => Hash::make('password123'),
                'mobile_1' => '1234567892',
                'user_type' => User::USER_TYPE_DOCTOR,
                'session_percent' => 50.00,
                'email_verified_at' => now(),
            ]
        );
        $doctor->assignRole('Doctor');

        $receptionist = User::firstOrCreate(
            ['email' => 'reception@rightway.com'],
            [
                'name' => 'Reception Staff',
                'password' => Hash::make('password123'),
                'mobile_1' => '1234567893',
                'user_type' => User::USER_TYPE_EMPLOYEE,
                'salary' => 3000.00,
                'email_verified_at' => now(),
            ]
        );
        $receptionist->assignRole('Receptionist');

        $this->command->info('Users and permissions seeded successfully!');
        $this->command->info('Super Admin: admin@rightway.com / password123');
        $this->command->info('Admin: admin2@rightway.com / password123');
        $this->command->info('Doctor: doctor@rightway.com / password123');
        $this->command->info('Receptionist: reception@rightway.com / password123');
    }
}
