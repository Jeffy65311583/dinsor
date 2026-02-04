<?php

namespace App\Http\Controllers;

use App\Models\CreativeCategory;
use App\Models\CreativeAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CreativeTrashController extends Controller
{
    /**
     * List all trashed items (categories and assets)
     */
    public function index()
    {
        try {
            $categories = CreativeCategory::onlyTrashed()
                ->withCount(['assets', 'children'])
                ->with('deletedBy')
                ->orderBy('deleted_at', 'desc')
                ->get();

            $assets = CreativeAsset::onlyTrashed()
                ->with('category', 'deletedBy')
                ->orderBy('deleted_at', 'desc')
                ->get();

            return response()->json([
                'categories' => $categories,
                'assets' => $assets
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to fetch trash: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Restore a category
     */
    public function restoreCategory($id)
    {
        try {
            $category = CreativeCategory::onlyTrashed()->findOrFail($id);
            $category->restore();

            // Optional: Restore children? Usually not automatic in soft deletes.

            // Log activity
            \App\Models\ActivityLog::log(
                CreativeCategory::class,
                $id,
                'restored',
                $category->name
            );

            return response()->json(['message' => 'Category restored successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to restore category: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Restore an asset
     */
    public function restoreAsset($id)
    {
        try {
            $asset = CreativeAsset::onlyTrashed()->findOrFail($id);
            $asset->restore();

            // Log activity
            \App\Models\ActivityLog::log(
                CreativeAsset::class,
                $id,
                'restored',
                $asset->name
            );

            return response()->json(['message' => 'Asset restored successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to restore asset: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Permanently delete a category
     */
    public function forceDeleteCategory($id)
    {
        try {
            $category = CreativeCategory::onlyTrashed()->findOrFail($id);
            $name = $category->name;
            $category->forceDelete();

            // Log activity
            \App\Models\ActivityLog::log(
                CreativeCategory::class,
                $id, // ID might not be valid after deletion, but for log we record it
                'force_deleted',
                $name
            );

            return response()->json(['message' => 'Category permanently deleted']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete category: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Permanently delete an asset
     */
    public function forceDeleteAsset($id)
    {
        try {
            $asset = CreativeAsset::onlyTrashed()->findOrFail($id);
            $name = $asset->name;

            // Delete physical file
            if ($asset->file_path) {
                $relativePath = str_replace('/storage/', '', $asset->file_path);
                Storage::disk('public')->delete($relativePath);
            }

            // Delete thumbnail if exists
            if ($asset->thumbnail_path) {
                $thumbPath = str_replace('/storage/', '', $asset->thumbnail_path);
                Storage::disk('public')->delete($thumbPath);
            }

            $asset->forceDelete();

            // Log activity
            \App\Models\ActivityLog::log(
                CreativeAsset::class,
                $id,
                'force_deleted',
                $name
            );

            return response()->json(['message' => 'Asset permanently deleted']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete asset: ' . $e->getMessage()], 500);
        }
    }
}
