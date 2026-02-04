<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Route::get('/debug-archive/{id}', function ($id) {
    try {
        $doc = \App\Models\Document::findOrFail($id);
        $before = $doc->is_archived;
        $updated = $doc->update([
            'is_archived' => true,
            'archive_category_id' => 1 // Assuming 1 exists, or check DB
        ]);

        // Force refresh from DB
        $fresh = $doc->fresh();

        return [
            'id' => $id,
            'before' => $before,
            'updated_result' => $updated,
            'after_fresh' => $fresh->is_archived,
            'after_fresh_cat' => $fresh->archive_category_id,
            'all_data' => $fresh->toArray()
        ];
    } catch (\Exception $e) {
        return ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()];
    }
});

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Password Reset Routes
use App\Http\Controllers\Api\PasswordResetController;

Route::post('/password/email', [PasswordResetController::class, 'sendResetLink']);
Route::post('/password/reset', [PasswordResetController::class, 'reset']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user()->load('department');
});

use App\Http\Controllers\Api\ProfileController;

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/user/profile', [ProfileController::class, 'update']);
    Route::post('/user/avatar', [ProfileController::class, 'updateAvatar']);

    // Departments CRUD
    Route::get('/departments', function () {
        return \App\Models\Department::withCount('users')->orderBy('name')->get();
    });
    Route::post('/departments', function (Request $request) {
        $request->validate(['name' => 'required|string|max:255']);
        $dept = \App\Models\Department::create(['name' => $request->name]);
        return response()->json($dept->load('users'), 201);
    });
    Route::get('/departments/{id}', function ($id) {
        return \App\Models\Department::with('users:id,name,email,avatar,status,department_id')->findOrFail($id);
    });
    Route::put('/departments/{id}', function (Request $request, $id) {
        $request->validate(['name' => 'required|string|max:255']);
        $dept = \App\Models\Department::findOrFail($id);
        $dept->update(['name' => $request->name]);
        return response()->json($dept);
    });
    Route::delete('/departments/{id}', function ($id) {
        $dept = \App\Models\Department::findOrFail($id);
        // Remove department_id from users before deleting
        \App\Models\User::where('department_id', $id)->update(['department_id' => null]);
        $dept->delete();
        return response()->json(['message' => 'Deleted']);
    });

    // DEBUG LOGS
    Route::get('/debug/logs', function () {
        return \App\Models\ActivityLog::latest()->take(20)->get()->map(function ($log) {
            return [
                'id' => $log->id,
                'loggable_type' => $log->loggable_type, // Crucial: see exact string
                'loggable_id' => $log->loggable_id,
                'action' => $log->action,
                'user_id' => $log->user_id,
                'user' => $log->user,
            ];
        });
    });
    Route::put('/user/font', function (Request $request) {
        $request->validate(['font' => 'required|in:small,medium,large']);

        $user = $request->user();
        $user->font_preference = $request->font;
        $user->save();

        return response()->json(['font_preference' => $user->font_preference]);
    });
    Route::put('/user/theme', function (Request $request) {
        $request->validate(['theme' => 'required|in:light,dark,system']);

        $user = $request->user();
        $user->theme_preference = $request->theme;
        $user->save();

        return response()->json(['theme_preference' => $user->theme_preference]);
    });
    Route::put('/user/locale', function (Request $request) {
        $request->validate(['locale' => 'required|in:th,en']);
        $request->user()->update(['locale' => $request->input('locale')]);
        return response()->json(['locale' => $request->input('locale')]);
    });
    Route::put('/user/password', function (Request $request) {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 422);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        // Log password change
        \App\Models\ActivityLog::log(
            \App\Models\User::class,
            $user->id,
            'password_updated',
            $user->name,
            null,
            ['ip' => $request->ip()],
            $user->id
        );

        return response()->json(['message' => 'Password updated successfully']);
    });
    Route::get('/users/search', [App\Http\Controllers\Api\UserController::class, 'search']);
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'search']);

    // Members listing (for settings page)
    Route::get('/members', function () {
        return \App\Models\User::select('id', 'name', 'email', 'role', 'status', 'location', 'avatar', 'created_at')
            ->orderBy('name')
            ->get();
    });

    // Member Management
    Route::put('/members/{id}', [App\Http\Controllers\Api\MemberController::class, 'update']);
    Route::delete('/members/{id}', [App\Http\Controllers\Api\MemberController::class, 'destroy']);

    // Activity Logs (for all authenticated users)
    Route::get('/activity-logs', function (Request $request) {
        $user = $request->user();

        $query = \App\Models\ActivityLog::with(['user:id,name,avatar'])
            ->orderBy('created_at', 'desc');

        // In Settings page, all users only see their own activities
        // Admin can see all logs via /api/admin/activity-logs endpoint
        $query->where('user_id', $user->id);

        // Filter by entity type
        if ($request->has('type') && $request->type && $request->type !== 'all') {
            $typeMap = [
                'document' => 'App\Models\Document',
                'collection' => 'App\Models\Collection',
                'team' => 'App\Models\Team',
                'user' => 'App\Models\User',
                'creative_category' => 'App\Models\CreativeCategory',
                'creative_asset' => 'App\Models\CreativeAsset',
            ];
            if (isset($typeMap[$request->type])) {
                $query->where('loggable_type', $typeMap[$request->type]);
            }
        }

        $activities = $query->limit(200)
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
    });

    // Shared Links - Documents and Collections that have been shared by the current user
    Route::get('/shared-links', function (Request $request) {
        $user = $request->user();

        // Get documents with public_token (shared) created by current user
        $sharedDocs = \App\Models\Document::whereNotNull('public_token')
            ->where('created_by', $user->id)
            ->with(['createdBy:id,name,avatar'])
            ->select(['id', 'title', 'public_token', 'created_by', 'created_at', 'updated_at'])
            ->withCount('views')
            ->get()
            ->map(function ($doc) {
                return [
                    'id' => 'doc_' . $doc->id,
                    'doc_id' => $doc->id,
                    'name' => $doc->title ?? 'Untitled',
                    'target_type' => 'document',
                    'url' => config('app.url') . '/public/' . $doc->public_token,
                    'views' => $doc->views_count ?? 0,
                    'created_at' => $doc->created_at,
                    'expires_at' => null,
                    'has_password' => false,
                    'allow_download' => true,
                    'shared_by' => $doc->createdBy ? [
                        'id' => $doc->createdBy->id,
                        'name' => $doc->createdBy->name,
                        'avatar' => $doc->createdBy->avatar
                    ] : null
                ];
            });

        // Get collections with share token (shared) created by current user
        $sharedCollections = \App\Models\Collection::whereNotNull('share_token')
            ->where('created_by', $user->id)
            ->with(['createdBy:id,name,avatar'])
            ->select(['id', 'name', 'share_token', 'created_by', 'created_at'])
            ->get()
            ->map(function ($col) {
                return [
                    'id' => 'col_' . $col->id,
                    'collection_id' => $col->id,
                    'name' => $col->name ?? 'Untitled Collection',
                    'target_type' => 'collection',
                    'url' => config('app.url') . '/s/' . $col->share_token,
                    'views' => 0,
                    'created_at' => $col->created_at,
                    'expires_at' => null,
                    'has_password' => false,
                    'allow_download' => true,
                    'shared_by' => $col->createdBy ? [
                        'id' => $col->createdBy->id,
                        'name' => $col->createdBy->name,
                        'avatar' => $col->createdBy->avatar
                    ] : null
                ];
            });

        // Merge and sort by created_at desc
        $allLinks = $sharedDocs->concat($sharedCollections)
            ->sortByDesc('created_at')
            ->values();

        return response()->json($allLinks);
    });

    // Admin Routes
    Route::post('/admin/users', [AuthController::class, 'createUser']);

    // Admin Panel Routes
    Route::prefix('admin')->group(function () {
        Route::get('/stats', [App\Http\Controllers\AdminController::class, 'getStats']);
        Route::get('/users', [App\Http\Controllers\AdminController::class, 'getUsers']);
        Route::get('/users/{id}', [App\Http\Controllers\AdminController::class, 'getUser']);
        Route::put('/users/{id}', [App\Http\Controllers\AdminController::class, 'updateUser']);
        Route::delete('/users/{id}', [App\Http\Controllers\AdminController::class, 'deleteUser']);
        Route::get('/content', [App\Http\Controllers\AdminController::class, 'getAllContent']);
        Route::get('/logs', [App\Http\Controllers\AdminController::class, 'getActivityLogs']);
        Route::get('/popular-content', [App\Http\Controllers\AdminController::class, 'getPopularContent']);

        // Teams Management
        Route::get('/teams', [App\Http\Controllers\TeamController::class, 'index']);
        Route::post('/teams', [App\Http\Controllers\TeamController::class, 'store']);
        Route::get('/teams/{id}', [App\Http\Controllers\TeamController::class, 'show']);
        Route::put('/teams/{id}', [App\Http\Controllers\TeamController::class, 'update']);
        Route::delete('/teams/{id}', [App\Http\Controllers\TeamController::class, 'destroy']);
        Route::post('/teams/{teamId}/users', [App\Http\Controllers\TeamController::class, 'addUser']);
        Route::delete('/teams/{teamId}/users/{userId}', [App\Http\Controllers\TeamController::class, 'removeUser']);
        Route::put('/teams/{teamId}/users/{userId}/role', [App\Http\Controllers\TeamController::class, 'updateUserRole']);
    });
});

