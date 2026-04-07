<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder {
    public function run(){
        if (!Admin::where('email', 'admin@lyzeestore.online')->exists()) {
            Admin::create([
                'name' => 'Super Admin',
                'email' => 'admin@lyzeestore.online',
                'password' => Hash::make('Admin@12345')
            ]);
        }
    }
}
