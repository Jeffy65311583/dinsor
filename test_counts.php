<?php

use App\Models\CreativeCategory;
use App\Models\CreativeAsset;

$categories = CreativeCategory::whereNull('parent_id')
    ->withCount('assets')
    ->get();

echo "--- Root Categories (Count Check) ---\n";
foreach ($categories as $cat) {
    if ($cat->assets_count > 0) {
        echo "ID: {$cat->id}, Name: {$cat->name}, Slug: {$cat->slug}, Asset Count: {$cat->assets_count}\n";

        // Now simulate the 'assets' endpoint logic
        $fetchedCategory = CreativeCategory::where('slug', $cat->slug)->first();
        if ($fetchedCategory) {
            $assets = $fetchedCategory->assets()->latest()->get();
            echo "  -> Refetch by Slug [{$cat->slug}] found " . $assets->count() . " assets.\n";

            if ($cat->assets_count != $assets->count()) {
                echo "  !!! DISCREPANCY DETECTED !!!\n";
            } else {
                echo "  -> Counts match.\n";
            }
        } else {
            echo "  -> Failed to find category by slug!\n";
        }
        echo "\n";
    }
}
