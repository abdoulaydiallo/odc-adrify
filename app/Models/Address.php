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
            if (!$address->share_code) {
                do {
                    $code = Str::upper(Str::random(8)); // 8 caractères alphanumériques
                } while (self::where('share_code', $code)->exists());

                $address->share_code = $code;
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
