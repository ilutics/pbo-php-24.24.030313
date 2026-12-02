<?php

use PHPUnit\Framework\TestCase;

class RekeningTest extends TestCase
{
    public function testPenarikanBerhasil(): void
    {
        $rekening = new Rekening(100000);
        $rekening->tarik(40000);

        $this->assertSame(
            60000.0,
            $rekening->getSaldo()
        );
    }

    public function testSaldoTidakCukup(): void
    {
        $rekening = new Rekening(100000);

        $this->expectException(
            SaldoTidakCukupException::class
        );

        $rekening->tarik(150000);
    }
}