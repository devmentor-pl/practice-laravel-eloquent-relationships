<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceItemFactory> */
    use HasFactory;

    protected $fillable = ['description', 'quantity', 'unit_price', 'vat_rate'];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}