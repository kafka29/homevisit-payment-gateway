<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    public function handleCallback(Request $request)
    {
        // Konfigurasi Midtrans
        \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;
        \Midtrans\Config::$curlOptions  = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER     => [],
        ];

        try {
            // Ambil payload dari body JSON yang dikirim Midtrans
            $payload = $request->all();

            // Jika tidak ada data, kembalikan 200 OK (untuk test ping dari Midtrans)
            if (empty($payload) || empty($payload['order_id'])) {
                return response()->json(['message' => 'OK'], 200);
            }

            $order_id           = $payload['order_id'];
            $transaction_status = $payload['transaction_status'];
            $payment_type       = $payload['payment_type'] ?? '-';
            $fraud_status       = $payload['fraud_status'] ?? 'accept';
            $status_code        = $payload['status_code'];
            $gross_amount       = $payload['gross_amount'];

            // Validasi signature key agar tidak bisa dimanipulasi
            $server_key    = config('services.midtrans.server_key');
            $signature_key = hash('sha512', $order_id . $status_code . $gross_amount . $server_key);

            if ($signature_key !== $payload['signature_key']) {
                Log::warning('Midtrans Callback: Signature tidak valid', ['order_id' => $order_id]);
                return response()->json(['message' => 'Invalid signature'], 200);
            }

            Log::info('Midtrans Callback Received', [
                'order_id'           => $order_id,
                'transaction_status' => $transaction_status,
                'payment_type'       => $payment_type,
            ]);

            // Cari data pendaftaran berdasarkan order_id
            $pendaftaran = Pendaftaran::where('order_id', $order_id)->first();

            if (!$pendaftaran) {
                Log::warning('Midtrans Callback: Pendaftaran tidak ditemukan', ['order_id' => $order_id]);
                return response()->json(['message' => 'Order not found'], 200);
            }

            // Update status berdasarkan transaction_status dari Midtrans
            if ($transaction_status == 'capture') {
                if ($fraud_status == 'challenge') {
                    $pendaftaran->update(['status_pendaftaran' => 'pending']);
                } elseif ($fraud_status == 'accept') {
                    $pendaftaran->update(['status_pendaftaran' => 'approved']);
                }
            } elseif ($transaction_status == 'settlement') {
                $pendaftaran->update(['status_pendaftaran' => 'approved']);
            } elseif ($transaction_status == 'pending') {
                $pendaftaran->update(['status_pendaftaran' => 'pending']);
            } elseif (in_array($transaction_status, ['cancel', 'deny', 'expire'])) {
                // Reset snap_token agar user bisa generate ulang
                $pendaftaran->update([
                    'status_pendaftaran' => 'pending',
                    'snap_token'         => null,
                    'order_id'           => null,
                ]);
            } elseif ($transaction_status == 'refund') {
                $pendaftaran->update(['status_pendaftaran' => 'pending']);
            }

            Log::info('Midtrans Callback: Status diperbarui', [
                'order_id'           => $order_id,
                'transaction_status' => $transaction_status,
                'status_baru'        => $pendaftaran->fresh()->status_pendaftaran,
            ]);

            return response()->json(['message' => 'Callback handled successfully'], 200);

        } catch (\Exception $e) {
            Log::error('Midtrans Callback Error: ' . $e->getMessage());
            return response()->json(['message' => 'OK'], 200); // Tetap return 200 agar Midtrans tidak retry terus
        }
    }
}
