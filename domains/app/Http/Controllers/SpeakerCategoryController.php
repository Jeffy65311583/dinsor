<?php

namespace App\Http\Controllers;

use App\Models\SpeakerCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SpeakerCategoryController extends Controller
{
    public function index()
    {
        return Cache::remember('speaker_categories', 600, function () {
            return SpeakerCategory::withCount('speakers')->orderBy('name')->get();
        });
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bg' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
        ]);

        $category = SpeakerCategory::create($validated);

        Cache::forget('speaker_categories');

        return response()->json([
            'message' => 'Category created successfully!',
            'data' => $category
        ], 201);
    }

    public function show($id)
    {
        $category = SpeakerCategory::with('speakers')->findOrFail($id);
        return $category;
    }

    public function showBySlug($slug)
    {
        $category = SpeakerCategory::with('speakers')->where('slug', $slug)->firstOrFail();
        return $category;
    }

    public function update(Request $request, $id)
    {
        $category = SpeakerCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'bg' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
        ]);

        $category->update($validated);

        Cache::forget('speaker_categories');

        return response()->json([
            'message' => 'Category updated successfully!',
            'data' => $category
        ]);
    }

    public function destroy($id)
    {
        $category = SpeakerCategory::findOrFail($id);
        $category->delete();

        Cache::forget('speaker_categories');

        return response()->json(['message' => 'Category deleted successfully']);
    }
}