//speaker
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\SpeakerCategoryController;

// Speaker Categories
Route::get('/speaker-categories', [SpeakerCategoryController::class, 'index']);
Route::post('/speaker-categories', [SpeakerCategoryController::class, 'store']);
Route::get('/speaker-categories/{id}', [SpeakerCategoryController::class, 'show']);
Route::get('/speaker-categories/slug/{slug}', [SpeakerCategoryController::class, 'showBySlug']);
Route::put('/speaker-categories/{id}', [SpeakerCategoryController::class, 'update']);
Route::delete('/speaker-categories/{id}', [SpeakerCategoryController::class, 'destroy']);

// Speakers
// Speaker Trash (must be before apiResource to avoid {id} matching "trash")
Route::get('/speakers/trash', [SpeakerController::class, 'trash']);
Route::post('/speakers/{id}/restore', [SpeakerController::class, 'restore']);
Route::delete('/speakers/{id}/force-delete', [SpeakerController::class, 'forceDelete']);

// Speakers CRUD
Route::apiResource('speakers', SpeakerController::class);
Route::post('/speakers/{id}', [SpeakerController::class, 'update']); // Keep specific POST update for file upload support (method spoofing)

//creative
use App\Http\Controllers\CreativeController;

// Public Creative Routes (Read-only, no auth required)
Route::prefix('creative')->group(function () {
    Route::get('/categories', [CreativeController::class, 'categories']);
    Route::get('/assets/slug/{slug}', [CreativeController::class, 'assets']);
    Route::get('/formats', [CreativeController::class, 'getFormats']);
    Route::get('/platforms', [CreativeController::class, 'getPlatforms']);
});

