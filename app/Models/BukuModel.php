<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
    ];

    protected $useTimestamps = false;
    protected $validationRules = [
        'judul'        => [
            'rules' => 'required|string|min_length[1]',
            'label' => 'Judul Buku',
        ],
        'penulis'      => [
            'rules' => 'required|string|min_length[1]',
            'label' => 'Penulis',
        ],
        'penerbit'     => [
            'rules' => 'required|string|min_length[1]',
            'label' => 'Penerbit',
        ],
        'tahun_terbit' => [
            'rules' => 'required|integer|greater_than[1800]|less_than[2025]',
            'label' => 'Tahun Terbit',
        ],
    ];

    // Custom validation messages (Bahasa Indonesia)
    protected $validationMessages = [
        'judul' => [
            'required' => 'Judul buku wajib diisi.',
            'string'   => 'Judul buku harus berupa teks.',
            'min_length' => 'Judul buku wajib diisi.',
        ],
        'penulis' => [
            'required' => 'Nama penulis wajib diisi.',
            'string'   => 'Nama penulis harus berupa teks.',
            'min_length' => 'Nama penulis wajib diisi.',
        ],
        'penerbit' => [
            'required' => 'Nama penerbit wajib diisi.',
            'string'   => 'Nama penerbit harus berupa teks.',
            'min_length' => 'Nama penerbit wajib diisi.',
        ],
        'tahun_terbit' => [
            'required'     => 'Tahun terbit wajib diisi.',
            'integer'      => 'Tahun terbit harus berupa angka.',
            'greater_than' => 'Tahun terbit harus lebih besar dari 1800.',
            'less_than'    => 'Tahun terbit harus lebih kecil dari 2025 (maksimal 2024).',
        ],
    ];

    protected $skipValidation = false;
}
