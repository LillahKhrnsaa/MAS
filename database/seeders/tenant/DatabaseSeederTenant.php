<?php 

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;

class DatabaseSeederTenant extends Seeder
{
    public function run(): void 
    {
        $this->call([
            UserUtamaSeeder::class
        ]);
    }

}