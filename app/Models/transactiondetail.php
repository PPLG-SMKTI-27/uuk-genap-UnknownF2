<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transactiondetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal'
    ];

    public function transactiondetail()
    {
        return $this->belongsTo(transaction::class);
    }

    public function product()
    {
        return $this->belongsTo(product::class);
    }
}
