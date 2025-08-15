<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{

    /**
     * List of applications to add.
     */
    private $permissions = [
        'role-list', 'role-create', 'role-edit', 'role-delete',
                'user-list', 'user-create', 'user-edit', 'user-delete',
                'clientsFeedback-list', 'clientsFeedback-create', 'clientsFeedback-edit', 'clientsFeedback-delete',
                'appointments-list', 'appointments-create', 'appointments-edit', 'appointments-delete',
                'visitorsFeedback-list', 'visitorsFeedback-create', 'visitorsFeedback-edit', 'visitorsFeedback-delete',
                'clients-list', 'clients-create', 'clients-edit', 'clients-delete',
                'dashboard-list', 'dashboard-create', 'dashboard-edit', 'dashboard-delete',
                'googlereviews-list', 'googlereviews-create', 'googlereviews-edit', 'googlereviews-delete',
                'youtubevideos-list', 'youtubevideos-create', 'youtubevideos-edit', 'youtubevideos-delete',
                'featurelogo-list', 'featurelogo-create', 'featurelogo-edit', 'featurelogo-delete',
                'clientsresult-list', 'clientsresult-create', 'clientsresult-edit', 'clientsresult-delete',
                'siteSettings-list', 'siteSettings-create', 'siteSettings-edit', 'siteSettings-delete',
                'notification-list', 'notification-create', 'notification-edit', 'notification-delete',


    ];


    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       
        foreach ($this->permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        
        $admin_role = Role::create(['name' => 'Medical Director']);
      

        $permissions = Permission::all(); 
        $admin_role->givePermissionTo($permissions); 
      
        $admin = User::create([
            'name' => 'Medical Director',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin1234')
        ]);
        $admin->assignRole($admin_role);

        // user role
         $user_role = Role::create(['name' => 'user']);
         $user_role->givePermissionTo([
        'role-list',
        'user-list',

            
         ]);
         $user = User::create([
            'name' => 'user',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user1234')
        ]);
        $user->assignRole($user_role);
        // $this->call(userseeder::class);
    }
}
