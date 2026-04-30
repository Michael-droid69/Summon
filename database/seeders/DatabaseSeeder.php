<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    $this->call([
        AdminSeeder::class,
        ItemSeeder::class,
    ]);
}
}


<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Equipment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /*public function run(): void
    {
        // 1. Summon the Admin first
        $this->call([
            AdminSeeder::class,
        ]);

        // 2. Then summon the Relics into the vault
        Equipment::create([
            'name' => 'Aegis of the Fallen',
            'type' => 'Shield',
            'status' => 'available',
            'description' => 'A shield forged in the dragon fires.'
        ]);

        Equipment::create([
            'name' => 'Shadow Weaver',
            'type' => 'Dagger',
            'status' => 'available',
            'description' => 'Blades that disappear in moonlight.' 
        ]);
    }*/
}