<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plants extends Model
{
    use HasFactory;
    protected $fillable = [
        'PlantName',
        'PlantPrice',
        'PlantDescription',
        'PlantFeatured',
        'PlantImage',
        'Fk_category'
        
    ];
}
