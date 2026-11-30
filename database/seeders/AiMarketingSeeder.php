<?php

namespace Database\Seeders;

use App\Models\MainProduct;
use App\Models\ProductDetails;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class AiMarketingSeeder extends Seeder
{
    /**
     * Add the AI Marketing pages. Existing pages are left untouched, so this
     * can be re-run without overwriting edits made in the admin panel.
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
            ProductDetails::firstOrCreate(['slug' => $page['slug']], $page + [
                'product_id' => $productId,
                'category' => 'AI Marketing',
                'product' => null,
                'product_details' => null,
                'product_image' => '',
                'position' => $position,
            ]);
        }

        Cache::forget('category_list');
    }
}
