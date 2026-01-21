<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Insert sample data
        DB::table('barangs')->insert([
            [
                'kode_barang' => 'BRG001',
                'nama_barang' => 'Laptop ASUS ROG',
                'kategori' => 'Elektronik',
                'jumlah' => 5,
                'satuan' => 'Unit',
                'harga' => 15000000,
                'keterangan' => 'Laptop gaming untuk kantor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG002',
                'nama_barang' => 'Mouse Logitech MX Master',
                'kategori' => 'Elektronik',
                'jumlah' => 20,
                'satuan' => 'Pcs',
                'harga' => 1200000,
                'keterangan' => 'Mouse wireless premium',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG003',
                'nama_barang' => 'Kertas A4',
                'kategori' => 'Alat Tulis',
                'jumlah' => 100,
                'satuan' => 'Box',
                'harga' => 45000,
                'keterangan' => 'Kertas HVS 80 gram',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG004',
                'nama_barang' => 'Meja Kantor',
                'kategori' => 'Furniture',
                'jumlah' => 10,
                'satuan' => 'Unit',
                'harga' => 2500000,
                'keterangan' => 'Meja kantor kayu jati',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_barang' => 'BRG005',
                'nama_barang' => 'Tinta Printer Epson',
                'kategori' => 'Elektronik',
                'jumlah' => 50,
                'satuan' => 'Pcs',
                'harga' => 85000,
                'keterangan' => 'Tinta original untuk printer Epson L3110',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('barangs')->whereIn('kode_barang', ['BRG001', 'BRG002', 'BRG003', 'BRG004', 'BRG005'])->delete();
    }
};
