<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user_view=Permission::create(['name'=>'users.view']);
        $user_create=Permission::create(['name'=>'users.create']);
        $role=Role::create(['name'=>"Admin"]);

        $role->givePermissionTo([
            $user_create,
            $user_view,


        ]);
        $user = User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin1234')
        ]);
        $user->assignRole($role);


    }
}
