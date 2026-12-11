<?php

namespace App\Models;

use CodeIgniter\Model;

class TopupModel extends Model
{
    protected $table         = 'topups';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'amount', 'status', 'transaction_id', 'created_at'];

    public function historyFor(int $userId, int $limit = 10): array
    {
        return $this->where('user_id', $userId)->orderBy('id', 'DESC')->findAll($limit);
    }
}
