<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Every change to a student's balance goes through here.
 *
 * Both operations run as one database transaction with a conditional UPDATE,
 * so two requests at the same moment cannot spend the same money twice, and a
 * top-up is credited exactly once no matter how often its status is checked.
 */
class Wallet
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    /**
     * Charges the student for a product. Returns the new transaction id,
     * or null when the balance is too low.
     */
    public function purchase(int $userId, array $product, int $quantity): ?int
    {
        $total = (int) $product['price'] * $quantity;

        $this->db->transBegin();

        $this->db->table('users')
            ->set('saldo', 'saldo - ' . $total, false)
            ->where('id', $userId)
            ->where('saldo >=', $total)
            ->update();

        if ($this->db->affectedRows() !== 1) {
            $this->db->transRollback();

            return null;
        }

        $this->db->table('transactions')->insert([
            'user_id'     => $userId,
            'product_id'  => (int) $product['id'],
            'quantity'    => $quantity,
            'total_price' => $total,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        $id = (int) $this->db->insertID();

        if ($this->db->transStatus() === false || $id === 0) {
            $this->db->transRollback();

            return null;
        }

        $this->db->transCommit();

        return $id;
    }

    /**
     * Marks a pending top-up as paid and adds it to the balance.
     * Returns true only for the call that actually credited the money.
     */
    public function creditTopup(string $orderId): bool
    {
        $topup = $this->db->table('topups')->where('transaction_id', $orderId)->get()->getRowArray();

        if ($topup === null) {
            return false;
        }

        $this->db->transBegin();

        $this->db->table('topups')
            ->set('status', 'success')
            ->where('transaction_id', $orderId)
            ->where('status', 'pending')
            ->update();

        if ($this->db->affectedRows() !== 1) {
            // Already credited (or failed/expired): nothing to do.
            $this->db->transRollback();

            return false;
        }

        $this->db->table('users')
            ->set('saldo', 'saldo + ' . (int) $topup['amount'], false)
            ->where('id', (int) $topup['user_id'])
            ->update();

        if ($this->db->transStatus() === false || $this->db->affectedRows() !== 1) {
            $this->db->transRollback();

            return false;
        }

        $this->db->transCommit();

        return true;
    }

    /** Marks a pending top-up as failed (expired, denied, cancelled). */
    public function failTopup(string $orderId, string $status = 'failed'): void
    {
        $this->db->table('topups')
            ->set('status', $status)
            ->where('transaction_id', $orderId)
            ->where('status', 'pending')
            ->update();
    }
}
