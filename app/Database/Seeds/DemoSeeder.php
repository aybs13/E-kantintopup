<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Demo data: php spark db:seed DemoSeeder
 *
 *   admin     / admin123
 *   mahasiswa / mahasiswa123  (saldo Rp50.000)
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        $users = $this->db->table('users');

        if ($users->where('username', 'admin')->countAllResults() === 0) {
            $users->insert([
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
                'nama'     => 'Admin Kantin',
                'saldo'    => 0,
            ]);
        }

        if ($users->where('username', 'mahasiswa')->countAllResults() === 0) {
            $users->insert([
                'username' => 'mahasiswa',
                'password' => password_hash('mahasiswa123', PASSWORD_DEFAULT),
                'role'     => 'mahasiswa',
                'nama'     => 'Mahasiswa Demo',
                'nim'      => '220000001',
                'saldo'    => 50000,
            ]);
        }

        $products = $this->db->table('products');

        if ($products->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $products->insertBatch([
                ['product_name' => 'Nasi Goreng',   'price' => 15000, 'image' => null, 'created_at' => $now, 'updated_at' => $now],
                ['product_name' => 'Mie Ayam',      'price' => 12000, 'image' => null, 'created_at' => $now, 'updated_at' => $now],
                ['product_name' => 'Es Teh Manis',  'price' => 4000,  'image' => null, 'created_at' => $now, 'updated_at' => $now],
                ['product_name' => 'Kopi Toraja',   'price' => 8000,  'image' => null, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
    }
}
