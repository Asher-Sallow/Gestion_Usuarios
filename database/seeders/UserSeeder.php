<?php  

namespace Database\Seeders;  

use Illuminate\Database\Seeder; 
use App\Models\User; 
use Illuminate\Support\Facades\Hash;  

class UserSeeder extends Seeder {     
    public function run(): void     
    {         
        User::updateOrCreate(
            ['username' => 'omarqm'],
            [
                'name'     => 'Omar Quispe Mamani',
                'email'    => 'omarqm@usalesiana.edu.bo',
                'password' => Hash::make('Omar411*'),
                'role'     => 'user',
            ]);

        User::updateOrCreate(
            ['username' => 'andrei'],
            [
                'name'     => 'Andrei Gabriel Rada Brun',
                'email'    => 'andrei@usalesiana.edu.bo',
                'password' => Hash::make('andy2004*'),
                'role'     => 'admin',
            ]);

        User::updateOrCreate(
            ['username' => 'anafl'],
            [
                'name'     => 'Ana Flores Ríos',
                'email'    => 'anafl@usalesiana.edu.bo',
                'password' => Hash::make('User411*'),
                'role'     => 'user',
            ]);

        User::updateOrCreate(
            ['username' => 'carlosmt'],
            [
                'name'     => 'Carlos Mamani Ticona',
                'email'    => 'carlosmt@usalesiana.edu.bo',
                'password' => Hash::make('User411*'),
                'role'     => 'user',
            ]);

        User::updateOrCreate(
            ['username' => 'luciavc'],
            [
                'name'     => 'Lucia Vargas Condori',
                'email'    => 'luciavc@usalesiana.edu.bo',
                'password' => Hash::make('User411*'),
                'role'     => 'user',
            ]);

        User::updateOrCreate(
            ['username' => 'diegocl'],
            [
                'name'     => 'Diego Chura López',
                'email'    => 'diegocl@usalesiana.edu.bo',
                'password' => Hash::make('User411*'),
                'role'     => 'user',
            ]);
    }
}
