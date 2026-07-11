<?php

namespace App\Models\Admin;

use App\Models\Preset\PresetStatus;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Author extends Authenticatable
{
    protected $primaryKey = 'author_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'author_id',
        'name',
        'email',
        'status_id',
        'created_by',
        'updated_by',
        'password',
        'last_login_at',
    ];
    protected $hidden = [
        'password',
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    public function status()
    {
        return $this->belongsTo(PresetStatus::class, 'status_id', 'status_id');
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'author_id', 'author_id');
    }
}
