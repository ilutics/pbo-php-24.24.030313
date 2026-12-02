<?php

namespace App\Services;

use App\Models\Buku;
use App\Models\Anggota;

class Peminjaman
{
    public function pinjam(Buku $buku, Anggota $anggota): string
    {
        return "{$anggota->nama} meminjam buku {$buku->judul}.";
    }
}
