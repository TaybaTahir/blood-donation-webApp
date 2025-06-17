<?php

namespace Database\Seeders;

use App\Models\Location;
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
        $donor->givePermissionTo(['view faq', 'view blood types']);
        $recipient->givePermissionTo(['find donors', 'view faq', 'view blood types']);
        $admin->givePermissionTo([
            'view donors',
            'view recipients',
            'view faq',
            'view blood types',
            'view roles and permissions',
            'edit profile',
            'edit donors',
            'edit recipients',
            'delete donors',
            'delete recipients',
        ]);
        $lahore = Location::where('city', 'Lahore')->first();


        // Create default admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('4Binte10@'),
                'address' => 'Rehman Street,Gujranwala',
                'contact_no' => '+923096465789',
                'dob' => '1990-01-01',
                'weight' => 70,
                'gender' => 'Female',
                'blood_group' => 'O+',
                'role' => 0,
                'last_donation_date' => null,
                'location_id' => $lahore->id,              // 💡 Set foreign key
                'latitude' => $lahore->latitude,
                'longitude' => $lahore->longitude,
                'profile_pic'=>'https://images.unsplash.com/photo-1502378735452-bc7d86632805?ixlib=rb-0.3.5&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=200&fit=max&s=aa3a807e1bbdfd4364d1f449eaa96d82'
            ]
        );

        $donorUser = User::firstOrCreate(
            ['email' => 'donor@example.com'],
            [
                'name' => 'Donor User',
                'password' => Hash::make('4Binte10@'),
                'address' => 'Iqbal Town, Lahore',
                'contact_no' => '+923096465789',
                'dob' => '1995-08-15',
                'weight' => 72,
                'gender' => 'Male',
                'blood_group' => 'A+',
                'role' => 1,
                'last_donation_date' => now()->subMonths(4),
                'location_id' => $lahore->id,              // 💡 Set foreign key
                'latitude' => $lahore->latitude,
                'longitude' => $lahore->longitude,
                'profile_pic' => 'https://randomuser.me/api/portraits/men/45.jpg'
            ]
        );
        $recipientUser = User::firstOrCreate(
            ['email' => 'recipient@example.com'],
            [
                'name' => 'Recipient User',
                'password' => Hash::make('4Binte10@'),
                'address' => 'Faisal Avenue, Lahore',
                'contact_no' => '+923096465789',
                'dob' => '1998-03-10',
                'gender' => 'Female',
                'blood_group' => 'B-',
                'role' => 2,
                'location_id' => $lahore->id,              // 💡 Set foreign key
                'latitude' => $lahore->latitude,
                'longitude' => $lahore->longitude,
                'reason' => 'Injury',
                'profile_pic' => 'https://randomuser.me/api/portraits/women/65.jpg'
            ]
        );
        $recipientUser->assignRole($recipient);
        $adminUser->assignRole($admin);
        $donorUser->assignRole($donor);
    }
}
