<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreativeAsset extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(CreativeCategory::class, 'category_id');
    }
}