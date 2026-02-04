<?php

namespace App\Http\Controllers;

use App\Models\ArchiveCategory;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ArchiveController extends Controller
{
    // Get all archive categories with document counts
    public function categories()
    {
        $categories = ArchiveCategory::withCount(['documents', 'collections'])->get();

        $categories->transform(function ($category) {
            $category->documents_count = $category->documents_count + $category->collections_count;
            return $category;
        });

        return response()->json($categories);
    }

    // Create a new archive category
    public function createCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string',
            'color' => 'nullable|string',
            'bg' => 'nullable|string',
        ]);

        $category = ArchiveCategory::create([
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? 'Folder',
            'color' => $validated['color'] ?? 'text-gray-500',
            'bg' => $validated['bg'] ?? 'bg-gray-50',
        ]);

        return response()->json($category, 201);
    }

    // Delete an archive category
    public function deleteCategory($id)
    {
        $category = ArchiveCategory::findOrFail($id);

        // Unarchive all documents in this category before deleting
        Document::where('archive_category_id', $id)->update([
            'is_archived' => false,
            'archive_category_id' => null
        ]);

        $category->delete();
        return response()->json(['message' => 'Category deleted']);
    }

    // Get all archived items (documents and collections)
    public function documents(Request $request)
    {
        $docQuery = Document::where('is_archived', true)
            ->with(['collection', 'archiveCategory', 'createdBy']);

        $colQuery = \App\Models\Collection::where('is_archived', true)
            ->with(['archiveCategory', 'createdBy'])
            ->withCount('documents');

        if ($request->has('category_id') && $request->category_id !== 'all') {
            $docQuery->where('archive_category_id', $request->category_id);
            $colQuery->where('archive_category_id', $request->category_id);
        }

        $documents = $docQuery->orderBy('updated_at', 'desc')->get();
        $collections = $colQuery->orderBy('updated_at', 'desc')->get();

        // Transform for unified frontend consumption if needed, or return as separate keys
        // Returning as flat list might require frontend changes to handle types
        // Let's return mixed list sorted by date for now, or separate if UI expects it.
        // Given previous UI likely iterated `documents`, let's see if we can merge.

        $merged = $collections->map(function ($item) {
            $item->type = 'collection';
            return $item;
        })->concat($documents->map(function ($item) {
            $item->type = 'document';
            return $item;
        }))->sortByDesc('updated_at')->values();

        return response()->json($merged);
    }

    // Archive a document
    public function archiveDocument(Request $request, $id)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:archive_categories,id',
        ]);

        $document = Document::findOrFail($id);
        $document->update([
            'is_archived' => true,
            'archive_category_id' => $validated['category_id'],
        ]);

        return response()->json(['message' => 'Document archived', 'document' => $document]);
    }

    // Restore (unarchive) a document
    public function restoreDocument($id)
    {
        $document = Document::findOrFail($id);
        $document->update([
            'is_archived' => false,
            'archive_category_id' => null,
        ]);

        Log::info('Document restored', ['id' => $id]);

        return response()->json(['message' => 'Document restored', 'document' => $document]);
    }

    // Restore (unarchive) a collection
    public function restoreCollection($id)
    {
        $collection = \App\Models\Collection::findOrFail($id);
        $collection->update([
            'is_archived' => false,
            'archive_category_id' => null,
        ]);

        Log::info('Collection restored', ['id' => $id]);

        return response()->json(['message' => 'Collection restored', 'collection' => $collection]);
    }
}
