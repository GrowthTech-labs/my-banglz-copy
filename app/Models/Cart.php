<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    protected $fillable = [
        'type',
        'type_id',
        'user_id',
        'session_id',
        'qty',
        'variation_id',
        'recipient_email'
    ];

      public function product()
    {
        return $this->belongsTo(Product::class, 'type_id');
    }

    public function variation()
    {
        return $this->belongsTo(ProductVariation::class, 'variation_id');
    }

    public function bundle()
    {
        return $this->belongsTo(Bundle::class, 'type_id');
    }
}