// Protected Creative Routes (Write operations, auth required for logging)
Route::middleware('auth:sanctum')->prefix('creative')->group(function () {
    Route::post('/categories', [CreativeController::class, 'addCategory']);
    Route::put('/categories/{id}', [CreativeController::class, 'updateCategory']);
    Route::delete('/categories/{id}', [CreativeController::class, 'deleteCategory']);

    Route::post('/assets', [CreativeController::class, 'storeAsset']);
    Route::post('/designs', [CreativeController::class, 'storeDesign']);
    Route::put('/assets/{id}', [CreativeController::class, 'updateAsset']);
    Route::delete('/assets/{id}', [CreativeController::class, 'deleteAsset']);

    Route::post('/formats', [CreativeController::class, 'addFormat']);
    Route::put('/formats/{id}', [CreativeController::class, 'updateFormat']);
    Route::delete('/formats/{id}', [CreativeController::class, 'deleteFormat']);

    Route::post('/platforms', [CreativeController::class, 'addPlatform']);
    Route::delete('/platforms/{id}', [CreativeController::class, 'deletePlatform']);

    // Trash Management
    Route::get('/trash/assets', [CreativeController::class, 'getTrashedAssets']);
    Route::get('/trash/categories', [CreativeController::class, 'getTrashedCategories']);
    Route::post('/trash/assets/{id}/restore', [CreativeController::class, 'restoreAsset']);
    Route::post('/trash/categories/{id}/restore', [CreativeController::class, 'restoreCategory']);
    Route::delete('/trash/assets/{id}', [CreativeController::class, 'forceDeleteAsset']);
    Route::delete('/trash/categories/{id}', [CreativeController::class, 'forceDeleteCategory']);
});

