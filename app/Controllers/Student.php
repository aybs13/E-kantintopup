<?php

namespace App\Controllers;

use App\Libraries\Wallet;
use App\Models\ProductModel;
use App\Models\TopupModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class Student extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $user   = (new UserModel())->find($userId);

        if ($user === null) {
            session()->destroy();

            return redirect()->to('/');
        }

        return view('student/dashboard', [
            'title'        => 'Kantin',
            'user'         => $user,
            'products'     => (new ProductModel())->orderBy('product_name')->findAll(),
            'transactions' => (new TransactionModel())->historyFor($userId),
            'topups'       => (new TopupModel())->historyFor($userId, 5),
        ]);
    }

    public function buy(int $productId)
    {
        $product = (new ProductModel())->find($productId);

        if ($product === null) {
            return redirect()->to('kantin')->with('error', 'Produk tidak ditemukan.');
        }

        $quantity = (int) $this->request->getPost('quantity');

        if ($quantity < 1 || $quantity > 20) {
            return redirect()->to('kantin')->with('error', 'Jumlah harus antara 1 dan 20.');
        }

        $id = (new Wallet())->purchase((int) session()->get('user_id'), $product, $quantity);

        if ($id === null) {
            return redirect()->to('kantin')->with('error', 'Saldo tidak mencukupi untuk ' . $quantity . '× ' . $product['product_name'] . '.');
        }

        return redirect()->to('receipt/' . $id)->with('message', 'Pembelian berhasil.');
    }

    public function receipt(int $id)
    {
        $transaction = (new TransactionModel())
            ->select('transactions.*, products.product_name, products.price')
            ->join('products', 'products.id = transactions.product_id', 'left')
            ->where('transactions.id', $id)
            ->where('transactions.user_id', (int) session()->get('user_id'))
            ->first();

        if ($transaction === null) {
            return redirect()->to('kantin')->with('error', 'Struk tidak ditemukan.');
        }

        return view('student/receipt', [
            'title'       => 'Struk #' . $transaction['id'],
            'transaction' => $transaction,
        ]);
    }
}
