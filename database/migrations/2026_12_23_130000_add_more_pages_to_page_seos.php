<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Adds the portfolio/blog listing pages (with the SEO they had hard-coded)
     * and the policy pages (no SEO yet) to Admin > Page SEO.
     */
    private array $pages = ['blogs', 'websites', 'logos', 'videos', 'posts', 'privacy', 'terms', 'refund'];

    public function up(): void
    {
        $rows = [
            ['page' => 'blogs', 'meta_title' => 'Digital Marketing Blogs & Insights (Call:07208909232)| Digital Soch Private Limited', 'meta_tags' => '<meta name="description"
content="Explore the latest blogs from Digital Soch Private Limited — expert insights on digital marketing, SEO, social media, branding, and online growth strategies that help your business succeed. (Call:07208909232)" />
<link rel="canonical" href="https://digitalsochmedia.com/blogs" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title"
content="Digital Marketing Blogs & Insights (Call:07208909232)| Digital Soch Private
Limited" />
<meta property="og:description"
content="Explore the latest blogs from Digital Soch Private Limited — expert insights on digital marketing, SEO, social media, branding, and online growth strategies that help your business succeed. (Call:07208909232)" />
<meta property="og:url" content="https://digitalsochmedia.com/blogs" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">'],
            ['page' => 'websites', 'meta_title' => 'Website Design & Development Company in Mumbai (Call:07208909232)| Digital Soch Private Limited', 'meta_tags' => '<meta name="description"
content="Professional website design and development services in Mumbai. Digital Soch builds responsive, SEO-friendly, and high-converting websites tailored to your business goals. (Call:07208909232)" />
<link rel="canonical" href="https://www.digitalsochmedia.com/websites/" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Website Design & Development Company in Mumbai | Digital Soch Private Limited" />
<meta property="og:description"
content="Build your online presence with Digital Soch — experts in website design, UI/UX, and SEO-friendly development for businesses across India. (Call:07208909232)" />
<meta property="og:url" content="https://www.digitalsochmedia.com/websites/" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">'],
            ['page' => 'logos', 'meta_title' => 'Logo Design Company in Mumbai (Call:07208909232)| Custom Brand Identity | Digital Soch Private Limited', 'meta_tags' => '<meta name="description"
content="Creative logo design company in Mumbai. Digital Soch crafts unique, professional logos that define your brand identity and make a lasting impression. (Call:07208909232)" />
<link rel="canonical" href="https://www.digitalsochmedia.com/logos/" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title"
content="Logo Design Company in Mumbai (Call:07208909232)| Custom Brand Identity |Digital Soch Private Limited" />
<meta property="og:description"
content="Enhance your brand identity with Digital Soch — expert designers creating modern, memorable logos tailored for your business. (Call:07208909232)" />
<meta property="og:url" content="https://www.digitalsochmedia.com/logos/" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">'],
            ['page' => 'videos', 'meta_title' => 'Corporate & Promotional Video Production in Mumbai (Call:07208909232)| Digital Soch Private Limited', 'meta_tags' => '<meta name="description"
content="Professional video production company in Mumbai. We create corporate, branding, and social media videos that tell your story and boost engagement. (Call:07208909232)" />
<link rel="canonical" href="https://www.digitalsochmedia.com/videos" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title"
content="Corporate & Promotional Video Production in Mumbai (Call:07208909232)| Digital Soch Private
Limited" />
<meta property="og:description"
content="Professional video production company in Mumbai. We create corporate, branding, and social media videos that tell your story and boost engagement. (Call:07208909232)" />
<meta property="og:url" content="https://www.digitalsochmedia.com/videos" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">'],
            ['page' => 'posts', 'meta_title' => 'Social Media Post Design Services in Mumbai (Call:07208909232)| Digital Soch Private Limited', 'meta_tags' => '<meta name="description"
content="Boost your brand presence with customized social media post designs by Digital Soch Private Limited. We create creative festival, promotional, and business posts tailored for all social media platforms. (Call:07208909232)" />
<link rel="canonical" href="https://www.digitalsochmedia.com/posts" />
<meta http-equiv="content-language" content="en-us" />
<meta name="robots" content="index, follow" />
<meta property="og:locale" content="en_IN" />
<meta property="og:type" content="website" />
<meta property="og:title"
content="Social Media Post Design Services in Mumbai (Call:07208909232)| Digital Soch Private
Limited" />
<meta property="og:description"
content="Boost your brand presence with customized social media post designs by Digital Soch Private Limited. We create creative festival, promotional, and business posts tailored for all social media platforms. (Call:07208909232)" />
<meta property="og:url" content="https://www.digitalsochmedia.com/posts" />
<meta property="og:site_name" content="Digital Soch Private Limited">
<meta name="geo.position" content="Mumbai">
<meta name="geo.placename" content="Andheri">
<meta name="geo.region" content="400053">
<meta name="revisit-after" content="7 days">'],
            ['page' => 'privacy', 'meta_title' => null, 'meta_tags' => null],
            ['page' => 'terms', 'meta_title' => null, 'meta_tags' => null],
            ['page' => 'refund', 'meta_title' => null, 'meta_tags' => null],
        ];

        foreach ($rows as $row) {
            DB::table('page_seos')->insertOrIgnore($row + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        DB::table('page_seos')->whereIn('page', $this->pages)->delete();
    }
};
