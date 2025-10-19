<?php
namespace Database\Seeders;

use App\Models\Tarif;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin PAMSIMAS',
            'email' => 'admin@pamsimas.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Pegawai
        User::create([
            'name' => 'Pegawai 1',
            'email' => 'pegawai@pamsimas.id',
            'password' => Hash::make('password'),
            'role' => 'pegawai',
        ]);

        // Customer
        User::create([
            'name' => 'Customer 1',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

                // Data tarif awal
        Tarif::create([
            'harga_per_meter' => 2500,
            'beban_tetap' => 10000,
            'berlaku_mulai' => now(),
            'created_by' => $admin->id,
            'is_active' => true
        ]);

    }
}