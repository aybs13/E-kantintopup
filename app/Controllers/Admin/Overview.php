<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\TopupModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class Overview extends BaseController
{
    public function index()
    {
        $tx    = new TransactionModel();
        $today = date('Y-m-d');

        $stats = [
            'sales_today' => (int) ($tx->selectSum('total_price')->where('created_at >=', $today . ' 00:00:00')->first()['total_price'] ?? 0),
            'orders_today' => $tx->where('created_at >=', $today . ' 00:00:00')->countAllResults(),
            'students'    => (new UserModel())->where('role', 'mahasiswa')->countAllResults(),
            'balance'     => (int) ((new UserModel())->selectSum('saldo')->where('role', 'mahasiswa')->first()['saldo'] ?? 0),
            'topups'      => (int) ((new TopupModel())->selectSum('amount')->where('status', 'success')->first()['amount'] ?? 0),
        ];

        return view('admin/dashboard', [
            'title'    => 'Admin',
            'stats'    => $stats,
            'products' => (new ProductModel())->orderBy('product_name')->findAll(),
            'users'    => (new UserModel())->listForAdmin(),
            'latest'   => (new TransactionModel())->latest(8),
        ]);
    }
}
