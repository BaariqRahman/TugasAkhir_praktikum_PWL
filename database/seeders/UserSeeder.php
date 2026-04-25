<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // buat role
        $pustakawan = Role::create(['name'=>'pustakawan']);
        $mahasiswa = Role::create(['name'=>'mahasiswa']);

        // buat permission
        $show = Permission::create(['name' => 'show book']);
        $create = Permission::create(['name' => 'create book']);
        $update = Permission::create(['name' => 'update book']);
        $delete = Permission::create(['name' => 'delete book']);

        // tambahkan permission ke role
        $mahasiswa->givePermissionTo($show);
        $pustakawan->givePermissionTo([$show, $create, $update, $delete]);

        User::create([
            'npm' => 001,
            'username' => 'pustakawan 1',
            'first_name' => 'pustakawan',
            'last_name' => '1',
            'email' => 'pustakawan@gmail.com',
            'password' => Hash::make('pw123')
        ])->assignRole($pustakawan);

        User::create([
            'npm' => 5520122,
            'username' => 'mahasiswa 1',
            'first_name' => 'mahasiswa',
            'last_name' => '1',
            'email' => 'mahasiswa@gmail.com',
            'password' => Hash::make('pw123')
        ])->assignRole($mahasiswa);
    }
}
