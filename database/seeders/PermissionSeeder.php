<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Create permissions
        $permissions = [
            'view patients',
            'create patients',
            'edit patients',
            'delete patients',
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
            'manage users',
            'view reports',
            'view transactions',
            'create transactions',
            'edit transactions',
            'delete transactions',
            'view referral doctors',
            'create referral doctors',
            'edit referral doctors',
            'delete referral doctors',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create admin role and assign all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        // Assign admin role to first user if exists
        $user = User::first();
        if ($user) {
            $user->assignRole('admin');
        }

        echo "Permissions and roles created successfully\n";
    }
}