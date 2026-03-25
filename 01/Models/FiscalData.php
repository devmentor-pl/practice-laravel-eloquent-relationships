<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FiscalData extends Model
{
    /** @use HasFactory<\Database\Factories\FiscalDataFactory> */
    use HasFactory;

    protected $table = 'fiscal_data';
    protected $fillable = ['invoice_id', 'receipt_number', 'fiscal_hash'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
