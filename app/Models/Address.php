<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory; 

    protected $fillable = [
        'user_id',
        'house_number',
        'street_name',
        'quartier',
        'commune',
        'prefecture',
        'landmark',
        'address_type',
        'building_type',
        'photo',
        'latitude',
        'longitude',
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
