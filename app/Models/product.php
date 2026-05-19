<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable = ['category_id' . 'product_name' .'price' . 'stock' . 'unit'];

    public function product()
    {
        return $this->belongsTo(categories::class);
    }

    public function transactiondetail()
    {
        return $this->hasMany(transactiondetail::class);
    }
}
    