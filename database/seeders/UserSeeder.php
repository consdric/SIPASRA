<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name'           => 'Bachtiar Rifai',
                'email'          => 'mahasiswa@sipasra.test',
                'nim'            => '2023435001',
                'study_program'  => 'Teknik Informatika',
                'phone_number'   => '081234567890',
                'password'       => Hash::make('password'),
                'role'           => 'Mahasiswa',
            ],
            [
                'name'           => 'Rezha Pramudia',
                'email'          => 'helpdesk@sipasra.test',
                'nip'            => '19880112001',
                'phone_number'   => '081234567891',
                'password'       => Hash::make('password'),
                'role'           => 'Helpdesk',
            ],
            [
                'name'           => 'Syahrul Ramadhan',
                'email'          => 'teknisi@sipasra.test',
                'nip'            => '122133144',
                'specialization' => 'Teknisi Elektrikal & AC',
                'phone_number'   => '081234567892',
                'password'       => Hash::make('password'),
                'role'           => 'Teknisi',
            ],
            [
                'name'           => 'Pimpinan Sarpras & Manajemen',
                'email'          => 'manajemen@sipasra.test',
                'nip'            => '197505101999031001',
                'phone_number'   => '081234567893',
                'password'       => Hash::make('password'),
                'role'           => 'Manajemen',
            ],
            [
                'name'           => 'Administrator Sistem',
                'email'          => 'admin@sipasra.test',
                'phone_number'   => '081234567899',
                'password'       => Hash::make('password'),
                'role'           => 'Administrator',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name'              => $userData['name'],
                    'nim'               => $userData['nim'] ?? null,
                    'nip'               => $userData['nip'] ?? null,
                    'study_program'     => $userData['study_program'] ?? null,
                    'specialization'    => $userData['specialization'] ?? null,
                    'phone_number'      => $userData['phone_number'] ?? null,
                    'password'          => $userData['password'],
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$userData['role']]);
        }
    }
}

