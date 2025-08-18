<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'invoice_date',
        'status',
        'client_name',
        'client_phone',
        'discount',
        'total',
        'net_total',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'datetime',
    ];


    /**
     * علاقة الفاتورة مع العناصر.
     */
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
