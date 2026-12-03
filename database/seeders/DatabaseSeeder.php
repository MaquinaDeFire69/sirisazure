<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         $this->call([
         	UsuarioadminSeeder::class,
            ModulosSeeder::class,
            OpcionesSeeder::class,
            ModulosAdminSeeder::class,
            OpcionesAdminSeeder::class,
            DatosAccesoAPIS3Seeder::class,
            VinculosAPIsS3Seeder::class,
         ]);
    }
}
