<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\SuppliersTableSeeder;
use Database\Seeders\ServiceAgendasTableSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call(UsersTableSeeder::class);
        $this->call(LanguageSeeder::class);
        $this->call(RoomTypesTableSeeder::class);
        $this->call(RoomCategoriesTableSeeder::class);
        $this->call(HotelRoomBedsTableSeeder::class);
        
        // Comprehensive World Locations - Countries, States, Cities
        $this->call(WorldLocationsSeeder::class);
        
        $this->call(PaymentMethodsTableSeeder::class);
        $this->call(SuppliersTableSeeder::class);
        $this->call(ServiceAgendasTableSeeder::class);
        $this->call(CarTypesTableSeeder::class);
        $this->call(HowKnowAboutUsTableSeeder::class);
        //$this->call(RoomCategoryRoomTypeTableSeeder::class);
        $this->call(ItinerariesTableSeeder::class);
        $this->call(StaffDetailsTableSeeder::class);
    }
}
