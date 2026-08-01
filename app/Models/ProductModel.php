<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['name', 'price', 'stock', 'category', 'image'];
    protected $useTimestamps    = true;

    // Aturan Validasi 
    protected $validationRules = [
        'name'     => 'required|min_length[3]|max_length[150]',
        'price'    => 'required|numeric|greater_than[0]',
        'stock'    => 'required|is_natural',
        'category' => 'required',
        'image'    => 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]'
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Nama produk wajib diisi.',
            'min_length' => 'Nama produk minimal 3 karakter.'
        ],
        'price' => [
            'required' => 'Harga wajib diisi.'
        ],
        'stock' => [
            'required' => 'Stok Produk wajib diisi.'
        ],
        'category' => [
            'required' => 'Kategori wajib diisi.'
        ],
        'image' => [
            'max_size' => 'Ukuran gambar maksimal adalah 2MB.',
            'is_image' => 'File yang diupload harus berupa gambar.',
            'mime_in'  => 'Format gambar harus JPG, JPEG, atau PNG.'
        ]
    ];
}
