<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['book_id', 'jumlah', 'total_harga'];

    public function book()
    {
        return $this->belongsTo(Books::class);
    }
}