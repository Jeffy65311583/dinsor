<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Speaker extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'first_name',
        'last_name',
        'first_name_th',
        'last_name_th',
        'nickname',
        'nickname_th',
        'email',
        'phone',
        'bio',
        'topics',
        'experience_year',
        'education',
        'work_history',
        'work_experience',
        'portfolio',
        'social',
        'avatar',
        'cover',
        'category_id',
        'intro_video',
    ];

    protected $casts = [
        'social' => 'array',
        'education' => 'array',
        'work_history' => 'array',
        'work_experience' => 'array',
        'portfolio' => 'array',
    ];





    public function category()
    {
        return $this->belongsTo(SpeakerCategory::class, 'category_id');
    }

    public function sessions()
    {
        return $this->hasMany(SpeakerSession::class);
    }

    public function events()
    {
        return $this->hasMany(SpeakerEvent::class);
    }

    protected $appends = ['name', 'name_th'];

    public function getNameAttribute()
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getNameThAttribute()
    {
        return trim("{$this->first_name_th} {$this->last_name_th}");
    }
}
