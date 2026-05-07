<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    protected $fillable = [
        'Country',
        'Street_Address',
        'Apartment',
        'Suburb',
        'State',
        'Postcode',
        'Phone',
        'Email_address',
        'Notes',
        'quantity',
        'status',
        'Fk_palnt',
        'Fk_user',
    ];
}
