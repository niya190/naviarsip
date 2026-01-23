<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\ArsipNavigasi;
use App\Models\NotaDinas;
use App\Models\PerlengkapanNavigasi;

class Home extends BaseController
{
    public function index()
    {
        // 1. Panggil semua model
        $userModel = new User();
        $arsipModel = new ArsipNavigasi();
        $notaModel = new NotaDinas();
        $alatModel = new PerlengkapanNavigasi();

        // 2. Hitung jumlah data (Realtime dari database)
        $data = [
            'title' => 'Dashboard',
            'total_user'  => $userModel->countAllResults(),
            'total_arsip' => $arsipModel->countAllResults(),
            'total_nota'  => $notaModel->countAllResults(),
            'total_alat'  => $alatModel->countAllResults(),
            
            // Contoh data grafik (bisa dikembangkan nanti)
            'recent_activities' => [
                ['time' => '09:00', 'text' => 'Login berhasil'],
                ['time' => 'Yesterday', 'text' => 'Backup database otomatis'],
            ]
        ];

        return view('dashboard', $data);
    }
}