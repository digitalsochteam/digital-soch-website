<?php

namespace Database\Seeders;

use App\Models\MainProduct;
use App\Models\ProductDetails;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AiMarketingSeeder extends Seeder
{
    /**
     * Add the AI Marketing pages. Existing pages only get an image if they
     * have none, so re-running never overwrites edits made in the admin panel.
     */
    public function run(): void
    {
        $pages = json_decode(
            file_get_contents(__DIR__ . '/data/ai_marketing_pages.json'),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
        $productId = MainProduct::where('name', 'SEO')->firstOrFail()->id;

        foreach ($pages as $position => $page) {
            $image = $page['image'];
            unset($page['image']);

            $detail = ProductDetails::firstOrCreate(['slug' => $page['slug']], $page + [
                'product_id' => $productId,
                'category' => 'AI Marketing',
                'product' => null,
                'product_details' => null,
                'product_image' => '',
                'position' => $position,
            ]);

            if (empty($detail->product_image)) {
                $path = 'product_images/' . $image;

                // Uploads live in storage/, which git ignores, so copy the image there
                if (!Storage::disk('public')->put($path, File::get(base_path('app_files/website_image/' . $image)))) {
                    throw new \RuntimeException("Could not write {$path} to the public disk.");
                }

                $detail->update(['product_image' => $path]);
            }
        }

        Cache::forget('category_list');
    }
}
