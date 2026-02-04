<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreativeCategory extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function assets()
    {
        return $this->hasMany(CreativeAsset::class, 'category_id');
    }

    public function parent()
    {
        return $this->belongsTo(CreativeCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(CreativeCategory::class, 'parent_id');
    }
}