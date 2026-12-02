<?php

require __DIR__ . '/vendor/autoload.php';

use App\Models\Buku;
use App\Models\Anggota;
use App\Services\Peminjaman;

$buku = new Buku("Pemrograman Berorientasi Objek");
$anggota = new Anggota("William Hans Permana");

$buku->touch();
$anggota->touch();

echo "DATA BUKU\n";
echo "Judul: " . $buku->judul . "\n";
echo "Created At: " . $buku->getCreatedAt() . "\n";

echo "\nDATA ANGGOTA\n";
echo "Nama: " . $anggota->nama . "\n";
echo "Created At: " . $anggota->getCreatedAt() . "\n";

$peminjaman = new Peminjaman();

echo "\nDATA PEMINJAMAN\n";
echo $peminjaman->pinjam($buku, $anggota) . "\n";
