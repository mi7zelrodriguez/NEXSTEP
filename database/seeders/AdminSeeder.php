<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Nexstep Admin',
            'email' => 'admin@nexstep.com',
            'password' => Hash::make('admin123'), // Contraseña segura
            'es_admin' => true,
            'telefono' => '000000000',
            'direccion' => 'Oficina Central'
        ]);
    }
}