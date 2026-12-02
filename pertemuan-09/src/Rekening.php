<?php

class Rekening
{
    private float $saldo;

    public function __construct(float $saldo)
    {
        $this->saldo = $saldo;
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException(
                "Jumlah penarikan harus lebih dari nol."
            );
        }

        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException(
                "Saldo tidak mencukupi."
            );
        }

        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}