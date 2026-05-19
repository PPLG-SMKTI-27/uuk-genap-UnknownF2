<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = ['category_name' . 'description'];

    public function categories()
    {
        return $this->hasMany(product::class);
    }
}
