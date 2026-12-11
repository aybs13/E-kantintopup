<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Same columns as the original database, so an existing E-Kantin database
 * keeps working. Tables are only created when they do not exist yet.
 */
class CreateEkantinTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'       => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'username' => ['type' => 'VARCHAR', 'constraint' => 50],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'mahasiswa'],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'nim'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'saldo'    => ['type' => 'BIGINT', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('users', true);

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'price'        => ['type' => 'INT', 'unsigned' => true],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('products', true);

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'unsigned' => true],
            'product_id'  => ['type' => 'INT', 'unsigned' => true],
            'quantity'    => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'total_price' => ['type' => 'BIGINT'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->createTable('transactions', true);

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'        => ['type' => 'INT', 'unsigned' => true],
            'amount'         => ['type' => 'BIGINT'],
            'status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'transaction_id' => ['type' => 'VARCHAR', 'constraint' => 64],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('transaction_id');
        $this->forge->addKey('user_id');
        $this->forge->createTable('topups', true);
    }

    public function down()
    {
        $this->forge->dropTable('topups', true);
        $this->forge->dropTable('transactions', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('users', true);
    }
}