// Uploads
use App\Http\Controllers\Api\UploadController;

Route::middleware('auth:sanctum')->post('/upload', [UploadController::class, 'store']);

// Collections & Documents (protected routes)
use App\Http\Controllers\CollectionController;

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('collections')->group(function () {
        Route::get('/', [CollectionController::class, 'index']);
        Route::post('/', [CollectionController::class, 'store']);
        Route::get('/{id}', [CollectionController::class, 'show']);
        Route::put('/{id}', [CollectionController::class, 'update']);
        Route::delete('/{id}', [CollectionController::class, 'destroy']);
        Route::post('/{id}/share', [CollectionController::class, 'share']);
        Route::get('/{id}/documents', [CollectionController::class, 'getDocuments']);

        // Share Link
        Route::get('/{id}/share-link', [CollectionController::class, 'getShareLink']);
        Route::delete('/{id}/share-link', [CollectionController::class, 'revokeShareLink']);

        // Members
        Route::get('/{id}/members', [App\Http\Controllers\CollectionMemberController::class, 'index']);
        Route::post('/{id}/members', [App\Http\Controllers\CollectionMemberController::class, 'store']);
        Route::put('/{id}/members/{userId}', [App\Http\Controllers\CollectionMemberController::class, 'update']);
        Route::delete('/{id}/members/{userId}', [App\Http\Controllers\CollectionMemberController::class, 'destroy']);


        // Actions
        Route::post('/{id}/star', [CollectionController::class, 'starCollection']);
        Route::post('/{id}/subscribe', [CollectionController::class, 'subscribeCollection']);

        // Group (Department) Permissions
        Route::get('/{id}/departments', [App\Http\Controllers\CollectionDepartmentController::class, 'index']);
        Route::post('/{id}/departments', [App\Http\Controllers\CollectionDepartmentController::class, 'store']);
        Route::delete('/{id}/departments/{departmentId}', [App\Http\Controllers\CollectionDepartmentController::class, 'destroy']);
    });

    Route::prefix('documents')->group(function () {
        Route::get('/', [CollectionController::class, 'getAllDocuments']);
        Route::post('/', [CollectionController::class, 'storeDocument']);
        Route::get('/{id}', [CollectionController::class, 'showDocument']);
        Route::put('/{id}', [CollectionController::class, 'updateDocument']);
        Route::delete('/{id}', [CollectionController::class, 'destroyDocument']);
        Route::get('/{id}/activities', [CollectionController::class, 'getDocumentActivities']);
        Route::post('/{id}/heartbeat', [CollectionController::class, 'heartbeat']);

        // Comments
        Route::get('/{id}/comments', [CollectionController::class, 'getDocumentComments']);
        Route::post('/{id}/comments', [CollectionController::class, 'storeDocumentComment']);
        Route::put('/comments/{commentId}', [CollectionController::class, 'updateDocumentComment']);
        Route::delete('/comments/{commentId}', [CollectionController::class, 'destroyDocumentComment']);
        Route::post('/comments/{commentId}/like', [CollectionController::class, 'toggleCommentLike']);

        // Members (Document-level permissions)
        Route::get('/{id}/members', [App\Http\Controllers\DocumentMemberController::class, 'index']);
        Route::post('/{id}/members', [App\Http\Controllers\DocumentMemberController::class, 'store']);
        Route::put('/{id}/members/{userId}', [App\Http\Controllers\DocumentMemberController::class, 'update']);
        Route::delete('/{id}/members/{userId}', [App\Http\Controllers\DocumentMemberController::class, 'destroy']);


        // Actions
        Route::post('/{id}/star', [CollectionController::class, 'starDocument']);
        Route::post('/{id}/subscribe', [CollectionController::class, 'subscribeDocument']);

        // Group (Department) Permissions
        Route::get('/{id}/departments', [App\Http\Controllers\DocumentDepartmentController::class, 'index']);
        Route::post('/{id}/departments', [App\Http\Controllers\DocumentDepartmentController::class, 'store']);
        Route::delete('/{id}/departments/{departmentId}', [App\Http\Controllers\DocumentDepartmentController::class, 'destroy']);
    });
});

