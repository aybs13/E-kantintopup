<?php

namespace App\Controllers;

use App\Libraries\Wallet;
use App\Models\TopupModel;
use App\Models\UserModel;
use Config\Midtrans as MidtransConfig;
use Midtrans\Config as Midtrans;
use Midtrans\Snap;
use Midtrans\Transaction;
use Throwable;

class Topup extends BaseController
{
    private const MIN = 10000;
    private const MAX = 1000000;

    private MidtransConfig $midtrans;

    public function __construct()
    {
        $this->midtrans = config(MidtransConfig::class);

        Midtrans::$serverKey    = $this->midtrans->serverKey;
        Midtrans::$isProduction = $this->midtrans->isProduction;
        Midtrans::$isSanitized  = $this->midtrans->isSanitized;
        Midtrans::$is3ds        = $this->midtrans->is3ds;
    }

    public function index()
    {
        return view('topup/form', [
            'title'   => 'Isi Saldo',
            'user'    => (new UserModel())->find((int) session()->get('user_id')),
            'min'     => self::MIN,
            'max'     => self::MAX,
            'presets' => [20000, 50000, 100000, 200000],
        ]);
    }

    public function create()
    {
        $rules = ['amount' => 'required|is_natural_no_zero|greater_than_equal_to[' . self::MIN . ']|less_than_equal_to[' . self::MAX . ']'];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('error', 'Nominal harus antara ' . rupiah(self::MIN) . ' dan ' . rupiah(self::MAX) . '.');
        }

        if ($this->midtrans->serverKey === '' || $this->midtrans->clientKey === '') {
            return redirect()->back()->with('error', 'Kunci Midtrans belum diisi di file .env.');
        }

        $userId  = (int) session()->get('user_id');
        $user    = (new UserModel())->find($userId);
        $amount  = (int) $this->request->getPost('amount');
        $orderId = 'EK-' . $userId . '-' . time() . '-' . bin2hex(random_bytes(3));

        try {
            $snapToken = Snap::getSnapToken([
                'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $amount],
                'item_details'        => [['id' => 'TOPUP', 'price' => $amount, 'quantity' => 1, 'name' => 'Top-up saldo E-Kantin']],
                'customer_details'    => ['first_name' => $user['nama'] ?: $user['username']],
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Midtrans Snap error: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Gagal menghubungi Midtrans. Coba lagi sebentar lagi.');
        }

        (new TopupModel())->insert([
            'user_id'        => $userId,
            'amount'         => $amount,
            'status'         => 'pending',
            'transaction_id' => $orderId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return view('topup/pay', [
            'title'     => 'Bayar Top-up',
            'snapToken' => $snapToken,
            'orderId'   => $orderId,
            'amount'    => $amount,
            'snapJs'    => $this->midtrans->snapJsUrl(),
            'clientKey' => $this->midtrans->clientKey,
        ]);
    }

    /** Called after the Snap popup closes: asks Midtrans for the real status. */
    public function status(string $orderId)
    {
        $topup = (new TopupModel())
            ->where('transaction_id', $orderId)
            ->where('user_id', (int) session()->get('user_id'))
            ->first();

        if ($topup === null) {
            return redirect()->to('kantin')->with('error', 'Transaksi top-up tidak ditemukan.');
        }

        if ($topup['status'] !== 'pending') {
            return redirect()->to('kantin')->with('message', 'Status top-up: ' . $topup['status'] . '.');
        }

        try {
            $status = Transaction::status($orderId);
        } catch (Throwable $e) {
            return redirect()->to('kantin')->with('message', 'Pembayaran belum tercatat di Midtrans. Status akan diperbarui otomatis.');
        }

        return redirect()->to('kantin')->with(...$this->apply($topup, (array) $status));
    }

    /**
     * Midtrans HTTP notification. Set its URL in the Midtrans dashboard to
     * https://<your-site>/topup/notify. The signature proves it came from Midtrans.
     */
    public function notify()
    {
        $body = $this->request->getJSON(true) ?? [];

        $expected = hash('sha512', ($body['order_id'] ?? '') . ($body['status_code'] ?? '') . ($body['gross_amount'] ?? '') . $this->midtrans->serverKey);

        if ($this->midtrans->serverKey === '' || ! hash_equals($expected, (string) ($body['signature_key'] ?? ''))) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'invalid signature']);
        }

        $topup = (new TopupModel())->where('transaction_id', (string) $body['order_id'])->first();

        if ($topup !== null) {
            $this->apply($topup, $body);
        }

        return $this->response->setJSON(['message' => 'ok']);
    }

    /** @return array{0: string, 1: string} flash key and message */
    private function apply(array $topup, array $status): array
    {
        $state  = $status['transaction_status'] ?? '';
        $fraud  = $status['fraud_status'] ?? 'accept';
        $amount = (int) round((float) ($status['gross_amount'] ?? 0));
        $wallet = new Wallet();

        if ($amount !== (int) $topup['amount']) {
            log_message('error', 'Top-up amount mismatch for ' . $topup['transaction_id']);

            return ['error', 'Nominal pembayaran tidak sesuai. Hubungi admin.'];
        }

        if ($state === 'settlement' || ($state === 'capture' && $fraud === 'accept')) {
            $wallet->creditTopup($topup['transaction_id']);

            return ['message', 'Top-up ' . rupiah($topup['amount']) . ' berhasil masuk ke saldo.'];
        }

        if (in_array($state, ['expire', 'cancel', 'deny', 'failure'], true)) {
            $wallet->failTopup($topup['transaction_id'], $state === 'expire' ? 'expired' : 'failed');

            return ['error', 'Top-up tidak berhasil (status: ' . $state . ').'];
        }

        return ['message', 'Pembayaran masih menunggu. Saldo bertambah otomatis setelah dibayar.'];
    }
}
