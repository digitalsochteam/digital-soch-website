<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * SEO for fixed website pages (Home, About Us, Contact Us), editable in the admin.
     * Seeded with the tags these pages had hard-coded until now.
     */
    public function up(): void
    {
        Schema::create('page_seos', function (Blueprint $table) {
            $table->id();
            $table->string('page')->unique();
            $table->string('meta_title')->nullable();
            $table->text('meta_tags')->nullable();
            $table->timestamps();
        });

        $rows = [
            [
                'page' => 'home',
                'meta_title' => 'Digital Marketing Company in Mumbai (Call:07208909232) | Digital Marketing Company in Andheri | Digital Soch Private Limited',
                'meta_tags' => '<meta name="description"
content=" Top Digital Marketing Company in Mumbai (Call:07208909232) offering SEO, PPC, and social media solutions to boost your online presence and grow your brand." />
<link rel="canonical" href="https://www.digitalsochmedia.com/" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title"
content="Digital Marketing Company in Mumbai (Call:07208909232) | Digital Marketing Company in Andheri | Digital Soch Private Limited " />
<meta property="og:description"
content=" Top Digital Marketing Company in Mumbai (Call:07208909232) offering SEO, PPC, and social media solutions to boost your online presence and grow your brand." />
<meta property="og:url" content="https://www.digitalsochmedia.com/" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">',
            ],
            [
                'page' => 'about',
                'meta_title' => 'About Our Agency (Call:07208909232) | Digital Soch Private Limited',
                'meta_tags' => '<meta name="description"
content="Learn more about our Mumbai-based digital marketing agency (Call:07208909232) — experts in SEO, social media, PPC, and branding strategies that drive measurable growth and online success." />
<link rel="canonical" href="https://www.digitalsochmedia.com/about-our-agency/" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title" content="About Our Agency (Call:07208909232) | Digital Soch Private Limited" />
<meta property="og:description"
content="Learn more about our Mumbai-based digital marketing agency (Call:07208909232) — experts in SEO, social media, PPC, and branding strategies that drive measurable growth and online success." />
<meta property="og:url" content="https://www.digitalsochmedia.com/about-our-agency/" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">',
            ],
            [
                'page' => 'contact',
                'meta_title' => 'Contact Us 07208909232 | Digital Soch Private Limited',
                'meta_tags' => '<meta name="description"
content="Get in touch with Digital Soch Private Limited — your trusted digital marketing partner in Mumbai. (Call 07208909232) or email us to discuss your business goals." />
<link rel="canonical" href="https://www.digitalsochmedia.com/contact-information" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title"
content="Contact Digital Soch | Digital Marketing Agency in Mumbai (Call:07208909232) | Digital Soch Private
Limited" />
<meta property="og:description"
content="Get in touch with Digital Soch Private Limited — your trusted digital marketing partner in Mumbai. (Call 07208909232) or email us to discuss your business goals." />
<meta property="og:url" content="https://www.digitalsochmedia.com/contact-information" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">',
            ],
        ];

        foreach ($rows as $row) {
            DB::table('page_seos')->insert($row + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_seos');
    }
};
