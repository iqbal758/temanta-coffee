<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


class DatabaseSeeder extends Seeder
{

   public function run(): void
   {
      // User::factory(10)->create();

      

      // buat atau update akun agar seeder idempotent
      User::updateOrCreate([
         'email' => 'iqbalfairuz32@gmail.com'
      ],[
         'name' => 'Tarot',
         'password' => Hash::make('iqbal'),
         'role' => 'user',
      ]);

      User::updateOrCreate([
         'email' => 'admin@gmail.com'
      ],[
         'name' => 'Admin',
         'password' => Hash::make('admin'),
         'role' => 'admin',
      ]);

      User::updateOrCreate([
         'email' => 'kasir@gmail.com'
      ],[
         'name' => 'Kasir',
         'password' => Hash::make('kasir'),
         'role' => 'kasir',
      ]);
   }
}