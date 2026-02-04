<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use NotificationChannels\WebPush\HasPushSubscriptions;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasPushSubscriptions;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'status',
        'team_id',
        'department_id',
        'phone',
        'location',
        'bio',
        'avatar',
        'theme_preference',
        'font_preference',
        'locale',
        'email_verified_at',
    ];

    /**
     * Get user's department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    /**
     * Get collections shared with this user.
     */
    public function sharedCollections()
    {
        return $this->belongsToMany(Collection::class, 'collection_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get user's team.
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Check if user has admin status.
     */
    public function isAdmin(): bool
    {
        return strtolower($this->status ?? '') === 'admin' || strtolower($this->role ?? '') === 'admin';
    }

    /**
     * Check if user is a team lead.
     */
    public function isLead(): bool
    {
        return $this->status === 'lead';
    }

    /**
     * Check if user is a regular member.
     */
    public function isMember(): bool
    {
        return $this->status === 'member';
    }

    /**
     * Check if user can create collections.
     * Admin and Lead can create, Member cannot.
     */
    public function canCreateCollection(): bool
    {
        return $this->isAdmin() || $this->isLead();
    }
}
