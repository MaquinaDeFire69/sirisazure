<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuario= new User();
        $usuario->name=config('services.siris_admin.name');
        $usuario->email=config('services.siris_admin.email');
        $usuario->password=Hash::make(config('services.siris_admin.password'));
        $usuario->tipo='1';
        $usuario->estatus='1';
        $usuario->created_at=date("Y-m-d H:i:s");
        $usuario->save();
    }
}
