<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admin = new Pengguna();
        $admin->nama = 'Administrator';
        $admin->email = 'admin@smkbaknus666.sch.id';
        $admin->hp = '081234567890';
        $admin->role = 'admin';
        $admin->aktif = 1;
        $admin->password_hash = 'admin123'; // Akan di-hash otomatis oleh mutator
        $admin->save();
    }
}