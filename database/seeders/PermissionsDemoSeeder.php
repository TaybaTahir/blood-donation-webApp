<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PermissionsDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view donors',
            'view recipients',
            'find donors',
            'view faq',
            'view blood types',
            'donate blood',
            'view roles and permissions',
            'edit profile',
            'edit donors',
            'edit recipients',
            'delete donors',
            'delete recipients',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $donor = Role::firstOrCreate(['name' => 'Donor']);
        $recipient = Role::firstOrCreate(['name' => 'Recipient']);
        $admin = Role::firstOrCreate(['name' => 'Admin']);

        //give permissions
        $donor->givePermissionTo(['view faq', 'view blood types','donate blood']);
        $recipient->givePermissionTo(['find donors', 'view faq', 'view blood types']);
        $admin->givePermissionTo([
            'view donors',
            'view recipients',
            'find donors',
            'view faq',
            'view blood types',
            'view roles and permissions',
            'edit profile',
            'edit donors',
            'edit recipients',
            'delete donors',
            'delete recipients',
            'donate blood'
        ]);


        // Create default admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin1234'),
                'address' => 'Rehman Street,Gujranwala',
                'contact_no' => '1234567890',
                'dob' => '1990-01-01',
                'weight' => 70,
                'gender' => 'Female',
                'blood_group' => 'O+',
                'role' => 0,
                'last_donation_date' => null,
                'profile_pic'=>'https://images.unsplash.com/photo-1502378735452-bc7d86632805?ixlib=rb-0.3.5&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=200&fit=max&s=aa3a807e1bbdfd4364d1f449eaa96d82'
            ]
        );

        $adminUser->assignRole($admin);
    }
}
