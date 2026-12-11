<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transactions';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'product_id', 'total_price', 'quantity', 'created_at'];

    public function historyFor(int $userId, int $limit = 20): array
    {
        return $this->select('transactions.*, products.product_name')
            ->join('products', 'products.id = transactions.product_id', 'left')
            ->where('transactions.user_id', $userId)
            ->orderBy('transactions.id', 'DESC')
            ->findAll($limit);
    }

    public function latest(int $limit = 10): array
    {
        return $this->select('transactions.*, products.product_name, users.username, users.nama')
            ->join('products', 'products.id = transactions.product_id', 'left')
            ->join('users', 'users.id = transactions.user_id', 'left')
            ->orderBy('transactions.id', 'DESC')
            ->findAll($limit);
    }
}
