<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SeederPengguna extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultUserMhs = User::create([
            "name" => "Mahasiswa",
            "email" => "mahasiwa@infoind.ac.id",
            "password" => bcrypt("123")
        ]);

        $defaultUserDosen = User::create([
            "name" => "Dosen",
            "email" => "dosen@infoind.ac.id",
            "password" => bcrypt("123")
        ]);

        $defaultUserAdmin = User::create([
            "name" => "Admin",
            "email" => "admin@infoind.ac.id",
            "password" => bcrypt("123")
        ]);

        $roleDosen = Role::create([
            "name" => "Dosen"
        ]);

        $roleAdmin = Role::create(
            [
                "name" => "Admin"
            ]
        );

        $roleMahasiswa = Role::create([
            "name" => "Mahasiswa"
        ]);

        $defaultUserMhs->assignRole($roleMahasiswa);
        $defaultUserDosen->assignRole($roleDosen);
        $defaultUserAdmin->assignRole($roleAdmin);

        $defaultPenggunaMhs = Pengguna::create([
            "nim" => "1902038",
            "name" => "Oky Pramana",
            "last_login" => Carbon::now(),
            "created_at" => Carbon::now(),
            "updated_at" => Carbon::now(),
        ]);
        $defaultPenggunaMhs->assignRole($roleMahasiswa);
    }
}
