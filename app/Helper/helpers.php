<?php

use App\Models\ProductDetails;
use Illuminate\Support\Facades\Log;
use App\Models\ProductPackage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;



// function getCategoryList()
// {
//     $data = ProductDetails::get();

//     $tree = [];
//     // add id as well to the product

//     foreach ($data as $row) {
//         $id = $row->id;
//         $category = $row->category;
//         $subcategory = $row->subcategory;
//         $product = $row->product;

//         // Ensure category exists
//         if (!isset($tree[$category])) {
//             $tree[$category] = [
//                 'id' => $id,
//                 'category' => $category,
//                 'subcategories' => []
//             ];
//         }

//         // Ensure subcategory exists under category
//         if (!isset($tree[$category]['subcategories'][$subcategory])) {
//             $tree[$category]['subcategories'][$subcategory] = [
//                 'subcategory' => $subcategory,
//                 'products' => []
//             ];
//         }

//         // Add product
//         $tree[$category]['subcategories'][$subcategory]['products'][] = $product;
//     }

//     // Fix array keys for JSON response
//     $tree = array_map(function ($cat) {
//         $cat['subcategories'] = array_values(array: $cat['subcategories']);
//         return $cat;
//     }, $tree);



//     Log::info('Category List', $tree); // Log the data for debugging

//     return array_values($tree); // ✅ return as array
// }
function getCategoryList()
{
    // Cache duration in minutes
    $cacheDuration = 5;

    return Cache::remember('category_list', $cacheDuration, function () {
        $data = ProductDetails::get();

        $tree = [];

        foreach ($data as $row) {
            $id = $row->id;
            $category = $row->category;
            $subcategory = $row->subcategory;
            $product = $row->product;
            $slug = $row->slug; // ✅ Get slug from database

            // Ensure category exists
            if (!isset($tree[$category])) {
                $tree[$category] = [
                    'id' => $id,
                    'category' => $category,
                    'slug' => $slug, // ✅ Use database slug
                    'subcategories' => []
                ];
            }

            // Ensure subcategory exists under category
            if (!isset($tree[$category]['subcategories'][$subcategory])) {
                $tree[$category]['subcategories'][$subcategory] = [
                    'subcategory' => $subcategory,
                    'slug' => $slug, // ✅ Use database slug
                    'products' => []
                ];
            }

            // Add product with slug from database
            $tree[$category]['subcategories'][$subcategory]['products'][] = [
                'name' => $product,
                'slug' => $slug // ✅ Use database slug
            ];
        }

        // Fix array keys for JSON response
        $tree = array_map(function ($cat) {
            $cat['subcategories'] = array_values($cat['subcategories']);
            return $cat;
        }, $tree);

        // Show AI Marketing before the other categories in the menus
        if (isset($tree['AI Marketing'])) {
            $tree = ['AI Marketing' => $tree['AI Marketing']] + $tree;
        }

        return array_values($tree);
    });
}

function getPackages()
{
    // Cache duration in minutes
    $cacheDuration = 5;

    return Cache::remember('product_packages', $cacheDuration, function () {
        return ProductPackage::get();
    });
}

/**
 * Delete an uploaded file from the public disk, unless another row still uses it
 * (some records share the same image).
 */
function deleteUnusedUpload(?string $path, string $model, string $column, ?int $ignoreId = null): void
{
    if (empty($path)) {
        return;
    }

    $stillUsed = $model::where($column, $path)
        ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
        ->exists();

    if (!$stillUsed) {
        Storage::disk('public')->delete($path);
    }
}

/**
 * SEO saved in the admin for a fixed page (home, about, contact).
 * Returns null if the page has no row or the table doesn't exist yet,
 * so the page can fall back to its built-in tags.
 */
function pageSeo(string $page): ?\App\Models\PageSeo
{
    return rescue(
        fn() => Cache::remember('page_seo_' . $page, 3600, fn() => \App\Models\PageSeo::where('page', $page)->first()),
        null,
        false
    );
}

/**
 * Admin list search: filters $query by the ?q= term across the given columns.
 * Use "relation.column" to search a related model (e.g. 'products.name').
 */
function adminSearch($query, array $columns, ?string $term = null)
{
    $term = trim((string) ($term ?? request('q', '')));
    if ($term === '') {
        return $query;
    }
    $like = '%' . addcslashes($term, '%_\\') . '%';

    return $query->where(function ($q) use ($columns, $like) {
        foreach ($columns as $column) {
            if (str_contains($column, '.')) {
                [$relation, $field] = explode('.', $column, 2);
                $q->orWhereHas($relation, fn($r) => $r->where($field, 'like', $like));
            } else {
                $q->orWhere($column, 'like', $like);
            }
        }
    });
}
