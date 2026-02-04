<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SpeakerController extends Controller
{
    public function index()
    {
        // Temporarily disabled cache to ensure fresh data after manual DB reset
        // return Cache::remember('speakers_list', 600, function () {
        return Speaker::orderBy('id', 'desc')->get();
        // });
    }

    public function store(Request $request)
    {
        Log::info('Speaker Store Request:', $request->all());

        try {
            // 1. Validate
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'nullable|string|max:255',
                'first_name_th' => 'nullable|string|max:255',
                'last_name_th' => 'nullable|string|max:255',
                'nickname' => 'nullable|string|max:255',
                'nickname_th' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:50',
                'bio' => 'nullable|string',
                'topics' => 'nullable|string',
                'experience_year' => 'nullable|integer',
                'education' => 'nullable',
                'work_history' => 'nullable',
                'work_experience' => 'nullable',
                'portfolio' => 'nullable',
                'social' => 'nullable',
                'category_id' => 'nullable|integer',
                'avatar' => 'nullable|image|max:2048',
                'cover' => 'nullable|image|max:5120',
                'intro_video' => 'nullable|mimetypes:video/mp4,video/quicktime|max:51200',
            ]);

            $data = $request->except(['avatar', 'cover', 'intro_video']);

            // Helper to decode JSON if string
            foreach (['education', 'work_history', 'work_experience', 'portfolio', 'social'] as $field) {
                if (isset($data[$field]) && is_string($data[$field])) {
                    $decoded = json_decode($data[$field], true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data[$field] = $decoded;
                    }
                }
            }

            // 2. Handle File Uploads
            if ($request->hasFile('avatar')) {
                $path = $request->file('avatar')->store('speakers/avatars', 'public');
                $data['avatar'] = $path; // storage/speakers/avatars/filename.jpg
            }

            if ($request->hasFile('cover')) {
                $path = $request->file('cover')->store('speakers/covers', 'public');
                $data['cover'] = $path;
            }

            if ($request->hasFile('intro_video')) {
                $path = $request->file('intro_video')->store('speakers/videos', 'public');
                $data['intro_video'] = $path;
            }

            // 3. Create Speaker with detailed logging
            Log::info('=== SPEAKER CREATE DEBUG ===');
            Log::info('Data to save:', $data);
            Log::info('Model fillable:', (new Speaker())->getFillable());

            $speaker = Speaker::create($data);

            Log::info('Created speaker ID: ' . $speaker->id);
            Log::info('Speaker saved data:', $speaker->toArray());

            // Verify it was actually saved
            $verify = Speaker::find($speaker->id);
            if ($verify) {
                Log::info('VERIFIED: Speaker exists in DB with ID: ' . $verify->id);
            } else {
                Log::error('ERROR: Speaker NOT found in DB after create!');
                return response()->json([
                    'message' => 'Speaker created but not found in database!',
                    'error' => 'Database verification failed'
                ], 500);
            }

            Cache::forget('speakers_list');
            Cache::forget('speaker_categories');

            return response()->json([
                'message' => 'Speaker added successfully!',
                'data' => $speaker
            ], 201);
        } catch (ValidationException $e) {
            Log::error('Speaker Store Validation Error:', [
                'errors' => $e->errors(),
                'request_data' => $request->all(),
                'message' => $e->getMessage(),
            ]);
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Speaker Store Error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);
            return response()->json([
                'message' => 'Failed to add speaker due to an internal server error.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function show($id)
    {
        return Speaker::with([
            'sessions' => function ($query) {
                $query->orderBy('session_date', 'desc');
            },
            'events' => function ($query) {
                $query->orderBy('event_date', 'desc');
            }
        ])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $speaker = Speaker::findOrFail($id);

        // 1. Validate
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'first_name_th' => 'nullable|string|max:255',
            'last_name_th' => 'nullable|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'nickname_th' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'bio' => 'nullable|string',
            'education' => 'nullable',
            'work_history' => 'nullable',
            'work_experience' => 'nullable',
            'experience_year' => 'nullable|integer',
            'portfolio' => 'nullable',
            'topics' => 'nullable',
            'social' => 'nullable',
            'category_id' => 'nullable|integer',
            'avatar' => 'nullable|image|max:2048',
            'cover' => 'nullable|image|max:5120',
        ]);

        $data = $request->except(['avatar', 'cover', 'intro_video']);

        // Helper to decode JSON if string
        foreach (['education', 'work_history', 'work_experience', 'portfolio', 'social', 'topics'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $decoded = json_decode($data[$field], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $data[$field] = $decoded;
                }
            }
        }

        // 2. Handle File Uploads
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            // if ($speaker->avatar) Storage::disk('public')->delete($speaker->avatar);

            $path = $request->file('avatar')->store('speakers/avatars', 'public');
            $data['avatar'] = $path;
        }

        if ($request->hasFile('cover')) {
            // Delete old cover if exists
            // if ($speaker->cover) Storage::disk('public')->delete($speaker->cover);

            $path = $request->file('cover')->store('speakers/covers', 'public');
            $data['cover'] = $path;
        }

        if ($request->hasFile('intro_video')) {
            // Delete old video if exists
            // if ($speaker->intro_video) Storage::disk('public')->delete($speaker->intro_video);

            $path = $request->file('intro_video')->store('speakers/videos', 'public');
            $data['intro_video'] = $path;
        }

        // Manual JSON encode for topics (since cast was removed)
        if (isset($data['topics']) && is_array($data['topics'])) {
            $data['topics'] = json_encode($data['topics']);
        }

        // 3. Update Speaker
        $speaker->update($data);

        Cache::forget('speakers_list');
        Cache::forget('speaker_categories');

        return response()->json([
            'message' => 'Speaker updated successfully!',
            'data' => $speaker
        ]);
    }

    public function destroy($id)
    {
        $speaker = Speaker::findOrFail($id);
        $speaker->delete();

        Cache::forget('speakers_list');
        Cache::forget('speaker_categories');

        return response()->json(['message' => 'Speaker deleted successfully']);
    }

    /**
     * List all trashed speakers
     */
    public function trash()
    {
        $speakers = Speaker::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return response()->json($speakers);
    }

    /**
     * Restore a trashed speaker
     */
    public function restore($id)
    {
        $speaker = Speaker::onlyTrashed()->findOrFail($id);
        $speaker->restore();

        Cache::forget('speakers_list');
        Cache::forget('speaker_categories');

        return response()->json(['message' => 'Speaker restored successfully']);
    }

    /**
     * Permanently delete a speaker
     */
    public function forceDelete($id)
    {
        $speaker = Speaker::onlyTrashed()->findOrFail($id);

        // Delete avatar and cover files if they exist
        if ($speaker->avatar) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('/storage/', '', $speaker->avatar));
        }
        if ($speaker->cover) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete(str_replace('/storage/', '', $speaker->cover));
        }

        $speaker->forceDelete();

        return response()->json(['message' => 'Speaker permanently deleted']);
    }
}
