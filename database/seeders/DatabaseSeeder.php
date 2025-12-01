<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\TitikAbsen;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Chief 
        User::create([
            'name' => 'Ancelotti',
            'nickname' => 'Ancelotti',
            'username' => 'chief',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Chief PT Best',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 1,
        ]);

        // Regu 1
        User::create([
            'name' => 'Sergio Ramos',
            'nickname' => 'Sergio',
            'username' => 'dandru1',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Alfa',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 4,
        ]);
        User::create([
            'name' => 'Cristiano Ronaldo',
            'nickname' => 'Ronaldo',
            'username' => 'anggota1',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Alfa',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);
        User::create([
            'name' => 'Karim Benzema',
            'nickname' => 'Benzema',
            'username' => 'anggota2',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Alfa',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);
        User::create([
            'name' => 'Gareth Bale',
            'nickname' => 'Bale',
            'username' => 'anggota3',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Alfa',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);

        // Regu 2
        User::create([
            'name' => 'Vederico Valverde',
            'nickname' => 'Valverde',
            'username' => 'dandru2',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Beta',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 4,
        ]);
        User::create([
            'name' => 'Vinicius JR',
            'nickname' => 'Vinicius',
            'username' => 'anggota4',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Beta',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);
        User::create([
            'name' => 'Rodrigo Goes',
            'nickname' => 'Rodrigo',
            'username' => 'anggota5',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Beta',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);
        User::create([
            'name' => 'Kylian Mbappe',
            'nickname' => 'Mbappe',
            'username' => 'anggota6',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Beta',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);

        // Regu 3
        User::create([
            'name' => 'Raul',
            'nickname' => 'Raul',
            'username' => 'dandru3',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Gamma',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 4,
        ]);
        User::create([
            'name' => 'Roberto Carlos',
            'nickname' => 'Carlos',
            'username' => 'anggota7',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Gamma',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);
        User::create([
            'name' => 'David Beckham',
            'nickname' => 'Beckham',
            'username' => 'anggota8',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Gamma',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);
        User::create([
            'name' => 'Guti',
            'nickname' => 'Guti',
            'username' => 'anggota9',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Gamma',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 7,
        ]);

        // Non Shift
        User::create([
            'name' => 'Toni Kroos',
            'nickname' => 'Kroos',
            'username' => 'pkd1',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'PKD 1 X',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 8,
        ]);
        User::create([
            'name' => 'Luca Modric',
            'nickname' => 'Modric',
            'username' => 'pkd2',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'PKD 2 X',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 8,
        ]);
        User::create([
            'name' => 'Casemiro',
            'nickname' => 'Casemiro',
            'username' => 'lobby',
            'phone' => '08' . mt_rand(100000000, 999999999),
            'password' => bcrypt('12345'),
            'image' => null,
            'regu' => 'Lobby X',
            'token_cookies' => null,
            'token_notif' => null,
            'id_wilayah' => 2,
            'id_role' => 9,
        ]);

        

        
        Role::create([
            'role' => 'Admin',
        ]);
        Role::create([
            'role' => 'Chief',
        ]);
        Role::create([
            'role' => 'Waka Chief',
        ]);
        Role::create([
            'role' => 'Danton',
        ]);
        Role::create([
            'role' => 'Dandru',
        ]);
        Role::create([
            'role' => 'Waka Dandru',
        ]);
        Role::create([
            'role' => 'Anggota',
        ]);
        Role::create([
            'role' => 'PKD',
        ]);
        Role::create([
            'role' => 'VIP',
        ]);
        Role::create([
            'role' => 'Non Shift',
        ]);
        Role::create([
            'role' => 'Admin Wilayah',
        ]);
        
        TitikAbsen::create([
            'id_wilayah' => 2,
            'lat' => '-6.3049306',
            'lng' => '106.8156999',
        ]);

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
