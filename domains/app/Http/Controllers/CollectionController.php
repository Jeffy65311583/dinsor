<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Document;
use App\Models\DocumentActivity;
use App\Models\DocumentComment;
use App\Models\DocumentView;
use App\Models\Favorite;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\DB;

class CollectionController extends Controller
{
    // ================== Collections ==================

    /**
     * Get all collections (tree structure) - filtered by ownership/membership
     */
    public function index(Request $request)
    {
        $userId = auth()->id();
        $isAdmin = auth()->user() && auth()->user()->isAdmin();
        $includeArchived = $request->query('include_archived') === 'true';

        // Admin sees all collections, others see filtered
        if ($isAdmin) {
            // Admin: Get all root collections
            $query = Collection::query()
                ->whereNull('parent_id');

            if (!$includeArchived) {
                $query->where('is_archived', false);
            }

            $collections = $query->with([
                'createdBy:id,name,email,avatar',
                'members:id,name,email',
                'children' => function ($q) use ($includeArchived) {
                    $q->select('id', 'name', 'icon', 'parent_id', 'created_by', 'is_archived');
                    if (!$includeArchived) {
                        $q->where('is_archived', false);
                    }
                },
                'children.createdBy:id,name,email,avatar',
                'children.documents' => function ($query) use ($userId, $includeArchived) {
                    $query->select(['id', 'title', 'icon', 'collection_id', 'parent_id', 'updated_at', 'created_by', 'updated_by', 'is_published', 'global_permission', 'is_archived']);
                    if (!$includeArchived) {
                        $query->where('is_archived', false);
                    }
                    $query->withExists([
                        'favorites as is_starred' => function ($q) use ($userId) {
                            $q->where('user_id', $userId);
                        },
                        'subscriptions as is_subscribed' => function ($q) use ($userId) {
                            $q->where('user_id', $userId);
                        },
                        'pins as is_pinned' => function ($q) use ($userId) {
                            $q->where('user_id', $userId);
                        }
                    ]);
                },
                'children.documents.updatedBy:id,name',
                'children.documents.createdBy:id,name,email,avatar',
                'children.documents.children:id,title,icon,collection_id,parent_id,updated_at',
                'documents' => function ($query) use ($userId, $includeArchived) {
                    $query->select(['id', 'title', 'icon', 'collection_id', 'parent_id', 'updated_at', 'created_by', 'updated_by', 'is_published', 'global_permission', 'is_archived'])
                        ->whereNull('parent_id');
                    if (!$includeArchived) {
                        $query->where('is_archived', false);
                    }
                    $query->withExists([
                        'favorites as is_starred' => function ($q) use ($userId) {
                            $q->where('user_id', $userId);
                        },
                        'subscriptions as is_subscribed' => function ($q) use ($userId) {
                            $q->where('user_id', $userId);
                        },
                        'pins as is_pinned' => function ($q) use ($userId) {
                            $q->where('user_id', $userId);
                        }
                    ]);
                },
                'documents.updatedBy:id,name',
                'documents.createdBy:id,name,email,avatar',
                'documents.children:id,title,icon,collection_id,parent_id,updated_at',
                'documents.children.children:id,title,icon,collection_id,parent_id,updated_at',
            ])
                ->withExists([
                    'favorites as is_starred' => function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    },
                    'subscriptions as is_subscribed' => function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    },
                    'pins as is_pinned' => function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    }
                ])
                ->orderBy('name')
                ->get();
        } else {
            // Regular user: Filter by ownership or membership
            $query = Collection::query()
                ->where(function ($query) use ($userId) {
                    // 1. Owned by user (or system collections) - Must be root
                    $query->where(function ($q) use ($userId) {
                        $q->where(function ($sub) use ($userId) {
                            $sub->where('created_by', $userId)
                                ->orWhereNull('created_by');
                        })->whereNull('parent_id');
                    })
                        // 2. Shared with user (explicit member)
                        ->orWhereHas('members', function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    })
                        // 3. Public collections (Root only - prevent listing all sub-collections globally)
                        ->orWhere(function ($q) {
                        $q->where('is_public', true)
                            ->whereNull('parent_id');
                    });
                });

            if (!$includeArchived) {
                $query->where('is_archived', false);
            }

            $collections = $query->with([
                'createdBy:id,name,email,avatar', // Owner info for permission modal
                'members:id,name,email', // Eager load members to avoid N+1
                'children' => function ($q) use ($includeArchived) {
                    $q->select('id', 'name', 'icon', 'parent_id', 'created_by', 'is_archived');
                    if (!$includeArchived) {
                        $q->where('is_archived', false);
                    }
                },
                'children.createdBy:id,name,email,avatar',
                // Filter children.documents: owner sees all, others only see published
                'children.documents' => function ($query) use ($userId, $includeArchived) {
                    $query->select(['id', 'title', 'icon', 'collection_id', 'parent_id', 'updated_at', 'created_by', 'updated_by', 'is_published', 'global_permission', 'is_archived']);

                    if (!$includeArchived) {
                        $query->where('is_archived', false);
                    }

                    $query->where(function ($q) use ($userId) {
                        // Only show: published docs OR docs created by current user
                        $q->where('is_published', true)
                            ->orWhere('created_by', $userId);
                    })
                        ->withExists([
                            'favorites as is_starred' => function ($q) use ($userId) {
                                $q->where('user_id', $userId);
                            },
                            'subscriptions as is_subscribed' => function ($q) use ($userId) {
                                $q->where('user_id', $userId);
                            },
                            'pins as is_pinned' => function ($q) use ($userId) {
                                $q->where('user_id', $userId);
                            }
                        ]);
                },
                'children.documents.updatedBy:id,name',
                'children.documents.createdBy:id,name,email,avatar',
                'children.documents.children:id,title,icon,collection_id,parent_id,updated_at', // Nested docs level 2
                // Filter documents: owner sees all, others only see published
                'documents' => function ($query) use ($userId, $includeArchived) {
                    $query->select(['id', 'title', 'icon', 'collection_id', 'parent_id', 'updated_at', 'created_by', 'updated_by', 'is_published', 'global_permission', 'is_archived'])
                        ->whereNull('parent_id'); // Only root documents
    
                    if (!$includeArchived) {
                        $query->where('is_archived', false);
                    }
                    $query->where(function ($q) use ($userId) {
                        // Only show: published docs OR docs created by current user
                        $q->where('is_published', true)
                            ->orWhere('created_by', $userId);
                    })
                        ->withExists([
                            'favorites as is_starred' => function ($q) use ($userId) {
                                $q->where('user_id', $userId);
                            },
                            'subscriptions as is_subscribed' => function ($q) use ($userId) {
                                $q->where('user_id', $userId);
                            },
                            'pins as is_pinned' => function ($q) use ($userId) {
                                $q->where('user_id', $userId);
                            }
                        ]);
                },
                'documents.updatedBy:id,name',
                'documents.createdBy:id,name,email,avatar',
                'documents.children:id,title,icon,collection_id,parent_id,updated_at', // Nested documents (sub-docs)
                'documents.children.children:id,title,icon,collection_id,parent_id,updated_at', // Level 3
            ])
                ->withExists([
                    'favorites as is_starred' => function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    },
                    'subscriptions as is_subscribed' => function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    },
                    'pins as is_pinned' => function ($q) use ($userId) {
                        $q->where('user_id', $userId);
                    }
                ])

                ->orderBy('name')
                ->get();
        }

        // Helper to recursively set permissions
        $traverse = function ($nodes, $parentCanEdit) use (&$traverse, $userId) {
            $isAdmin = auth()->user() && auth()->user()->isAdmin();
            foreach ($nodes as $node) {
                $isCreator = $node->created_by === $userId;
                // If parent is editable, usually children are too. Or if user created this specific item.
                // For documents, check global_permission 'edit' as well?
                $canEdit = $parentCanEdit || $isCreator || $isAdmin;

                if ($node instanceof Document && $node->global_permission === 'edit') {
                    $canEdit = true;
                }

                $node->can_edit = $canEdit;

                // Recurse for children collections and documents
                if ($node->children && $node->children->isNotEmpty()) {
                    $traverse($node->children, $canEdit);
                }
                if ($node->documents && $node->documents->isNotEmpty()) {
                    $traverse($node->documents, $canEdit);
                }
            }
        };

        // Mark shared items and user role - using eager loaded members (no N+1!)
        $collections->each(function ($c) use ($userId, $traverse) {
            // Check if user is owner
            $isOwner = $c->created_by === $userId;

            // Use already loaded members instead of new query
            $membership = $c->members->firstWhere('id', $userId);
            $memberRole = $membership ? $membership->pivot->role : null;

            $canEdit = false;

            $isAdmin = auth()->user() && auth()->user()->isAdmin();

            // Set user_role and can_edit based on Google Drive roles
            if ($isOwner || $isAdmin) {
                $c->user_role = 'owner';
                $canEdit = true;
                $c->can_comment = true;
            } elseif ($memberRole === 'editor') {
                $c->user_role = 'editor';
                $canEdit = true;
                $c->can_comment = true;
            } elseif ($memberRole === 'commenter') {
                $c->user_role = 'commenter';
                $canEdit = false;
                $c->can_comment = true;
            } elseif ($memberRole === 'viewer') {
                $c->user_role = 'viewer';
                $canEdit = false;
                $c->can_comment = false;
            } else {
                $c->user_role = $c->is_public ? 'viewer' : null;
                $canEdit = false;
                $c->can_comment = false;
            }

            $c->can_edit = $canEdit;

            // Mark as shared if not owner
            if (!$isOwner && $c->created_by !== null) {
                $c->is_shared = true;
            }

            // Traverse children
            if ($c->children)
                $traverse($c->children, $canEdit);
            if ($c->documents)
                $traverse($c->documents, $canEdit);
        });

        return response()->json($collections);
    }

    /**
     * Get single collection with documents
     */
    public function show($id)
    {
        $collection = Collection::with([
            'documents' => function ($q) {
                // Filter: Only show published docs OR docs created by current user
                $userId = auth()->id();
                $q->where('is_archived', false)
                    ->whereNull('parent_id')
                    ->where(function ($query) use ($userId) {
                        $query->where('is_published', true)
                            ->orWhere('created_by', $userId);
                    });
            },
            'documents.childrenRecursive',
            'documents.createdBy:id,name',
            'documents.updatedBy:id,name',
            'children' => function ($q) {
                $q->where('is_archived', false);
            },
            'children.createdBy:id,name',
            'children.updatedBy:id,name',
            'createdBy:id,name',
            'updatedBy:id,name',
            'members' // Load members
        ])
            ->withExists([
                'favorites as is_starred' => function ($q) {
                    $q->where('user_id', auth()->id());
                },
                'subscriptions as is_subscribed' => function ($q) {
                    $q->where('user_id', auth()->id());
                },
                'pins as is_pinned' => function ($q) {
                    $q->where('user_id', auth()->id());
                }
            ]);

        // Allow admins to view trashed collections
        if (auth()->user() && auth()->user()->isAdmin()) {
            $collection = $collection->withTrashed();
        }

        $collection = $collection->findOrFail($id);

        $this->authorizeView($collection);

        // Calculate permissions
        $userId = auth()->id();
        $isOwner = $collection->created_by === $userId;
        $member = $collection->members->firstWhere('id', $userId);
        $role = $member ? $member->pivot->role : null;

        $collection->can_edit = $isOwner || ($role === 'editor') || ($role === 'admin');
        $collection->user_role = $isOwner ? 'owner' : ($role ?? ($collection->is_public ? 'viewer' : null));

        return response()->json($collection);
    }

    /**
     * Create new collection
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'icon_type' => 'nullable|string|max:20',
            'is_public' => 'sometimes|boolean',
            'parent_id' => 'nullable|exists:collections,id',
        ]);

        $userId = auth()->id();
        $user = auth()->user();

        // For ROOT collections (no parent), check if user can create collections
        // Admin and Lead can create, Member cannot
        if (empty($validated['parent_id'])) {
            if (!$user->canCreateCollection()) {
                abort(403, 'You do not have permission to create collections. Contact your team lead.');
            }
        }

        // If creating inside another collection, check permission
        if (!empty($validated['parent_id'])) {
            $parent = Collection::findOrFail($validated['parent_id']);
            $this->authorizeEdit($parent);
        }

        $collection = Collection::create([
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? '📁',
            'color' => $validated['color'] ?? '#6B7280',
            'icon_type' => $validated['icon_type'] ?? 'icon',
            'is_public' => true, // Always public - workspace-wide visibility
            'parent_id' => $validated['parent_id'] ?? null,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);

        // Log activity
        \App\Models\ActivityLog::log(
            Collection::class,
            $collection->id,
            'created',
            $collection->name
        );

        return response()->json($collection->load(['createdBy', 'updatedBy']), 201);
    }

    /**
     * Update collection
     */
    public function update(Request $request, $id)
    {
        $collection = Collection::findOrFail($id);

        // 1. Check special permission for Archiving (Leads/Members)
        // This is done FIRST to avoid running standard authorizeEdit which might be strict or crash
        $user = auth()->user();
        $isArchiveOp = false;

        if ($request->has('is_archived') && ($user->isLead() || $user->isMember())) {
            $isArchiveOp = true;
        }

        if (!$isArchiveOp) {
            $this->authorizeEdit($collection);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'icon_type' => 'nullable|string|max:20',
            'parent_id' => 'nullable|exists:collections,id',
            'is_archived' => 'sometimes|boolean',
            'is_public' => 'sometimes|boolean',
            'archive_category_id' => 'nullable|exists:archive_categories,id',
        ]);

        // Track who updated
        $validated['updated_by'] = auth()->id();

        // Track changes (old vs new)
        $changes = [];
        foreach ($validated as $key => $newValue) {
            $oldValue = $collection->getOriginal($key);
            // Handle boolean type mismatch (0 vs false)
            if ($key === 'is_public' || $key === 'is_archived') {
                $oldValue = (bool) $oldValue;
                $newValue = (bool) $newValue;
            }

            if ($oldValue !== $newValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue
                ];
            }
        }

        $collection->update($validated);

        // Log activity with changes
        \App\Models\ActivityLog::log(
            Collection::class,
            $collection->id,
            'updated',
            $collection->name,
            $changes
        );

        return response()->json($collection->load(['createdBy', 'updatedBy']));
    }

    // --- Authorization Helpers ---

    private function authorizeView($item)
    {
        $userId = auth()->id();

        // Admin Bypass
        if (auth()->user() && auth()->user()->isAdmin()) {
            return true;
        }

        // Owner/Creator check
        $createdById = $item->getOriginal('created_by') ?? $item->created_by;
        if (is_object($createdById) && isset($createdById->id)) {
            $createdById = $createdById->id;
        }
        if (intval($createdById) === intval($userId)) {
            return true;
        }

        // For Documents
        if ($item instanceof \App\Models\Document) {
            // IMPORTANT: Non-creators can ONLY view PUBLISHED documents
            // Members/Collection membership does NOT bypass this check
            if ($item->is_published) {
                return true;
            }

            // Check global_permission - if not no_access, allow view (but still requires published)
            // Actually, global_permission should only apply to published docs
            // So we remove this bypass as well

            // If we reach here, document is NOT published - only creator/admin can view
            // (Creator check is done above)
        }

        // For Collections
        if ($item instanceof \App\Models\Collection) {
            // Allow all logged-in users to view all collections in the workspace
            if ($userId) {
                return true;
            }
            // Check if public
            if ($item->is_public) {
                return true;
            }
            // Check if member
            if ($item->members()->where('user_id', $userId)->exists()) {
                return true;
            }
            // Check parent access
            if ($item->parent_id && $this->checkRecursiveAccess($item, $userId)) {
                return true;
            }
        }

        abort(403, 'Unauthorized access.');
    }

    private function authorizeEdit($collection)
    {
        $userId = auth()->id();

        // Admin Bypass
        if (auth()->user() && auth()->user()->isAdmin()) {
            return true;
        }

        // Safer creation check (handle loose types and potential object structure)
        $createdById = $collection->getOriginal('created_by') ?? $collection->created_by;
        if (is_object($createdById) && isset($createdById->id)) {
            $createdById = $createdById->id;
        }

        if (intval($createdById) === intval($userId))
            return true;

        $member = $collection->members()->where('user_id', $userId)->first();
        if ($member && ($member->pivot->role === 'editor' || $member->pivot->role === 'owner')) // Include owner role pivot if exists
            return true;

        // Check parent access
        if ($this->checkRecursiveEdit($collection, $userId))
            return true;

        abort(403, 'Unauthorized action.');
    }

    private function checkRecursiveAccess($collection, $userId)
    {
        if ($collection->members()->where('user_id', $userId)->exists())
            return true;

        $createdById = $collection->getOriginal('created_by') ?? $collection->created_by;
        if (is_object($createdById) && isset($createdById->id)) {
            $createdById = $createdById->id;
        }
        if (intval($createdById) === intval($userId))
            return true;

        if ($collection->parent) {
            return $this->checkRecursiveAccess($collection->parent, $userId);
        }
        return false;
    }

    private function checkRecursiveEdit($collection, $userId)
    {
        $member = $collection->members()->where('user_id', $userId)->first();
        if ($member && ($member->pivot->role === 'editor' || $member->pivot->role === 'owner'))
            return true;

        $createdById = $collection->getOriginal('created_by') ?? $collection->created_by;
        if (is_object($createdById) && isset($createdById->id)) {
            $createdById = $createdById->id;
        }

        if (intval($createdById) === intval($userId))
            return true;

        if ($collection->parent) {
            return $this->checkRecursiveEdit($collection->parent, $userId);
        }
        return false;
    }

    // ================== Documents ==================

    /**
     * Get documents in collection
     */
    /**
     * Get documents in collection
     */
    public function getDocuments($collectionId)
    {
        $collection = Collection::findOrFail($collectionId);
        $this->authorizeView($collection);

        $userId = auth()->id();

        $documents = Document::where('collection_id', $collectionId)
            ->whereNull('parent_id')
            ->where('is_archived', false)
            ->where(function ($query) use ($userId) {
                // Admin bypass - can see all documents
                if (auth()->user() && auth()->user()->isAdmin()) {
                    return; // No filter for admin
                }
                $query->where('created_by', $userId)
                    ->orWhere('is_published', true);
            })
            ->with('childrenRecursive')
            ->withExists([
                'favorites as is_starred' => function ($q) {
                    $q->where('user_id', auth()->id());
                },
                'subscriptions as is_subscribed' => function ($q) {
                    $q->where('user_id', auth()->id());
                },
                'pins as is_pinned' => function ($q) {
                    $q->where('user_id', auth()->id());
                }
            ])
            ->orderBy('title')
            ->get();

        return response()->json($documents);
    }

    /**
     * Get single document
     * PERMISSION SYSTEM:
     * - Creator: full access (read + edit + share)
     * - global_permission: What everyone in the system can do (no_access, view, comment, edit)
     */
    public function showDocument($id)
    {
        $userId = auth()->id();

        // Record View - Only if user hasn't viewed in last 5 minutes (prevent refresh duplicates, but count new visits)
        $recentView = DocumentView::where('document_id', $id)
            ->where('user_id', $userId)
            ->where('viewed_at', '>=', now()->subMinutes(5))
            ->exists();

        if (!$recentView) {
            DocumentView::create([
                'document_id' => $id,
                'user_id' => $userId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'viewed_at' => now(),
            ]);
        }

        $document = Document::with(['collection.createdBy', 'parent', 'childrenRecursive', 'createdBy', 'updatedBy', 'tags'])
            ->withExists([
                'favorites as is_starred' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                },
                'subscriptions as is_subscribed' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                },
                'pins as is_pinned' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                }
            ])

            ->findOrFail($id);

        // Permission check - use getOriginal to get raw DB value, not the eager-loaded relation
        $createdById = $document->getOriginal('created_by') ?? $document->created_by;
        // Handle if created_by is still an object (from relation)
        if (is_object($createdById) && isset($createdById->id)) {
            $createdById = $createdById->id;
        }
        $isCreator = intval($createdById) === intval($userId);

        // Admin Bypass
        if (auth()->user() && auth()->user()->isAdmin()) {
            $isCreator = true;
        }

        $globalPermission = $document->global_permission ?? 'no_access';
        $isPublished = $document->is_published ?? false;

        // Access check: Creator has full access
        // Non-owners must check: published OR has global_permission
        if (!$isCreator) {
            // If not published, non-owners cannot access at all
            if (!$isPublished) {
                abort(403, 'This document is not published. Only the creator can access it.');
            }
            // If published but global_permission is no_access, they can view but not more
            // (We'll handle this below)
        }

        // Set permissions based on role
        if ($isCreator) {
            // Creator has full access
            $userRole = 'owner';
            $canRead = true;
            $canEdit = true;
            $canComment = true;
            $canShare = true;
        } else {
            // For published docs, apply global_permission
            // If global_permission is no_access but doc is published, grant view access
            if ($globalPermission === 'no_access' && $isPublished) {
                // Published doc with no explicit permission = view access
                $canRead = true;
                $canComment = false;
                $canEdit = false;
                $canShare = true;
                $userRole = 'viewer';
            } else {
                // Apply global_permission for other users
                $canRead = in_array($globalPermission, ['view', 'comment', 'edit']);
                $canComment = in_array($globalPermission, ['comment', 'edit']);
                $canEdit = $globalPermission === 'edit';
                $canShare = $canRead; // Anyone who can read can share the link
                $userRole = $globalPermission;
            }

            // Check department permissions (override if user's department has higher access)
            $userDeptId = auth()->user()->department_id ?? null;
            if ($userDeptId) {
                $deptPerm = $document->departments()->where('departments.id', $userDeptId)->first();
                if ($deptPerm) {
                    $deptPermLevel = $deptPerm->pivot->permission;
                    // Apply department permission if it grants more access
                    if (in_array($deptPermLevel, ['view', 'comment', 'edit'])) {
                        $canRead = true;
                    }
                    if (in_array($deptPermLevel, ['comment', 'edit'])) {
                        $canComment = true;
                    }
                    if ($deptPermLevel === 'edit') {
                        $canEdit = true;
                        $userRole = 'editor';
                    }
                }
            }
        }

        // Get breadcrumb
        $breadcrumb = $document->getBreadcrumb()->map(function ($doc) {
            return [
                'id' => $doc->id,
                'title' => $doc->title,
                'icon' => $doc->icon ?? null,
                'type' => $doc->type ?? null,
                'collection_id' => $doc->collection_id ?? null,
            ];
        });

        return response()->json([
            'document' => $document,
            'breadcrumb' => $breadcrumb,
            'can_read' => $canRead,
            'can_edit' => $canEdit,
            'can_comment' => $canComment,
            'can_share' => $canShare,
            'user_role' => $userRole,
            'is_creator' => $isCreator,
            'global_permission' => $globalPermission,
            '_debug' => [
                'current_user_id' => $userId,
                'document_created_by' => $createdById,
                'is_creator_check' => intval($createdById) === intval($userId),
                'is_admin' => auth()->user() ? auth()->user()->isAdmin() : false,
                'user_department_id' => auth()->user()->department_id ?? null,
                'document_departments' => $document->departments->map(fn($d) => [
                    'id' => $d->id,
                    'name' => $d->name,
                    'permission' => $d->pivot->permission
                ]),
            ],
            'link_permission' => $document->link_permission ?? 'none',
            'view_count' => DocumentView::where('document_id', $document->id)->count(),
            'active_viewers' => DocumentView::where('document_id', $document->id)
                ->where('viewed_at', '>=', now()->subMinutes(5))
                ->whereNotNull('user_id')
                // ->where('user_id', '!=', $userId) // Include self for now so user can see it works
                ->with('user:id,name,avatar,role,status,email,location,bio')
                ->get()
                ->unique('user_id')
                ->values()
                ->map(fn($v) => $v->user)
                ->filter() // Remove nulls
                ->values() // Re-index
        ]);
    }

    public function heartbeat($id)
    {
        $userId = auth()->id();

        // Update or create view record with fresh timestamp
        DocumentView::updateOrCreate(
            ['document_id' => $id, 'user_id' => $userId],
            [
                'viewed_at' => now(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]
        );

        // Return active viewers
        $activeViewers = DocumentView::where('document_id', $id)
            ->where('viewed_at', '>=', now()->subMinutes(5))
            ->whereNotNull('user_id')
            ->with('user:id,name,avatar,role,status')
            ->get()
            ->unique('user_id')
            ->values()
            ->map(fn($v) => $v->user)
            ->filter() // Remove nulls
            ->values();

        return response()->json([
            'success' => true,
            'active_viewers' => $activeViewers,
        ]);
    }

    /**
     * Create new document
     */
    public function storeDocument(Request $request)
    {
        $validated = $request->validate([
            'collection_id' => 'required|exists:collections,id',
            'parent_id' => 'nullable|exists:documents,id',
            'title' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:50',
            'content' => 'nullable|string',
            'is_published' => 'sometimes|boolean',
            'global_permission' => 'sometimes|in:no_access,view,comment,edit',
        ]);

        $collection = Collection::findOrFail($validated['collection_id']);
        $this->authorizeEdit($collection);

        $userId = auth()->id();

        // Determine publish status and permission
        $isPublished = $validated['is_published'] ?? false;
        // If published without explicit permission, default to 'view'
        $globalPermission = $validated['global_permission'] ?? ($isPublished ? 'view' : 'no_access');

        $document = Document::create([
            'collection_id' => $validated['collection_id'],
            'parent_id' => $validated['parent_id'] ?? null,
            'title' => $validated['title'] ?? 'Untitled',
            'icon' => $validated['icon'] ?? '📄',
            'content' => $validated['content'] ?? '',
            'is_published' => $isPublished,
            'global_permission' => $globalPermission,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);

        // Log activity (DocumentActivity for document timeline)
        DocumentActivity::log(
            $document->id,
            $userId,
            'created',
            ['title' => $document->title]
        );

        // Log activity (ActivityLog for system-wide logs)
        \App\Models\ActivityLog::log(
            Document::class,
            $document->id,
            'created',
            $document->title
        );

        return response()->json($document->load(['createdBy', 'updatedBy']), 201);
    }

    /**
     * Update document (for auto-save)
     */
    public function updateDocument(Request $request, $id)
    {
        $document = Document::findOrFail($id);
        $userId = auth()->id();

        // Check if user can edit
        $isCreator = intval($document->created_by) === intval($userId);

        // Admin Bypass
        if (auth()->user() && auth()->user()->isAdmin()) {
            $isCreator = true;
        }

        $globalPermission = $document->global_permission ?? 'no_access';
        $canEdit = $isCreator || $globalPermission === 'edit';

        // Check department permissions
        if (!$canEdit) {
            $userDeptId = auth()->user()->department_id ?? null;
            if ($userDeptId) {
                $deptPerm = $document->departments()->where('department_id', $userDeptId)->first();
                if ($deptPerm && $deptPerm->pivot->permission === 'edit') {
                    $canEdit = true;
                }
            }
        }

        if (!$canEdit) {
            abort(403, 'You do not have permission to edit this document.');
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'icon' => 'nullable|string|max:50',
            'content' => 'nullable|string',
            'is_published' => 'sometimes|boolean',
            'is_archived' => 'sometimes|boolean',
            'parent_id' => 'nullable|exists:documents,id',
            'global_permission' => 'sometimes|in:no_access,view,comment,edit',
            'link_permission' => 'sometimes|in:none,view,comment,edit',
        ]);

        // Track who updated
        $validated['updated_by'] = auth()->id();

        // Detect changes for activity logging
        $changes = [];
        if (isset($validated['title']) && $document->title !== $validated['title']) {
            $changes['title'] = ['from' => $document->title, 'to' => $validated['title']];
        }
        if (isset($validated['content']) && $document->content !== $validated['content']) {
            // Calculate character differences
            $oldLen = mb_strlen(strip_tags($document->content ?? ''));
            $newLen = mb_strlen(strip_tags($validated['content'] ?? ''));
            $diff = $newLen - $oldLen;

            $changes['content'] = [
                'chars_added' => $diff > 0 ? $diff : 0,
                'chars_removed' => $diff < 0 ? abs($diff) : 0,
                'net_change' => $diff
            ];
        }

        $document->update($validated);

        // Sync Tags
        if ($request->has('tags')) {
            $document->tags()->sync($request->input('tags'));
        }

        if (!empty($changes)) {
            $recentActivity = DocumentActivity::where('document_id', $document->id)
                ->where('user_id', auth()->id())
                ->where('action', 'updated')
                ->where('created_at', '>', now()->subMinutes(5))
                ->orderBy('created_at', 'desc')
                ->first();

            if ($recentActivity) {
                $existingChanges = $recentActivity->changes ?? [];

                if (isset($changes['title'])) {
                    if (isset($existingChanges['title']['from'])) {
                        $changes['title']['from'] = $existingChanges['title']['from'];
                    }
                    $existingChanges['title'] = $changes['title'];
                }

                // Merge content changes (accumulate character counts)
                if (isset($changes['content'])) {
                    $existingContent = $existingChanges['content'] ?? ['chars_added' => 0, 'chars_removed' => 0];
                    if (is_array($existingContent)) {
                        $existingChanges['content'] = [
                            'chars_added' => ($existingContent['chars_added'] ?? 0) + ($changes['content']['chars_added'] ?? 0),
                            'chars_removed' => ($existingContent['chars_removed'] ?? 0) + ($changes['content']['chars_removed'] ?? 0),
                            'net_change' => ($existingContent['net_change'] ?? 0) + ($changes['content']['net_change'] ?? 0)
                        ];
                    } else {
                        $existingChanges['content'] = $changes['content'];
                    }
                }

                // Count edits in this session
                $editCount = ($existingChanges['edit_count'] ?? 1) + 1;
                $existingChanges['edit_count'] = $editCount;

                $recentActivity->update([
                    'changes' => $existingChanges,
                    'updated_at' => now()
                ]);
            } else {
                // Create new activity
                $changes['edit_count'] = 1;
                DocumentActivity::log(
                    $document->id,
                    auth()->id(),
                    'updated',
                    $changes
                );
            }

            // ALSO Log to global ActivityLog for Audit Log page
            // We strip 'edit_count' as it's specific to document editing session logic
            $auditChanges = $changes;
            if (isset($auditChanges['edit_count'])) {
                unset($auditChanges['edit_count']);
            }

            \App\Models\ActivityLog::log(
                Document::class,
                $document->id,
                'updated',
                $document->title,
                $auditChanges
            );

            // Notify subscribers (except the updater) - with debounce to avoid spam
            $subscribers = Subscription::where('subscribable_type', Document::class)
                ->where('subscribable_id', $document->id)
                ->where('user_id', '!=', auth()->id())
                ->pluck('user_id');

            foreach ($subscribers as $userId) {
                // Check if we already sent a notification to this user for this doc in last 5 minutes
                $recentNotification = \App\Models\Notification::where('user_id', $userId)
                    ->where('type', 'doc_updated')
                    ->where('link', '/doc/' . $document->id)
                    ->where('created_at', '>', now()->subMinutes(5))
                    ->exists();

                if (!$recentNotification) {
                    // Build detailed message
                    $message = auth()->user()->name;
                    if (isset($changes['title'])) {
                        $message .= ' renamed "' . ($changes['title']['from'] ?? '') . '" → "' . ($changes['title']['to'] ?? $document->title) . '"';
                    } elseif (isset($changes['content'])) {
                        $added = $changes['content']['chars_added'] ?? 0;
                        $removed = $changes['content']['chars_removed'] ?? 0;
                        if ($added > 0 && $removed > 0) {
                            $message .= " updated content (+{$added}/-{$removed} chars)";
                        } elseif ($added > 0) {
                            $message .= " added {$added} chars";
                        } elseif ($removed > 0) {
                            $message .= " removed {$removed} chars";
                        } else {
                            $message .= ' updated content';
                        }
                    } else {
                        $message .= ' made changes';
                    }

                    \App\Models\Notification::notify(
                        $userId,
                        'doc_updated',
                        $document->title,
                        $message,
                        '/doc/' . $document->id,
                        [
                            'document_id' => $document->id,
                            'triggered_by_user_id' => auth()->id(),
                            'user_name' => auth()->user()->name,
                            'user_avatar' => auth()->user()->avatar,
                            'changes' => $changes
                        ]
                    );
                }
            }
        }

        return response()->json($document->load(['createdBy', 'updatedBy', 'tags']));
    }

    /**
     * Delete collection (Soft Delete)
     */
    public function destroy($id)
    {
        \Illuminate\Support\Facades\Log::info("Destroy Collection Request: ID={$id}, User=" . auth()->id());
        $collection = Collection::findOrFail($id);

        $this->authorizeAdmin($collection);

        // Record who deleted it
        $collection->deleted_by = auth()->id();
        $collection->save();

        $collectionName = $collection->name;

        // Use proper soft delete
        $collection->delete();

        // Log activity
        \App\Models\ActivityLog::log(
            Collection::class,
            $id,
            'deleted',
            $collectionName
        );

        return response()->json(['message' => 'Collection moved to trash']);
    }

    /**
     * Delete document (Soft Delete)
     */
    public function destroyDocument($id)
    {
        \Illuminate\Support\Facades\Log::info("Destroy Document Request: ID={$id}, User=" . auth()->id());
        $document = Document::findOrFail($id);

        if ($document->collection) {
            $this->authorizeEdit($document->collection);
        } else {
            if ($document->created_by !== auth()->id() && !(auth()->user() && auth()->user()->isAdmin()))
                abort(403);
        }

        // Record who deleted it
        $document->deleted_by = auth()->id();
        $document->save();

        $documentTitle = $document->title;

        // Use proper soft delete
        $document->delete();

        // Log activity
        \App\Models\ActivityLog::log(
            Document::class,
            $id,
            'deleted',
            $documentTitle
        );

        return response()->json(['message' => 'Document moved to trash']);
    }

    // Check if user is owner or admin (for collection deletion)
    private function authorizeAdmin($collection)
    {
        $userId = auth()->id();

        // Admin Bypass
        if (auth()->user() && auth()->user()->isAdmin()) {
            return true;
        }

        if ($collection->created_by === $userId)
            return true;

        $member = $collection->members()->where('user_id', $userId)->first();
        if ($member && $member->pivot->role === 'admin')
            return true;

        if ($this->checkRecursiveAdmin($collection, $userId))
            return true;

        abort(403, 'Unauthorized action.');
    }

    private function checkRecursiveAdmin($collection, $userId)
    {
        $member = $collection->members()->where('user_id', $userId)->first();
        if ($member && $member->pivot->role === 'admin')
            return true;
        if ($collection->created_by === $userId)
            return true;

        if ($collection->parent) {
            return $this->checkRecursiveAdmin($collection->parent, $userId);
        }
        return false;
    }

    // ================== Trash Management ==================

    public function getTrash()
    {
        $userId = auth()->id();

        // User requested "Shared Trash" - everyone sees everything
        // Or strictly speaking, we might still want to filter by permissions?
        // But the prompt said "trash everyone will see the same".
        // Let's remove the 'created_by' filter to show global trash for the workspace.

        $collections = Collection::onlyTrashed()
            ->with(['deletedBy:id,name,avatar']) // Eager load deleter
            ->orderBy('deleted_at', 'desc')
            ->get()
            ->map(function ($c) {
                $c->type = 'collection';
                $c->deleted_at_humans = $c->deleted_at ? $c->deleted_at->diffForHumans() : 'Unknown';
                // Transform deletedBy to deleted_by_user for frontend consistency
                if ($c->deletedBy) {
                    $c->deleted_by_user = [
                        'id' => $c->deletedBy->id,
                        'name' => $c->deletedBy->name,
                        'avatar' => $c->deletedBy->avatar
                    ];
                }
                return $c;
            });

        $documents = Document::onlyTrashed()
            ->with(['deletedBy:id,name,avatar']) // Eager load deleter
            ->orderBy('deleted_at', 'desc')
            ->get()
            ->map(function ($d) {
                $d->type = 'document';
                $d->deleted_at_humans = $d->deleted_at ? $d->deleted_at->diffForHumans() : 'Unknown';
                if (!$d->title)
                    $d->title = 'Untitled';

                if ($d->deletedBy) {
                    $d->deleted_by_user = [
                        'id' => $d->deletedBy->id,
                        'name' => $d->deletedBy->name,
                        'avatar' => $d->deletedBy->avatar
                    ];
                }

                return $d;
            });

        $merged = $collections->merge($documents)->sortByDesc(function ($item) {
            return $item->deleted_at;
        })->values();

        return response()->json($merged);
    }

    public function restore($type, $id)
    {
        $isCollection = in_array($type, ['collection', 'collections']);

        if ($isCollection) {
            // Use withTrashed to find soft-deleted collections
            $model = Collection::withTrashed()->findOrFail($id);
            $model->restore();
        } else {
            // Use withTrashed to find soft-deleted documents
            $model = Document::withTrashed()->findOrFail($id);
            $model->restore();
        }

        return response()->json(['message' => 'Restored successfully']);
    }

    public function forceDelete($type, $id)
    {
        $isCollection = in_array($type, ['collection', 'collections']);

        if ($isCollection) {
            // Use withTrashed to find and permanently delete
            $model = Collection::withTrashed()->findOrFail($id);
            $model->forceDelete();
        } else {
            // Use withTrashed to find and permanently delete
            $model = Document::withTrashed()->findOrFail($id);
            $model->forceDelete();
        }
        return response()->json(['message' => 'Permanently deleted']);
    }

    /**
     * Get all documents for dashboard (with filters)
     */
    public function getAllDocuments()
    {
        $userId = auth()->id();
        $search = request()->query('search');
        $tab = request()->query('tab', 'recentUpdated'); // Default tab

        // Optimized: Removed unnecessary 'collection.members' eager load
        $query = Document::with([
            'createdBy:id,name',
            'updatedBy:id,name',
            'collection:id,name,created_by',
            'tags:id,name,color'
        ])
            ->whereHas('collection', function ($q) {
                $q->whereNull('deleted_at'); // Exclude docs from soft-deleted collections
            })
            ->where('is_archived', false)
            ->where(function ($query) use ($userId) {
                // Admin bypass - can see all documents
                if (auth()->user() && auth()->user()->isAdmin()) {
                    return; // No filter for admin
                }
                // STRICT FILTER: Only show docs that are:
                // 1. Created by this user (they can see their own unpublished docs)
                // 2. OR published (anyone can see published docs)
                // Collection membership does NOT bypass this!
                $query->where('created_by', $userId)
                    ->orWhere('is_published', true);
            });

        // Apply search filter (by title)
        if (!empty($search)) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        // Apply tab-based filtering
        if ($tab === 'createdByMe') {
            $query->where('created_by', $userId);
        }

        // Apply tab-based sorting
        switch ($tab) {
            case 'recentViewed':
                // Optimized: Get recently viewed document IDs first, then filter
                $recentViewedIds = DocumentView::where('user_id', $userId)
                    ->select('document_id')
                    ->selectRaw('MAX(viewed_at) as last_viewed')
                    ->groupBy('document_id')
                    ->orderByRaw('MAX(viewed_at) DESC')
                    ->limit(50)
                    ->pluck('document_id')
                    ->toArray();

                if (!empty($recentViewedIds)) {
                    $query->whereIn('id', $recentViewedIds)
                        ->select(['id', 'title', 'icon', 'collection_id', 'created_by', 'updated_by', 'created_at', 'updated_at'])
                        ->orderByRaw('FIELD(id, ' . implode(',', $recentViewedIds) . ')');
                } else {
                    // No views, fallback to recent updated
                    $query->select(['id', 'title', 'icon', 'collection_id', 'created_by', 'updated_by', 'created_at', 'updated_at'])
                        ->orderBy('updated_at', 'desc');
                }
                break;

            case 'popular':
                // Sort by view count - simplified
                $query->select(['id', 'title', 'icon', 'collection_id', 'created_by', 'updated_by', 'created_at', 'updated_at'])
                    ->withCount('views')
                    ->orderBy('views_count', 'desc');
                break;

            case 'createdByMe':
            case 'recentUpdated':
            default:
                $query->select(['id', 'title', 'icon', 'collection_id', 'created_by', 'updated_by', 'created_at', 'updated_at'])
                    ->orderBy('updated_at', 'desc');
                break;
        }

        $documents = $query
            ->withExists([
                'favorites as is_starred' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                },
                'subscriptions as is_subscribed' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                }
            ])
            ->limit(50)
            ->get()
            ->map(function ($doc) use ($userId) {
                return [
                    'id' => $doc->id,
                    'title' => $doc->title ?: 'Untitled',
                    'icon' => $doc->icon,
                    'collection' => $doc->collection ? $doc->collection->name : null,
                    'created_by' => $doc->createdBy ? $doc->createdBy->name : null,
                    'created_by_id' => $doc->created_by,
                    'updated_by' => $doc->updatedBy ? $doc->updatedBy->name : null,
                    'created_at' => $doc->created_at,
                    'updated_at' => $doc->updated_at,
                    'is_own' => $doc->created_by === $userId,
                    'is_starred' => $doc->is_starred,
                    'is_subscribed' => $doc->is_subscribed,
                    'tags' => $doc->tags->map(function ($tag) {
                        return ['id' => $tag->id, 'name' => $tag->name, 'color' => $tag->color];
                    }),
                ];
            });

        return response()->json($documents);
    }

    /**
     * Get document activities (history/timeline)
     */
    public function getDocumentActivities($id)
    {
        $document = Document::findOrFail($id);

        $activities = $document->activities()
            ->with(['user:id,name,avatar']) // Load user relation
            ->orderBy('created_at', 'desc')
            ->get();

        // Check if there is a 'created' activity
        $hasCreatedActivity = $activities->contains('action', 'created');

        // If no 'created' activity (migrated/old doc), synthesize one
        if (!$hasCreatedActivity) {
            $creator = $document->createdBy;
            $syntheticCreated = [
                'id' => 'synthetic_create_' . $document->id,
                'action' => 'created',
                'changes' => ['title' => $document->title],
                'user' => $creator ? [
                    'id' => $creator->id,
                    'name' => $creator->name,
                    'avatar' => $creator->avatar
                ] : [
                    'id' => $document->created_by,
                    'name' => 'Unknown User',
                    'avatar' => null
                ],
                'created_at' => $document->created_at,
                'is_synthetic' => true
            ];

            // Add to collection
            $activities->push((object) $syntheticCreated);
        }

        // Sort by created_at desc
        $sorted = $activities->sortByDesc('created_at')->values()->map(function ($activity) {
            // Handle both Model and synthetic object
            $act = is_array($activity) ? (object) $activity : $activity;

            return [
                'id' => $act->id ?? null,
                'action' => $act->action ?? 'unknown',
                'changes' => $act->changes ?? null,
                'user' => $act->user ?? null,
                'created_at' => $act->created_at,
            ];
        });

        return response()->json($sorted);
    }

    /**
     * Get document comments
     */
    public function getDocumentComments($id)
    {
        $document = Document::with('collection')->findOrFail($id);
        $userId = auth()->id();

        // Simple access check: Admin, Creator, Published, or Member can view comments
        $isAdmin = auth()->user() && auth()->user()->isAdmin();
        $createdById = $document->getOriginal('created_by') ?? $document->created_by;
        if (is_object($createdById) && isset($createdById->id)) {
            $createdById = $createdById->id;
        }
        $isCreator = intval($createdById) === intval($userId);
        $isPublished = $document->is_published ?? false;
        $isMember = $document->members()->where('user_id', $userId)->exists();
        $isCollectionMember = $document->collection && $document->collection->members()->where('user_id', $userId)->exists();

        // Allow access if any condition is met
        if (!$isAdmin && !$isCreator && !$isPublished && !$isMember && !$isCollectionMember) {
            abort(403, 'Unauthorized access to comments.');
        }

        // Helper to build full avatar URL (if needed, or handle in frontend/model)
        // But for consistency with previous code, let's let Eloquent serialize standard structure
        // and ideally have an accessor in User model for full avatar url.
        // Assuming frontend handles '/storage' check or we can use an accessor.

        $comments = DocumentComment::where('document_id', $id)
            ->whereNull('parent_id')
            ->with([
                'user:id,name,avatar',
                'replies.user:id,name,avatar',
                'replies' => function ($q) use ($userId) {
                    $q->withCount('likes');
                    $q->withExists([
                        'likes as is_liked' => function ($q2) use ($userId) {
                            $q2->where('user_id', $userId);
                        }
                    ]);
                }
            ])
            ->withCount('likes')
            ->withExists([
                'likes as is_liked' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                }
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($comments);
    }

    /**
     * Store comment
     */
    public function storeDocumentComment(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        // Custom check: can comment?
        // document global permission 'comment' or 'edit' OR 'owner'
        // But we can reuse standard logic if we mapped it correctly.
        // Let's stick to specific check for safer side or rely on frontend + basic backend check

        $userId = auth()->id();
        // Check permission...
        // For now assume if you can view, you can *try*, but really we should check `can_comment` logic
        // logic reused from showDocument: 
        $isCreator = intval($document->created_by) === intval($userId);

        $canComment = false;

        // 1. Creator always can
        if ($isCreator) {
            $canComment = true;
        }
        // 2. Admin always can
        elseif (auth()->user() && auth()->user()->isAdmin()) {
            $canComment = true;
        }
        // 3. Collection Owner always can
        elseif ($document->collection && intval($document->collection->created_by) === intval($userId)) {
            $canComment = true;
        } else {
            // 4. Global Permission
            $gp = $document->global_permission ?? 'no_access';
            if (in_array($gp, ['comment', 'edit'])) {
                $canComment = true;
            }

            // 5. Document Member Role
            if (!$canComment) {
                $member = $document->members()->where('user_id', $userId)->first();
                if ($member && in_array($member->pivot->role, ['commenter', 'editor', 'admin'])) {
                    $canComment = true;
                }
            }

            // 6. Collection Member Role
            if (!$canComment && $document->collection) {
                $colMember = $document->collection->members()->where('user_id', $userId)->first();
                if ($colMember && in_array($colMember->pivot->role, ['commenter', 'editor', 'admin'])) {
                    $canComment = true;
                }
            }

            // 7. Department permission
            if (!$canComment) {
                $userDeptId = auth()->user()->department_id ?? null;
                if ($userDeptId) {
                    $deptPerm = $document->departments()->where('departments.id', $userDeptId)->first();
                    if ($deptPerm && in_array($deptPerm->pivot->permission, ['comment', 'edit'])) {
                        $canComment = true;
                    }
                }
            }
        }

        if (!$canComment) {
            abort(403, 'Commenting not allowed');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:document_comments,id'
        ]);

        $comment = DocumentComment::create([
            'document_id' => $id,
            'user_id' => $userId,
            'content' => $validated['content'],
            'parent_id' => $validated['parent_id'] ?? null,
            'is_synthetic' => false // Ensure logic knows this is real
        ]);

        // Notify users about the comment
        $notifiedUsers = [$userId]; // Skip notifying the commenter
        $commentPreview = mb_strlen($validated['content']) > 80
            ? mb_substr($validated['content'], 0, 80) . '...'
            : $validated['content'];

        // If this is a reply, notify the parent comment owner
        if ($comment->parent_id) {
            $parentComment = DocumentComment::find($comment->parent_id);
            if ($parentComment && !in_array($parentComment->user_id, $notifiedUsers)) {
                \App\Models\Notification::notify(
                    $parentComment->user_id,
                    'doc_commented',
                    'Reply to your comment',
                    auth()->user()->name . ' replied: "' . $commentPreview . '"',
                    '/doc/' . $id . '?panel=comments',
                    [
                        'document_id' => $id,
                        'comment_id' => $comment->id,
                        'user_name' => auth()->user()->name,
                        'user_avatar' => auth()->user()->avatar,
                        'comment' => $commentPreview
                    ]
                );
                $notifiedUsers[] = $parentComment->user_id;
            }
        }

        // Notify document creator (if not the commenter)
        if (!in_array($document->created_by, $notifiedUsers)) {
            \App\Models\Notification::notify(
                $document->created_by,
                'doc_commented',
                'New comment on ' . $document->title,
                auth()->user()->name . ' commented: "' . $commentPreview . '"',
                '/doc/' . $id . '?panel=comments',
                [
                    'document_id' => $id,
                    'comment_id' => $comment->id,
                    'triggered_by_user_id' => auth()->id(),
                    'user_name' => auth()->user()->name,
                    'user_avatar' => auth()->user()->avatar,
                    'comment' => $commentPreview
                ]
            );
            $notifiedUsers[] = $document->created_by;
        }

        // Notify subscribers (except already notified)
        $subscribers = Subscription::where('subscribable_type', Document::class)
            ->where('subscribable_id', $document->id)
            ->whereNotIn('user_id', $notifiedUsers)
            ->pluck('user_id');

        foreach ($subscribers as $subUserId) {
            \App\Models\Notification::notify(
                $subUserId,
                'doc_commented',
                'New comment on ' . $document->title,
                auth()->user()->name . ' commented: "' . $commentPreview . '"',
                '/doc/' . $id . '?panel=comments',
                [
                    'document_id' => $id,
                    'comment_id' => $comment->id,
                    'triggered_by_user_id' => auth()->id(),
                    'user_name' => auth()->user()->name,
                    'user_avatar' => auth()->user()->avatar,
                    'comment' => $commentPreview
                ]
            );
            $notifiedUsers[] = $subUserId;
        }

        // Detect @mentions and notify mentioned users
        $mentions = [];
        // Match @[Name]
        preg_match_all('/@\[([^\]]+)\]/', $validated['content'], $bracketMentions);
        if (!empty($bracketMentions[1])) {
            $mentions = array_merge($mentions, $bracketMentions[1]);
        }
        // Match @Name (simple word chars)
        preg_match_all('/@(\w+)(?![^\[]*\])/', $validated['content'], $simpleMentions);
        if (!empty($simpleMentions[1])) {
            $mentions = array_merge($mentions, $simpleMentions[1]);
        }

        $mentions = array_unique($mentions);

        if (!empty($mentions)) {
            $mentionedUsers = \App\Models\User::where(function ($query) use ($mentions) {
                // Check exact name
                $query->whereIn('name', $mentions);

                // Check name with underscores replaced by spaces (for @Master_topping -> 'Master topping')
                $mentionsWithSpaces = array_map(fn($m) => str_replace('_', ' ', $m), $mentions);
                $query->orWhereIn('name', $mentionsWithSpaces);

                // Also match by email prefix (before @)
                foreach ($mentions as $m) {
                    $query->orWhere('email', 'like', $m . '@%');
                }
            })
                ->whereNotIn('id', $notifiedUsers)
                ->get();

            // Check for @all
            if (in_array('all', $mentions)) {
                // Get all subscribers + members + collection members
                $allParticipants = \App\Models\User::where(function ($q) use ($document) {
                    // Document members
                    $q->whereHas('documentMembers', function ($dm) use ($document) {
                        $dm->where('document_id', $document->id);
                    });
                    // Collection members
                    if ($document->collection_id) {
                        $q->orWhereHas('collectionMembers', function ($cm) use ($document) {
                            $cm->where('collection_id', $document->collection_id);
                        });
                        // Collection Owner
                        $q->orWhere('id', $document->collection->created_by);
                    }
                    // Document Creator
                    $q->orWhere('id', $document->created_by);
                })
                    ->whereNotIn('id', $notifiedUsers) // Exclude already notified (subscribers etc)
                    ->get();

                $mentionedUsers = $mentionedUsers->merge($allParticipants)->unique('id');
            }

            foreach ($mentionedUsers as $mentionedUser) {
                \App\Models\Notification::notify(
                    $mentionedUser->id,
                    'mentioned',
                    'You were mentioned in ' . $document->title,
                    auth()->user()->name . ' mentioned you: "' . $commentPreview . '"',
                    '/doc/' . $id . '?panel=comments',
                    [
                        'document_id' => $id,
                        'comment_id' => $comment->id,
                        'triggered_by_user_id' => auth()->id(),
                        'user_name' => auth()->user()->name,
                        'user_avatar' => auth()->user()->avatar,
                        'comment' => $commentPreview
                    ]
                );
            }
        }

        return response()->json($comment->load('user'), 201);
    }

    /**
     * Toggle Like on Comment
     */
    public function toggleCommentLike($commentId)
    {
        $comment = DocumentComment::findOrFail($commentId);
        // Check access to document? 
        // Ideally yes, but for now assuming if you have the ID you might have access.
        // Better:
        $this->authorizeView(Document::findOrFail($comment->document_id));

        $userId = auth()->id();

        $like = DB::table('comment_likes')
            ->where('comment_id', $commentId)
            ->where('user_id', $userId)
            ->first();

        if ($like) {
            DB::table('comment_likes')
                ->where('comment_id', $commentId)
                ->where('user_id', $userId)
                ->delete();
            $liked = false;
        } else {
            DB::table('comment_likes')->insert([
                'comment_id' => $commentId,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $liked = true;

            // Notify comment owner
            if ($comment->user_id && intval($comment->user_id) !== intval($userId)) {
                $doc = Document::find($comment->document_id);
                $docTitle = $doc ? $doc->title : 'document';

                \App\Models\Notification::notify(
                    $comment->user_id,
                    'comment_like',
                    'New Like!',
                    auth()->user()->name . ' liked your comment in "' . $docTitle . '"',
                    '/doc/' . $comment->document_id . '?panel=comments',
                    [
                        'document_id' => $comment->document_id,
                        'comment_id' => $comment->id,
                        'triggered_by_user_id' => $userId,
                        'user_name' => auth()->user()->name,
                        'user_avatar' => auth()->user()->avatar,
                    ]
                );
            }
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $comment->likes()->count()
        ]);
    }

    /**
     * Delete a comment
     */
    public function destroyDocumentComment($commentId)
    {
        $comment = DocumentComment::findOrFail($commentId);

        // Only allow owner or admin to delete
        if ($comment->user_id !== auth()->id() && !(auth()->user() && auth()->user()->isAdmin())) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted successfully']);
    }

    /**
     * Update a comment
     */
    public function updateDocumentComment(Request $request, $commentId)
    {
        $comment = DocumentComment::findOrFail($commentId);

        // Only allow owner or admin to edit
        if ($comment->user_id !== auth()->id() && !(auth()->user() && auth()->user()->isAdmin())) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->update([
            'content' => $request->input('content'),
        ]);

        $comment->load('user:id,name');

        return response()->json([
            'id' => $comment->id,
            'content' => $comment->content,
            'user' => $comment->user ? ['id' => $comment->user->id, 'name' => $comment->user->name] : null,
            'created_at' => $comment->created_at,
        ]);
    }

    // ================== Interactions ==================

    public function toggleStar(Request $request, $type, $id)
    {
        try {
            \Illuminate\Support\Facades\Log::info("Toggle Star Request: type={$type}, id={$id}, user=" . auth()->id());

            $userId = auth()->id();
            // Handle both singular and plural forms
            $isCollection = in_array($type, ['collection', 'collections']);

            if ($isCollection) {
                $model = Collection::find($id);
            } else {
                $model = Document::find($id);
            }

            if (!$model) {
                return response()->json(['message' => 'Not found'], 404);
            }

            $favorite = $model->favorites()->where('user_id', $userId)->first();

            if ($favorite) {
                $favorite->delete();
                $isStarred = false;
            } else {
                $model->favorites()->create(['user_id' => $userId]);
                $isStarred = true;

                // Notify owner if not self
                try {
                    $ownerId = $model->created_by;
                    if ($ownerId && intval($ownerId) !== intval($userId)) {
                        $itemName = $isCollection ? $model->name : $model->title;
                        \App\Models\Notification::notify(
                            $ownerId,
                            'star',
                            'New Star!',
                            auth()->user()->name . ' starred your ' . ($isCollection ? 'collection' : 'document') . ' "' . $itemName . '"',
                            ($isCollection ? '/collection/' : '/doc/') . $id,
                            [
                                'triggered_by_user_id' => $userId,
                                'user_name' => auth()->user()->name,
                                'user_avatar' => auth()->user()->avatar,
                                'item_id' => $id,
                                'item_type' => $type
                            ]
                        );
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Notification Error (Star): " . $e->getMessage());
                }
            }

            return response()->json(['is_starred' => $isStarred]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Toggle Star Error: " . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function toggleSubscribe(Request $request, $type, $id)
    {
        try {
            \Illuminate\Support\Facades\Log::info("Toggle Subscribe Request: type={$type}, id={$id}, user=" . auth()->id());

            $userId = auth()->id();
            // Handle both singular and plural forms
            $isCollection = in_array($type, ['collection', 'collections']);

            if ($isCollection) {
                $model = Collection::find($id);
            } else {
                $model = Document::find($id);
            }

            if (!$model) {
                return response()->json(['message' => 'Not found'], 404);
            }

            $subscription = $model->subscriptions()->where('user_id', $userId)->first();

            if ($subscription) {
                $subscription->delete();
                $isSubscribed = false;
            } else {
                $model->subscriptions()->create(['user_id' => $userId]);
                $isSubscribed = true;

                // Notify owner if not self
                try {
                    $ownerId = $model->created_by;
                    if ($ownerId && intval($ownerId) !== intval($userId)) {
                        $itemName = $isCollection ? $model->name : $model->title;
                        \App\Models\Notification::notify(
                            $ownerId,
                            'subscribe',
                            'New Subscriber!',
                            auth()->user()->name . ' subscribed to your ' . ($isCollection ? 'collection' : 'document') . ' "' . $itemName . '"',
                            ($isCollection ? '/collection/' : '/doc/') . $id,
                            [
                                'triggered_by_user_id' => $userId,
                                'user_name' => auth()->user()->name,
                                'user_avatar' => auth()->user()->avatar,
                                'item_id' => $id,
                                'item_type' => $type
                            ]
                        );
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error("Notification Error (Subscribe): " . $e->getMessage());
                }
            }

            return response()->json(['is_subscribed' => $isSubscribed]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Toggle Subscribe Error: " . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function getFavorites()
    {
        $userId = auth()->id();

        $collections = Collection::whereHas('favorites', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['createdBy', 'updatedBy'])->get()->map(function ($c) {
            $c->type = 'collection';
            $c->is_starred = true;
            return $c;
        });

        $documents = Document::whereHas('favorites', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['collection', 'createdBy', 'updatedBy'])->get()->map(function ($d) {
            $d->type = 'document';
            $d->is_starred = true;
            // Ensure title fallback
            if (!$d->title)
                $d->title = 'Untitled';
            return $d;
        });

        // Merge and sort by updated_at desc
        $merged = $collections->merge($documents)->sortByDesc('updated_at')->values();

        return response()->json($merged);
    }

    public function getSubscriptions()
    {
        $userId = auth()->id();

        $collections = Collection::whereHas('subscriptions', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['createdBy', 'updatedBy'])->get()->map(function ($c) {
            $c->type = 'collection';
            $c->is_subscribed = true;
            return $c;
        });

        $documents = Document::whereHas('subscriptions', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['collection', 'createdBy', 'updatedBy'])->get()->map(function ($d) {
            $d->type = 'document';
            $d->is_subscribed = true;
            if (!$d->title)
                $d->title = 'Untitled';
            return $d;
        });

        $merged = $collections->merge($documents)->sortByDesc('updated_at')->values();

        return response()->json($merged);
    }

    public function togglePin(Request $request, $type, $id)
    {
        $userId = auth()->id();
        $isCollection = in_array($type, ['collection', 'collections']);
        $model = $isCollection ? Collection::findOrFail($id) : Document::findOrFail($id);

        $pin = $model->pins()->where('user_id', $userId)->first();

        if ($pin) {
            $pin->delete();
            $isPinned = false;
        } else {
            $model->pins()->create(['user_id' => $userId]);
            $isPinned = true;
        }

        return response()->json(['is_pinned' => $isPinned]);
    }

    public function getPinned()
    {
        $userId = auth()->id();

        $collections = Collection::whereHas('pins', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['createdBy:id,name'])->get()->map(function ($c) {
            $c->type = 'collection';
            $c->is_pinned = true;
            return $c;
        });

        $documents = Document::whereHas('pins', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['collection:id,name', 'createdBy:id,name'])->get()->map(function ($d) {
            $d->type = 'document';
            $d->is_pinned = true;
            if (!$d->title)
                $d->title = 'Untitled';
            return $d;
        });

        $merged = $collections->merge($documents)->sortBy('name')->values();

        return response()->json($merged);
    }

    // ================== Public Share Link ==================

    /**
     * Generate or return existing share link for a collection
     */
    public function getShareLink($id)
    {
        $collection = Collection::findOrFail($id);

        // Only owner can generate share link
        if ($collection->created_by !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Generate token if not exists
        if (!$collection->share_token) {
            $collection->generateShareToken();
        }

        return response()->json([
            'share_token' => $collection->share_token,
            'share_url' => config('app.frontend_url', 'http://localhost:3000') . '/public/collection/' . $collection->share_token
        ]);
    }

    /**
     * Revoke share link
     */
    public function revokeShareLink($id)
    {
        $collection = Collection::findOrFail($id);

        // Only owner can revoke
        if ($collection->created_by !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $collection->revokeShareToken();

        return response()->json(['message' => 'Share link revoked']);
    }

    /**
     * Show collection publicly (no auth required)
     */
    public function showPublic($token)
    {
        $collection = Collection::where('share_token', $token)
            ->with([
                'documents' => function ($q) {
                    // Only show published documents
                    $q->where('is_published', true)
                        ->where('is_archived', false)
                        ->whereNull('parent_id');
                },
                'documents.childrenRecursive' => function ($q) {
                    $q->where('is_published', true);
                },
                'createdBy:id,name,avatar'
            ])
            ->firstOrFail();

        // Map for frontend
        $collection->can_edit = false;
        $collection->user_role = 'public_viewer';

        return response()->json($collection);
    }

    /**
     * Show document publicly (no auth required) - only if published
     */
    public function showPublicDocument($id)
    {
        $document = Document::where('id', $id)
            ->where('is_published', true)
            ->where('is_archived', false)
            ->with([
                'collection:id,name,icon,color,icon_type',
                'createdBy:id,name,avatar',
                'children' => function ($q) {
                    $q->where('is_published', true)->where('is_archived', false);
                }
            ])
            ->firstOrFail();

        // Set read-only permissions
        $document->can_edit = false;
        $document->user_role = 'public_viewer';

        return response()->json($document);
    }
    // Explicit wrappers for clearer routing
    public function starDocument(Request $request, $id)
    {
        \Illuminate\Support\Facades\Log::info("DEBUG: starDocument hit. ID: " . $id);
        return $this->toggleStar($request, 'document', $id);
    }
    public function starCollection(Request $request, $id)
    {
        \Illuminate\Support\Facades\Log::info("DEBUG: starCollection hit. ID: " . $id);
        return $this->toggleStar($request, 'collection', $id);
    }
    public function subscribeDocument(Request $request, $id)
    {
        return $this->toggleSubscribe($request, 'document', $id);
    }
    public function subscribeCollection(Request $request, $id)
    {
        return $this->toggleSubscribe($request, 'collection', $id);
    }
}
