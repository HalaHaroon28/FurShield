<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\HealthRecord;

class Pet extends Model
{
    use HasFactory;
    
    protected $table = 'pets';
    
    protected $fillable = [
        'name',
        'age',
        'species',
        'breed',
        'image',
        'health_status',
        'adoption_status',
        'description',
        'user_id'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class);
    }
}