Route::get('/collections/shared/{token}', [CollectionController::class, 'getShared']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/trash', [CollectionController::class, 'getTrash']);
    Route::post('/favorites', [CollectionController::class, 'getFavorites']); // Changed to POST if needed, but keeping consistent
    Route::get('/favorites', [CollectionController::class, 'getFavorites']); // Duplicate or just verify
    Route::get('/subscriptions', [CollectionController::class, 'getSubscriptions']);

    Route::post('/trash/{type}/{id}/restore', [CollectionController::class, 'restore'])->where('type', 'documents?|collections?');
    Route::delete('/trash/{type}/{id}', [CollectionController::class, 'forceDelete'])->where('type', 'documents?|collections?');

    Route::post('/{type}/{id}/star', [CollectionController::class, 'toggleStar'])->where('type', 'documents?|collections?');
    Route::post('/{type}/{id}/subscribe', [CollectionController::class, 'toggleSubscribe'])->where('type', 'documents?|collections?');
    Route::post('/{type}/{id}/pin', [CollectionController::class, 'togglePin'])->where('type', 'documents?|collections?');
    Route::get('/pinned', [CollectionController::class, 'getPinned']);

    // Tags
    Route::get('/tags', [App\Http\Controllers\TagController::class, 'index']);
    Route::post('/tags', [App\Http\Controllers\TagController::class, 'store']);
    Route::put('/tags/{id}', [App\Http\Controllers\TagController::class, 'update']);
    Route::delete('/tags/{id}', [App\Http\Controllers\TagController::class, 'destroy']);

    // Publishing
    Route::post('/documents/{id}/publish', [App\Http\Controllers\PublicController::class, 'publish']);
    Route::post('/documents/{id}/unpublish', [App\Http\Controllers\PublicController::class, 'unpublish']);

    // Archive
    Route::prefix('archive')->group(function () {
        Route::get('/categories', [App\Http\Controllers\ArchiveController::class, 'categories']);
        Route::post('/categories', [App\Http\Controllers\ArchiveController::class, 'createCategory']);
        Route::delete('/categories/{id}', [App\Http\Controllers\ArchiveController::class, 'deleteCategory']);
        Route::get('/documents', [App\Http\Controllers\ArchiveController::class, 'documents']);
        Route::post('/documents/{id}', [App\Http\Controllers\ArchiveController::class, 'archiveDocument']);
        Route::delete('/documents/{id}', [App\Http\Controllers\ArchiveController::class, 'restoreDocument']);
        Route::delete('/collections/{id}', [App\Http\Controllers\ArchiveController::class, 'restoreCollection']);
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [App\Http\Controllers\NotificationController::class, 'index']);
        Route::get('/unread-count', [App\Http\Controllers\NotificationController::class, 'unreadCount']);
        Route::put('/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead']);
        Route::put('/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
        Route::delete('/{id}', [App\Http\Controllers\NotificationController::class, 'destroy']);
        Route::post('/test-push', [App\Http\Controllers\NotificationController::class, 'sendTestPush']);
    });

    // Push Notifications Subscription
    Route::prefix('push')->group(function () {
        Route::get('/vapid-public-key', [App\Http\Controllers\PushSubscriptionController::class, 'vapidPublicKey']);
        Route::post('/subscribe', [App\Http\Controllers\PushSubscriptionController::class, 'store']);
        Route::post('/unsubscribe', [App\Http\Controllers\PushSubscriptionController::class, 'destroy']);
    });
    // Admin User Management
    Route::prefix('admin')->group(function () {
        Route::get('/users', [\App\Http\Controllers\AdminController::class, 'getUsers']);
        Route::post('/users', [\App\Http\Controllers\AdminController::class, 'storeUser']);
        Route::get('/users/{id}', [\App\Http\Controllers\AdminController::class, 'getUser']);
        Route::put('/users/{id}', [\App\Http\Controllers\AdminController::class, 'updateUser']);
        Route::delete('/users/{id}', [\App\Http\Controllers\AdminController::class, 'deleteUser']);
    });
});

// Public Routes (No Auth)
Route::get('/p/{token}', [App\Http\Controllers\PublicController::class, 'show']);
Route::get('/public/collection/{token}', [CollectionController::class, 'showPublic']);


Route::get('/public/document/{id}', [CollectionController::class, 'showPublicDocument']);
