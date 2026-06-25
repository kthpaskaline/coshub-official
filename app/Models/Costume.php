<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Costume extends Model // <-- Namanya harus Costume
{
    protected $connection = 'mongodb';
    protected $collection = 'costumes';

    protected $fillable = [
        'name', 'fandom', 'brand', 'price', 'duration_days',
        'description', 'gender', 'sizes', 'status', 'grade',
        'shipping_methods', 'dimensions', 'addons', 'images', 'maintenance_notes',
        'size_chart'
    ];

    protected $attributes = [
        'fandom' => 'Unknown',
        'status' => 'Ready',
        'grade'  => 'SR',
        'sizes'  => ['S', 'M', 'L'],
        'gender' => 'unisex',
        'duration_days' => 3,
        'brand' => 'Generic', // Default sewa 3 hari
        'size_chart' => [],
    ];
    // Casting memastikan data array dari form admin tersimpan rapi sebagai JSON di Mongo
    protected $casts = [
        'sizes' => 'array',             // Contoh: ['S', 'M', 'XL']
        'shipping_methods' => 'array',  // Contoh: ['GOJEK', 'J&T', 'COD']
        'dimensions' => 'array',        // Contoh: ['panjang' => 30, 'berat' => 1.5]
        'addons' => 'array',            // Kumpulan item tambahan beserta harganya
        'images' => 'array',            // Kumpulan url/path foto dari galeri
        'maintenance_notes' => 'array',  // Catatan laundry/rusak dari dashboard toko
        // 'size_chart' => 'array',
    ];
}