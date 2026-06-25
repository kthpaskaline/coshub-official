<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Transaction extends Model
{
    // Nama tabel/koleksi di database
    protected $table = 'transactions';

    // Daftar field yang diizinkan untuk diisi massal (Mass Assignment)
    protected $fillable = [
        'order_id',
        'user_id',
        'costume_id',
        
        // Data Diri & Pengiriman (Sesuai form)
        'cosplayer_name',
        'shipping_address',
        
        // File Uploads (Path disimpan di sini)
        'ktp_image',
        'selfie_ktp_image',
        
        // Logika Kurir & COD
        'cod_mode',
        'courier', // Akan menyimpan array: name, service, fee, is_cod
        
        // Durasi & Biaya
        'rental_duration', // Array: start, end, return
        'billing',         // Array: rental_fee, shipping_fee, total
        
        // Pembayaran
        'payment_method',
        'payment_status',
        'payment_proof'
    ];

    /**
     * Casting field untuk mempermudah penanganan data array di MongoDB
     */
    protected $casts = [
        'shipping_address' => 'array',
        'courier'          => 'array',
        'rental_duration'  => 'array',
        'billing'          => 'array',
        'cod_mode'         => 'boolean',
    ];
}