<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Office;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $offices = [
            ['name' => 'Kantor Pusat Jakarta', 'type' => 'pusat'],
            ['name' => 'Kantor Cabang Surabaya', 'type' => 'cabang'],
            ['name' => 'Tambang Morowali', 'type' => 'tambang'],
            ['name' => 'Tambang Halmahera', 'type' => 'tambang'],
            ['name' => 'Tambang Kolaka', 'type' => 'tambang'],
            ['name' => 'Tambang Luwu Timur', 'type' => 'tambang'],
            ['name' => 'Tambang Sangatta', 'type' => 'tambang'],
            ['name' => 'Tambang Bontang', 'type' => 'tambang'],
        ];

        foreach ($offices as $o) {
            Office::updateOrCreate(['name' => $o['name']], $o);
        }

        User::updateOrCreate(['email' => 'admin@test.com'], [
            'name' => 'Admin Sekawan',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'manager@test.com'], [
            'name' => 'Manager Ops (Lvl 1)',
            'password' => Hash::make('password'),
            'role' => 'approver',
        ]);

        User::updateOrCreate(['email' => 'direktur@test.com'], [
            'name' => 'Direktur Utama (Lvl 2)',
            'password' => Hash::make('password'),
            'role' => 'approver',
        ]);

        for ($i = 1; $i <= 20; $i++) {
            User::create([
                'name' => $faker->name,
                'email' => "driver{$i}@fleet.com",
                'password' => Hash::make('password'),
                'role' => 'driver',
            ]);
        }

        $officeIds = Office::pluck('id')->toArray();
        $carNames = ['Toyota Hilux', 'Mitsubishi Triton', 'Isuzu D-Max', 'Mitsubishi Fuso', 'Hino Ranger', 'Toyota Innova', 'Isuzu Elf'];

        for ($i = 1; $i <= 20; $i++) {
            Vehicle::create([
                'name' => $faker->randomElement($carNames) . ' ' . $faker->bothify('??-##'),
                'license_plate' => $faker->unique()->bothify('?? #### ???'),
                'type' => $faker->randomElement(['angkutan_orang', 'angkutan_barang']),
                'ownership' => $faker->randomElement(['milik_perusahaan', 'sewa']),
                'office_id' => $faker->randomElement($officeIds),
                'fuel_consumption' => $faker->randomFloat(1, 5, 12), // antara 5.0 - 12.0 L/km
                'service_date' => $faker->dateTimeBetween('now', '+6 months'),
            ]);
        }
    }
}