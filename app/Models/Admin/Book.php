<?php

namespace App\Models\Admin;

use App\Models\Preset\PresetStatus;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $primaryKey = 'book_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'book_id',
        'author_id',
        'title',
        'isbn',
        'publication_year',
        'status_id',
        'created_by',
        'updated_by',
    ];

    public function status()
    {
        return $this->belongsTo(PresetStatus::class, 'status_id', 'status_id');
    }

    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id', 'author_id');
    }
}
