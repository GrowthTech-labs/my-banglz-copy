<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSetting extends Model
{
    use HasFactory;


     protected $fillable = [
        'image',
        'images',
        'heading',
        'sub_heading',
        'description',
        'page_name,'
    ];

    protected $casts = [
        'images' => 'array', // decode/encode JSON automatically
    ];
}