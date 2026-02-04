<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Collection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'icon',
        'color',
        'icon_type',
        'is_public',
        'is_pinned',
        'parent_id',
        'is_archived',
        'share_token',
        'created_by',
        'updated_by',
        'archive_category_id',
    ];

    public function archiveCategory()
    {
        return $this->belongsTo(ArchiveCategory::class, 'archive_category_id');
    }

    protected $casts = [
        'is_archived' => 'boolean',
        'is_pinned' => 'boolean',
    ];

    /**
     * Get the parent collection.
     */
    public function parent()
    {
        return $this->belongsTo(Collection::class, 'parent_id');
    }

    /**
     * Get the child collections.
     */
    public function children()
    {
        return $this->hasMany(Collection::class, 'parent_id')
            ->where('is_archived', false)
            ->orderBy('name');
    }

    /**
     * Get all documents in this collection.
     */
    public function documents()
    {
        return $this->hasMany(Document::class)
            ->whereNull('parent_id')
            ->where('is_archived', false)
            ->orderBy('title');
    }

    /**
     * Get all documents including nested.
     */
    public function allDocuments()
    {
        return $this->hasMany(Document::class)->where('is_archived', false);
    }

    /**
     * Generate a share token.
     */
    public function generateShareToken()
    {
        $this->share_token = Str::random(32);
        $this->save();
        return $this->share_token;
    }

    /**
     * Revoke share token.
     */
    public function revokeShareToken()
    {
        $this->share_token = null;
        $this->save();
    }

    /**
     * Get recursive children with documents.
     */
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive', 'documents');
    }

    /**
     * Get the user who created this collection.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this collection.
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoritable');
    }

    public function subscriptions()
    {
        return $this->morphMany(Subscription::class, 'subscribable');
    }

    public function pins()
    {
        return $this->morphMany(Pin::class, 'pinnable');
    }

    /**
     * Get the user who deleted this collection.
     */
    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    /**
     * Get members of this collection.
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'collection_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Get all departments that have access to this collection.
     */
    public function departments()
    {
        return $this->belongsToMany(Department::class, 'collection_department')
            ->withPivot('permission')
            ->withTimestamps();
    }
}
