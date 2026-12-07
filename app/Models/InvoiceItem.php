<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['deskripsi', 'qty', 'harga', 'diskon'];

    protected function casts(): array
    {
        return ['qty' => 'integer', 'harga' => 'integer', 'diskon' => 'integer'];
    }

    public function adaDiskon(): bool
    {
        return $this->diskon > 0;
    }

    /** Harga per unit setelah potongan. */
    public function hargaAkhir(): int
    {
        return max(0, $this->harga - $this->diskon);
    }

    /** Persen potongan, dibulatkan, untuk label seperti "-17%". */
    public function persenDiskon(): int
    {
        return $this->harga > 0 ? (int) round($this->diskon / $this->harga * 100) : 0;
    }

    /** Subtotal sebelum diskon (harga coret x qty). */
    public function subtotalNormal(): int
    {
        return $this->qty * $this->harga;
    }

    public function subtotal(): int
    {
        return $this->qty * $this->hargaAkhir();
    }
}
