<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Akun admin dan satu akun pelanggan contoh.
     * Kata sandi di-hash otomatis oleh cast 'hashed' pada model User.
     */
    public function run(): void
    {
        $akun = [
            ['name' => 'Admin UMKM', 'email' => 'admin@katalogumkm.test', 'role' => 'admin'],
            ['name' => 'Pelanggan Contoh', 'email' => 'pelanggan@katalogumkm.test', 'role' => 'pelanggan'],
        ];

        foreach ($akun as $data) {
            // role sengaja tidak masuk $fillable, jadi diisi lewat forceFill
            $user = User::firstOrNew(['email' => $data['email']]);
            $user->forceFill([
                'name' => $data['name'],
                'password' => 'password',
                'role' => $data['role'],
            ])->save();
        }
    }
}
