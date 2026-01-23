<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT), // Password: admin123
                'nama_lengkap' => 'Administrator Utama',
                'role'         => 'admin',
                'created_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'username'     => 'adila',
                'password'     => password_hash('adila123', PASSWORD_DEFAULT), // Password: adila123
                'nama_lengkap' => 'Staff Arsip',
                'role'         => 'staff',
                'created_at'   => date('Y-m-d H:i:s'),
            ]
        ];

        // Using Query Builder
        $this->db->table('users')->insertBatch($data);
    }
}