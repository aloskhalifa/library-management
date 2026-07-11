<?php

namespace App\Models\Preset;

use Illuminate\Database\Eloquent\Model;

class PresetStatus extends Model
{
    protected $primaryKey = 'status_id'; 
    protected $fillable = ['status_name'];
}
