<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function step1()
    {
        return view('pendaftaran.step1');
    }

    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:12',
            'alamat' => 'required|string',
            'nik' => 'required|string|size:16|unique:pendaftarans,nik',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date|before:today',
            'permasalahan' => 'required|string',
            'tanggal_konsultasi' => 'required|date|after:today',
            'waktu_konsultasi' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'no_telepon.required' => 'No. Telepon wajib diisi',
            'no_telepon.max' => 'No. Telepon maksimal 12 karakter',
            'alamat.required' => 'Alamat wajib diisi',
            'nik.required' => 'NIK wajib diisi',
            'nik.size' => 'NIK harus 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
        ]);

        $pendaftaran = Pendaftaran::create([
            'nama' => $validated['nama'],
            'no_telepon' => $validated['no_telepon'],
            'alamat' => $validated['alamat'],
            'nik' => $validated['nik'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'status_pendaftaran' => 'pending',
            'permasalahan' => $validated['permasalahan'],
            'tanggal_konsultasi' => $validated['tanggal_konsultasi'],
            'waktu_konsultasi' => $validated['waktu_konsultasi'],
            'status_step' => 'step1',
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('pendaftaran.step2', $pendaftaran->id)
                        ->with('success', 'Data berhasil disimpan. Silakan lanjutkan ke tahap berikutnya.');
    }

    public function step2($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('pendaftaran.pilihdokter', compact('pendaftaran'));
    }

    public function storeStep2(Request $request, $id)
    {
         $validated = $request->validate([
             'dokter' => 'required|string|max:255',
         ]);
         
         $pendaftaran = Pendaftaran::findOrFail($id);
         $pendaftaran->update([
            'dokter' => $validated['dokter'],
            'status_step' => 'step2',
         ]);

        return redirect()->route('pendaftaran.step3', $id)
                        ->with('success', 'Jadwal berhasil dipilih.');
    }

    public function step3($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('pendaftaran.pembayaran', compact('pendaftaran'));
    }

    public function storeStep3(Request $request, $id)
    {
        $validated = $request->validate([
            'pembayaran' => 'required|string',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);

        $harga = 0;
        if ($validated['pembayaran'] === 'Area Pabuaran') {
            $harga = 50000;
        } elseif ($validated['pembayaran'] === 'Diluar Pabuaran Batas 5km') {
            $harga = 80000;
        } elseif ($validated['pembayaran'] === 'Melebihi 5km') {
            $harga = 100000;
        }

        if ($harga == 0) {
            return back()->withErrors(['pembayaran' => 'Area tidak valid.']);
        }

        $order_id = 'HV-' . time() . '-' . $pendaftaran->id;

        // Set Midtrans Configuration
        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
        
        // Bypass SSL verification for local development (Laragon/XAMPP)
        \Midtrans\Config::$curlOptions = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER => [],
        ];

        $params = [
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => $harga,
            ],
            'customer_details' => [
                'first_name' => $pendaftaran->nama,
                'phone' => $pendaftaran->no_telepon,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            $pendaftaran->update([
                'pembayaran' => $validated['pembayaran'],
                'total_harga' => $harga,
                'order_id' => $order_id,
                'snap_token' => $snapToken,
                'status_step' => 'step3',
            ]);

            return redirect()->route('pendaftaran.step3', $id)->with('success', 'Silakan selesaikan pembayaran Anda.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Midtrans Error: ' . $e->getMessage());
            return back()->withErrors(['pembayaran' => 'Gagal membuat token pembayaran.']);
        }
    }

    // Tampilkan form step 4
    public function step4($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('pendaftaran.dokumen', compact('pendaftaran'));
    }

    // Proses step 4 (upload dokumen)
    public function storeStep4(Request $request, $id)
    {
        $validated = $request->validate([
            // 'dokumen_ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            // 'dokumen_pendukung' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);

        // // Upload dokumen KTP
        // if ($request->hasFile('dokumen_ktp')) {
        //     $ktpPath = $request->file('dokumen_ktp')->store('dokumen/ktp', 'public');
        //     $pendaftaran->dokumen_ktp = $ktpPath;
        // }

        // // Upload dokumen pendukung (opsional)
        // if ($request->hasFile('dokumen_pendukung')) {
        //     $pendukungPath = $request->file('dokumen_pendukung')->store('dokumen/pendukung', 'public');
        //     $pendaftaran->dokumen_pendukung = $pendukungPath;
        // }

        $pendaftaran->update([
            'status_step' => 'selesai',
            'status_pendaftaran' => 'pending'
        ]);

        return redirect()->route('pendaftaran.sukses', $id)
                        ->with('success', 'Pendaftaran berhasil! Data Anda sedang diproses.');
    }

    // Halaman sukses
    public function sukses($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('pendaftaran.sukses', compact('pendaftaran'));
    }

    // List semua pendaftaran (untuk admin)
    public function index()
    {
        $pendaftarans = Pendaftaran::latest()->paginate(10);
        return view('pendaftaran.form', compact('pendaftarans'));
    }

    // Detail pendaftaran
    public function show($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        return view('pendaftaran.show', compact('pendaftaran'));
    }

    public function history()
    {
        $pendaftarans = Pendaftaran::where('user_id', auth()->id())->latest()->paginate(10);
        return view('pendaftaran.history', compact('pendaftarans'));
    }
}