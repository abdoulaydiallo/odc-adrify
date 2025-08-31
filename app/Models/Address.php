<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
        'validated_status',
        'validated_at',
    ];

    // -------------------------
    // Génération automatique du share_code
    // -------------------------
    protected static function booted()
    {
        static::creating(function ($address) {
            if (empty($address->adrify_code)) {
                $address->adrify_code = \App\Services\AdrifyCodeGenerator::generate();
            }
        });
    }


    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }
}
