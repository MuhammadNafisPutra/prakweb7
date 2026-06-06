<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'username' => 'admin',
            'email'    => 'admin@buku.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
        ];

        $this->db->table('user')->insert($data);
    }
}