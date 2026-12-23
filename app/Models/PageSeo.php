<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageSeo extends Model
{
    protected $table = 'page_seos';

    protected $fillable = ['page', 'meta_title', 'meta_tags'];

    /**
     * Pages whose SEO is managed in the admin: key => [label, website URL path].
     */
    public const PAGES = [
        'home' => ['label' => 'Home', 'path' => '/'],
        'about' => ['label' => 'About Us', 'path' => '/about-our-agency'],
        'contact' => ['label' => 'Contact Us', 'path' => '/contact-information'],
        'blogs' => ['label' => 'Blogs', 'path' => '/blogs'],
        'websites' => ['label' => 'Portfolio: Websites', 'path' => '/websites'],
        'logos' => ['label' => 'Portfolio: Logos', 'path' => '/logos'],
        'videos' => ['label' => 'Portfolio: Videos', 'path' => '/videos'],
        'posts' => ['label' => 'Portfolio: Posts', 'path' => '/posts'],
        'privacy' => ['label' => 'Privacy Policy', 'path' => '/privacy-policy'],
        'terms' => ['label' => 'Terms & Conditions', 'path' => '/terms-and-conditions'],
        'refund' => ['label' => 'Cancellation & Refund Policy', 'path' => '/cancellation-refund-policy'],
    ];

    protected static function booted(): void
    {
        static::saved(fn(PageSeo $seo) => Cache::forget('page_seo_' . $seo->page));
    }

    public function label(): string
    {
        return self::PAGES[$this->page]['label'] ?? ucfirst($this->page);
    }

    public function path(): string
    {
        return self::PAGES[$this->page]['path'] ?? '/';
    }
}
