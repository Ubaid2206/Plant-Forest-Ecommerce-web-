<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessory extends Model
{
    use HasFactory;
    protected $fillable = [
        'acessories_name',
        'acessories_price',
        'acessories_img',
        'acessories_description',
        'acessories_featured',
        
    ];
}
