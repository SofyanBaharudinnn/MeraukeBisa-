<?php

namespace App\Models;

use CodeIgniter\Model;

class PlaceModel extends Model
{
   protected $table = 'places';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['user_id', 'nama_tempat', 'kategori', 'deskripsi', 'alamat', 'gambar'];
    protected $useTimestamps = true; // Otomatis mengisi created_at dan updated_at
}
