<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterModel extends Model
{
    protected $useTimestamps = true;
    protected $allowedFields = ['nama_kategori', 'kode_warna', 'nama_lokasi', 'keterangan'];

    // Trik satu model untuk dua tabel
    public function setTabel($jenis) {
        if ($jenis == 'lokasi') {
            $this->setTable('master_lokasi');
        } else {
            $this->setTable('master_kategori');
        }
        return $this;
    }
}