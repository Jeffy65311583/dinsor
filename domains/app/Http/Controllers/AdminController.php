<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Document;
use App\Models\Collection;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Check if user is admin
     */
    private function checkAdmin()
    {
        /** @var \App\Models\User|null $user */
        $user = auth()->user();

        if (!$user || !$user->isAdmin()) {
            abort(403, 'Admin access required'); // Fixed: Admin access required
        }
    }

    /**
     * Get system statistics
     */
    public function getStats()
    {
        $this->checkAdmin();

        return response()->json([
            'users' => [
                'total' => User::count(),
                'admins' => User::where('status', 'admin')->count(),
                'leads' => User::where('status', 'lead')->count(),
                'members' => User::where('status', 'member')->count(),
                'recent' => User::where('created_at', '>=', now()->subDays(7))->count(),
            ],
            'documents' => [
                'total' => Document::count(),
                'published' => Document::where('is_published', true)->count(),
                'archived' => Document::onlyTrashed()->count(),
                'recent' => Document::where('created_at', '>=', now()->subDays(7))->count(),
            ],
            'collections' => [
                'total' => Collection::whereNull('deleted_at')->count(),
                'public' => Collection::whereNull('deleted_at')->where('is_public', true)->count(),
                'recent' => Collection::whereNull('deleted_at')->where('created_at', '>=', now()->subDays(7))->count(),
            ],
            'teams' => [
                'total' => Team::count(),
                'members' => User::whereNotNull('team_id')->count(),
                'recent' => Team::where('created_at', '>=', now()->subDays(7))->count(),
            ],
        ]);
    }

    /**
     * Get all users
     */
    public function getUsers(Request $request)
    {
        $this->checkAdmin();

        $query = User::query();

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('range') && $request->range === 'week') {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        // Filter by department
        if ($request->has('department_id') && $request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        $users = $query->orderBy('created_at', 'desc')
            ->select(['id', 'name', 'first_name', 'last_name', 'email', 'status', 'role', 'phone', 'avatar', 'created_at'])
            ->paginate($request->get('per_page', 20));

        return response()->json($users);
    }

    /**
     * Get single user
     */
    public function getUser($id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    /**
     * Create a new user
     */
    public function storeUser(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'status' => 'nullable|in:member,lead,admin',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'first_name' => $validated['first_name'] ?? null,
            'last_name' => $validated['last_name'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'] ?? 'member',
            'email_verified_at' => now(),
        ]);

        return response()->json($user, 201);
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, $id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'status' => 'nullable|in:member,lead,admin',
        ]);

        // Update basic fields
        if (isset($validated['name']))
            $user->name = $validated['name'];
        if (isset($validated['first_name']))
            $user->first_name = $validated['first_name'];
        if (isset($validated['last_name']))
            $user->last_name = $validated['last_name'];
        if (isset($validated['email']))
            $user->email = $validated['email'];
        if (isset($validated['status']))
            $user->status = $validated['status'];

        // Update password only if provided and not empty
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json($user);
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);

        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Cannot delete yourself'], 400);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }

    /**
     * Get all content (documents + collections)
     */
    public function getAllContent(Request $request)
    {
        $this->checkAdmin();

        $type = $request->get('type', 'all');

        $search = $request->get('search', '');
        $userId = $request->get('user_id');
        $range = $request->get('range');

        $result = [];

        if ($type === 'all' || $type === 'documents') {
            $docsQuery = Document::with(['createdBy:id,name', 'collection:id,name'])
                ->where('is_archived', false)
                ->whereNull('deleted_at') // Explicit check
                ->where(function ($q) {
                    // Include if no parent collection OR parent collection exists and is not deleted
                    $q->whereNull('collection_id')
                        ->orWhereHas('collection');
                })
                ->select(['id', 'title', 'collection_id', 'created_by', 'is_published', 'created_at', 'updated_at']);

            if ($search) {
                $docsQuery->where('title', 'like', "%{$search}%");
            }
            if ($userId) {
                $docsQuery->where('created_by', $userId);
            }
            if ($range === 'week') {
                $docsQuery->where('created_at', '>=', now()->subDays(7));
            }

            $result['documents'] = $docsQuery->orderBy('updated_at', 'desc')->limit(50)->get();
        }

        if ($type === 'all' || $type === 'collections') {
            $collectionsQuery = Collection::with(['createdBy:id,name'])
                ->where('is_archived', false)  // Filter out archived/trashed
                ->whereNull('deleted_at') // Explicit check
                ->where(function ($q) {
                    // Include if no parent collection OR parent collection exists and is not deleted
                    $q->whereNull('parent_id')
                        ->orWhereHas('parent');
                });

            if ($search) {
                $collectionsQuery->where('name', 'like', "%{$search}%");
            }
            if ($userId) {
                $collectionsQuery->where('created_by', $userId);
            }
            if ($range === 'week') {
                $collectionsQuery->where('created_at', '>=', now()->subDays(7));
            }

            $result['collections'] = $collectionsQuery->orderBy('updated_at', 'desc')->limit(50)->get();
        }

        return response()->json($result);
    }

    /**
     * Get activity logs (system-wide)
     */
    public function getActivityLogs(Request $request)
    {
        $this->checkAdmin();

        $query = \App\Models\ActivityLog::with(['user:id,name,avatar'])
            ->orderBy('created_at', 'desc');

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by entity type
        if ($request->has('type') && $request->type && $request->type !== 'all') {
            if (in_array($request->type, ['login', 'password_reset', 'password_updated'])) {
                $query->where('action', $request->type);
            } else {
                $typeMap = [
                    'document' => 'App\Models\Document',
                    'collection' => 'App\Models\Collection',
                    'user' => 'App\Models\User',
                    'creative_asset' => 'App\Models\CreativeAsset',
                ];
                if (isset($typeMap[$request->type])) {
                    $query->where('loggable_type', $typeMap[$request->type]);
                }
            }
        }

        // Filter by action
        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }

        // Filter by date range
        if ($request->has('range') && $request->range === 'week') {
            $query->where('created_at', '>=', now()->subDays(7));
        }

        $activities = $query->limit(100)
            ->get()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'action' => $activity->action,
                    'user' => $activity->user,
                    'entity_type' => $activity->entity_type,
                    'entity_type_label' => $activity->entity_type_label,
                    'subject_name' => $activity->subject_name,
                    'loggable_id' => $activity->loggable_id,
                    'changes' => $activity->changes,
                    'created_at' => $activity->created_at,
                ];
            });

        return response()->json($activities);
    }

    /**
     * Get popular content (most recently updated documents)
     */
    public function getPopularContent()
    {
        $this->checkAdmin();

        $documents = Document::with(['createdBy:id,name,avatar', 'collection:id,name'])
            ->select(['id', 'title', 'collection_id', 'created_by', 'is_published', 'updated_at'])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'title' => $doc->title ?? 'Untitled',
                    'is_published' => $doc->is_published,
                    'collection' => $doc->collection?->name ?? 'No Collection',
                    'updated_at' => $doc->updated_at,
                    'author' => [
                        'name' => $doc->createdBy?->name ?? 'Unknown',
                        'avatar' => $doc->createdBy?->avatar,
                    ],
                ];
            });

        return response()->json($documents);
    }

    /**
     * Test Update method
     */
    public function testUpdate(Request $request, $id)
    {
        // Simple debug response
        return response()->json([
            'status' => 'success',
            'message' => 'Controller Method OK',
            'id' => $id,
            'received_input' => $request->all()
        ]);
    }
}
