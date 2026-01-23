<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterData extends Migration
{
    public function up()
    {
        // 1. Tabel Kategori (Jenis Surat)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_kategori' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'kode_warna' => ['type' => 'VARCHAR', 'constraint' => '20', 'default' => 'primary'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('master_kategori');

        // 2. Tabel Lokasi (Rak Arsip)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_lokasi' => ['type' => 'VARCHAR', 'constraint' => '100'],
            'keterangan' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('master_lokasi');
        
        // Isi data awal (Seeding langsung di sini biar cepat)
        $db = \Config\Database::connect();
        $db->table('master_kategori')->insertBatch([
            ['nama_kategori' => 'Surat Masuk', 'kode_warna' => 'success', 'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Surat Keluar', 'kode_warna' => 'danger', 'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'SK / Keputusan', 'kode_warna' => 'primary', 'created_at' => date('Y-m-d H:i:s')],
        ]);
        $db->table('master_lokasi')->insertBatch([
            ['nama_lokasi' => 'Lemari A - Rak 1', 'keterangan' => 'Arsip Tahun 2025', 'created_at' => date('Y-m-d H:i:s')],
            ['nama_lokasi' => 'Gudang B', 'keterangan' => 'Arsip Lama', 'created_at' => date('Y-m-d H:i:s')],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('master_kategori');
        $this->forge->dropTable('master_lokasi');
    }
}