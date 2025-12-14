<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id',
        'pet_owner_id',
        'pet_name',
        'shelter_id',
        'shelter_email',
        'reason',
        'status',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function shelter()
    {
        return $this->belongsTo(User::class, 'shelter_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'pet_owner_id');
    }
}
