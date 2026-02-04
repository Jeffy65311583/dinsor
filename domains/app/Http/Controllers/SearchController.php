<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Collection;
use App\Models\User;
use App\Models\Speaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        try {
            $query = $request->input('q');
            $type = $request->input('type', 'all'); // all, documents, collections, people, speakers

            $user = Auth::user();
            if (!$user) {
                return response()->json(['message' => 'User not found or not authenticated'], 401);
            }
            $results = [];

            // Search Documents
            if ($type === 'all' || $type === 'documents') {
                try {
                    $documents = Document::query()
                        ->whereHas('collection', function ($q) {
                            $q->whereNull('deleted_at'); // Exclude docs from trashed collections
                        })
                        ->where('is_archived', false)
                        ->when($query, function ($q) use ($query) {
                            $q->where('title', 'like', "%{$query}%");
                        })
                        ->when(!$user->isAdmin(), function ($q) use ($user) {
                            $q->where(function ($q) use ($user) {
                                // Check permissions: owner, shared, or public
                                $q->where('created_by', $user->id)
                                    ->orWhere('is_published', true)
                                    ->orWhereHas('members', function ($m) use ($user) {
                                    $m->where('user_id', $user->id);
                                })
                                    ->orWhereHas('collection', function ($c) use ($user) {
                                    // Check if user has access to parent collection
                                    $c->where('created_by', $user->id)
                                        ->orWhereHas('members', function ($cm) use ($user) {
                                        $cm->where('user_id', $user->id);
                                    });
                                });
                            });
                        })
                        ->orderBy('updated_at', 'desc')
                        ->limit(10)
                        ->get();

                    foreach ($documents as $doc) {
                        $results[] = [
                            'id' => $doc->id,
                            'title' => $doc->title ?? 'Untitled',
                            'desc' => 'Document',
                            'type' => 'document',
                            'updated_at' => $doc->updated_at,
                            'collection_id' => $doc->collection_id,
                            'created_by' => $doc->created_by,
                        ];
                    }
                } catch (\Exception $e) {
                    Log::error('Search Documents Error: ' . $e->getMessage());
                }
            }

            // Search Collections
            if ($type === 'all' || $type === 'collections') {
                try {
                    $collections = Collection::query()
                        ->where('is_archived', false)
                        ->when($query, function ($q) use ($query) {
                            $q->where('name', 'like', "%{$query}%");
                        })
                        ->when(!$user->isAdmin(), function ($q) use ($user) {
                            $q->where(function ($q) use ($user) {
                                $q->where('created_by', $user->id)
                                    ->orWhereHas('members', function ($m) use ($user) {
                                        $m->where('user_id', $user->id);
                                    });
                            });
                        })
                        ->orderBy('updated_at', 'desc')
                        ->limit(5)
                        ->get();

                    foreach ($collections as $col) {
                        $results[] = [
                            'id' => $col->id,
                            'title' => $col->name,
                            'desc' => 'Collection',
                            'type' => 'collection',
                            'updated_at' => $col->updated_at,
                            'created_by' => $col->created_by,
                        ];
                    }
                } catch (\Exception $e) {
                    Log::error('Search Collections Error: ' . $e->getMessage());
                }
            }

            // Search Speakers
            if ($type === 'all' || $type === 'speakers') {
                try {
                    $speakers = Speaker::query()
                        ->when($query, function ($q) use ($query) {
                            $q->where('first_name', 'like', "%{$query}%")
                                ->orWhere('last_name', 'like', "%{$query}%")
                                ->orWhere('nickname', 'like', "%{$query}%");
                        })
                        ->limit(5)
                        ->get();

                    foreach ($speakers as $speaker) {
                        $results[] = [
                            'id' => $speaker->id,
                            'title' => $speaker->name ?? ($speaker->first_name . ' ' . $speaker->last_name),
                            'desc' => $speaker->bio ? \Illuminate\Support\Str::limit($speaker->bio, 50) : 'Speaker',
                            'type' => 'speaker',
                            'avatar' => $speaker->avatar,
                        ];
                    }
                } catch (\Exception $e) {
                    Log::error('Search Speakers Error: ' . $e->getMessage());
                }
            }

            // Search Users (People)
            if ($type === 'all' || $type === 'people') {
                try {
                    $people = User::query()
                        ->when($query, function ($q) use ($query) {
                            $q->where('name', 'like', "%{$query}%")
                                ->orWhere('email', 'like', "%{$query}%");
                        })
                        ->limit(5)
                        ->get();

                    foreach ($people as $person) {
                        $results[] = [
                            'id' => $person->id,
                            'title' => $person->name,
                            'desc' => $person->role ?? 'Member',
                            'type' => 'user',
                            'avatar' => $person->avatar,
                        ];
                    }
                } catch (\Exception $e) {
                    Log::error('Search People Error: ' . $e->getMessage());
                }
            }

            return response()->json($results);

        } catch (\Exception $e) {
            Log::error('Global Search Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Server Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
