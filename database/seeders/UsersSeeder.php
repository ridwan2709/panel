<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user1 = User::create([
    		'username' => 'administrator',
    		'email' => 'administrator@example.com',
    		'password' => Hash::make('password'),
    	]);
      $user1->assignRole('admin');
    }
}
