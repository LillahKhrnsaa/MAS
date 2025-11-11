<?php 

namespace Database\Seeders\Tenant;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserUtamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin.sekolah@example.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // ubah sesuai kebutuhan
            'remember_token' => Str::random(10),
        ]);
    }
}
