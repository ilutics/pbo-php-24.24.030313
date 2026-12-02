<?php

use PHPUnit\Framework\TestCase;

class SiswaTest extends TestCase
{
    public function testNilaiValid(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(85);

        $this->assertSame(85, $siswa->getNilai());
    }

    public function testNilaiMaksimum(): void
    {
        $siswa = new Siswa();
        $siswa->setNilai(100);

        $this->assertSame(100, $siswa->getNilai());
    }

    public function testNilaiTidakValid(): void
    {
        $siswa = new Siswa();

        $this->expectException(
            NilaiTidakValidException::class
        );

        $siswa->setNilai(150);
    }
}