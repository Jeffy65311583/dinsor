<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\User;
use App\Models\Document;
use App\Models\Collection;
use Illuminate\Support\Facades\Cache;

class PermissionService
{
    /**
     * Check if user can perform action on a resource
     */
    public function can(User $user, string $action, $resource): bool
    {
        if ($resource instanceof Document) {
            return $this->canOnDocument($user, $action, $resource);
        } elseif ($resource instanceof Collection) {
            return $this->canOnCollection($user, $action, $resource);
        }

        return false;
    }

    /**
     * Check permission on a document with inheritance
     */
    public function canOnDocument(User $user, string $action, Document $document): bool
    {
        // Document owner (creator) always has full access
        if ($document->created_by === $user->id) {
            return true;
        }

        // Step 1: Check document-level permission
        $docPermission = $this->getPermission($user->id, 'document', $document->id);
        if ($docPermission) {
            return $docPermission->allows($action);
        }

        // Step 2: Check if document inherits from collection
        if (!$document->inherit_permissions) {
            return false; // Document explicitly does not inherit
        }

        // Step 3: Check collection-level permission
        if ($document->collection_id) {
            return $this->canOnCollection($user, $action, $document->collection);
        }

        return false;
    }

    /**
     * Check permission on a collection
     */
    public function canOnCollection(User $user, string $action, Collection $collection): bool
    {
        // Collection owner (creator) always has full access
        if ($collection->created_by === $user->id) {
            return true;
        }

        // Check collection-level permission
        $colPermission = $this->getPermission($user->id, 'collection', $collection->id);
        if ($colPermission) {
            return $colPermission->allows($action);
        }

        // Check default permission
        $default = $collection->default_permission ?? 'no_access';
        return $this->defaultPermissionAllows($default, $action);
    }

    /**
     * Get permission record for user on resource
     */
    public function getPermission(int $userId, string $resourceType, int $resourceId): ?Permission
    {
        return Permission::where('user_id', $userId)
            ->where('resource_type', $resourceType)
            ->where('resource_id', $resourceId)
            ->first();
    }

    /**
     * Get effective permissions for user on resource
     * Returns array of all actions and whether they're allowed
     */
    public function getEffectivePermissions(User $user, $resource): array
    {
        $actions = [
            'can_view' => false,
            'can_comment' => false,
            'can_edit' => false,
            'can_delete' => false,
            'can_manage_permissions' => false,
        ];

        $isOwner = false;
        $role = null;
        $inherited = false;

        if ($resource instanceof Document) {
            // Check if user is creator
            if ($resource->created_by === $user->id) {
                $isOwner = true;
                $role = 'owner';
                $actions = Permission::ROLE_ACTIONS['owner'];
            } else {
                // Check document-level permission
                $docPerm = $this->getPermission($user->id, 'document', $resource->id);
                if ($docPerm) {
                    $actions = $docPerm->getEffectiveActions();
                    $role = $docPerm->role;
                } elseif ($resource->inherit_permissions && $resource->collection_id) {
                    // Inherit from collection
                    $colPerm = $this->getPermission($user->id, 'collection', $resource->collection_id);
                    if ($colPerm) {
                        $actions = $colPerm->getEffectiveActions();
                        $role = $colPerm->role;
                        $inherited = true;
                    } elseif ($resource->collection) {
                        // Use collection default
                        $default = $resource->collection->default_permission ?? 'no_access';
                        $actions = $this->getActionsFromDefault($default);
                        $inherited = true;
                    }
                }
            }
        } elseif ($resource instanceof Collection) {
            if ($resource->created_by === $user->id) {
                $isOwner = true;
                $role = 'owner';
                $actions = Permission::ROLE_ACTIONS['owner'];
            } else {
                $colPerm = $this->getPermission($user->id, 'collection', $resource->id);
                if ($colPerm) {
                    $actions = $colPerm->getEffectiveActions();
                    $role = $colPerm->role;
                } else {
                    $default = $resource->default_permission ?? 'no_access';
                    $actions = $this->getActionsFromDefault($default);
                }
            }
        }

        return [
            'is_owner' => $isOwner,
            'role' => $role,
            'inherited' => $inherited,
            ...$actions,
        ];
    }

    /**
     * Grant permission to user on resource
     */
    public function grant(User $user, $resource, string $role, ?array $overrides = null): Permission
    {
        $resourceType = $resource instanceof Document ? 'document' : 'collection';
        $resourceId = $resource->id;

        $data = [
            'user_id' => $user->id,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'role' => $role,
        ];

        // Apply individual overrides if provided
        if ($overrides) {
            foreach (['can_view', 'can_comment', 'can_edit', 'can_delete', 'can_manage_permissions'] as $field) {
                if (isset($overrides[$field])) {
                    $data[$field] = $overrides[$field];
                }
            }
        }

        return Permission::updateOrCreate(
            [
                'user_id' => $user->id,
                'resource_type' => $resourceType,
                'resource_id' => $resourceId,
            ],
            $data
        );
    }

    /**
     * Revoke permission from user on resource
     */
    public function revoke(User $user, $resource): bool
    {
        $resourceType = $resource instanceof Document ? 'document' : 'collection';

        return Permission::where('user_id', $user->id)
            ->where('resource_type', $resourceType)
            ->where('resource_id', $resource->id)
            ->delete() > 0;
    }

    /**
     * Get all permissions for a resource
     */
    public function getResourcePermissions($resource): \Illuminate\Database\Eloquent\Collection
    {
        $resourceType = $resource instanceof Document ? 'document' : 'collection';

        return Permission::where('resource_type', $resourceType)
            ->where('resource_id', $resource->id)
            ->with('user')
            ->get();
    }

    /**
     * Check if default permission level allows an action
     */
    private function defaultPermissionAllows(string $default, string $action): bool
    {
        $allowed = match ($default) {
            'edit' => ['view', 'comment', 'edit'],
            'comment' => ['view', 'comment'],
            'view' => ['view'],
            default => [],
        };

        return in_array($action, $allowed);
    }

    /**
     * Convert default permission to action array
     */
    private function getActionsFromDefault(string $default): array
    {
        return match ($default) {
            'edit' => [
                'can_view' => true,
                'can_comment' => true,
                'can_edit' => true,
                'can_delete' => false,
                'can_manage_permissions' => false,
            ],
            'comment' => [
                'can_view' => true,
                'can_comment' => true,
                'can_edit' => false,
                'can_delete' => false,
                'can_manage_permissions' => false,
            ],
            'view' => [
                'can_view' => true,
                'can_comment' => false,
                'can_edit' => false,
                'can_delete' => false,
                'can_manage_permissions' => false,
            ],
            default => [
                'can_view' => false,
                'can_comment' => false,
                'can_edit' => false,
                'can_delete' => false,
                'can_manage_permissions' => false,
            ],
        };
    }
}
