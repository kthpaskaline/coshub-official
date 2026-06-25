<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Costume;

class TransactionController extends Controller
{
    public function create(Request $request)
    {
        $costume_id = $request->query('costume_id');
        // Tangkap tanggal dari URL
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        // Jika tidak ada ID, balik ke home
        if (!$costume_id) return redirect()->route('customer.home');
        
        // return view('transactions.create', compact('costume_id', 'startDate', 'endDate'));
        // 1. CARI KOSTUM BERDASARKAN ID
        $costume = Costume::findOrFail($costume_id);
        return view('transactions.create', compact('costume_id', 'costume', 'startDate', 'endDate'));

    }

    public function store(Request $request)
    {
        $user = auth()->user();
    
        // Validasi tambahan agar tidak bisa booking kalau belum isi data
        if (empty($user->phone) || empty($user->address)) {
            return back()->withErrors(['message' => 'Mohon lengkapi Profil (Alamat & No HP) sebelum melakukan booking!']);
        }
        
        // Validasi data
        $request->validate([
            'costume_id'       => 'required',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date',
            'costume_id'       => 'required',
            'cosplayer_name'   => 'required|string',
            'shipping_address' => 'required|string',
            'ktp_image'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'selfie_ktp_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'payment_method'   => 'required',
        ]);

        // Upload File
        $ktpPath = $request->file('ktp_image')->store('uploads/ktp', 'public');
        $selfiePath = $request->file('selfie_ktp_image')->store('uploads/selfie', 'public');

        // Logic
        $orderId = 'KSK-' . strtoupper(Str::random(5)) . '-' . date('Ymd');
        $isCod = $request->has('cod_mode');
        $totalPayment = 202000; // Biaya tetap sesuai desain

        // Simpan ke MongoDB
        $transaction = Transaction::create([
            'order_id'         => $orderId,
            'user_id'          => Auth::id() ?? 'guest_user_id',
            'costume_id'       => $request->costume_id,
            'start_date'       => $request->start_date,
            'end_date'         => $request->end_date,
            'cosplayer_name'   => $request->cosplayer_name,
            'shipping_address' => [
                'address' => $request->shipping_address,
                'ktp'     => $ktpPath,
                'selfie'  => $selfiePath
            ],
            'courier' => [
                'name' => $isCod ? 'COD' : $request->courier,
                'service' => $isCod ? 'Jemput Langsung' : $request->service
            ],
            'payment_method'   => $request->payment_method,
            'payment_status'   => 'pending',
            'billing'          => ['total' => $totalPayment]
        ]);

        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('bukti_bayar')) {
            $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }
        }
    
}