<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HealthRecord;

class HealthRecordImage extends Model
{
    protected $fillable = ['health_record_id', 'image_path'];

    public function healthRecord()
    {
        return $this->belongsTo(HealthRecord::class);
    }
}