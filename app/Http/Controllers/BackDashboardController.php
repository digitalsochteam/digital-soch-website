<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CompanyLogo;
use App\Models\PortfolioPost;
use App\Models\PortfolioVideo;
use App\Models\PortfolioWebsite;
use App\Models\ProductDetails;
use App\Models\ProductPackage;
use App\Models\QuoteLead;
use App\Models\Testimonial;

class BackDashboardController extends Controller
{
    public function dashboard()
    {
        $stats = [
            ['label' => 'Leads this month', 'value' => QuoteLead::where('created_at', '>=', now()->startOfMonth())->count(), 'icon' => 'fa-inbox', 'route' => 'quote-lead-details.index'],
            ['label' => 'Products', 'value' => ProductDetails::count(), 'icon' => 'fa-box', 'route' => 'product-details.index'],
            ['label' => 'Packages', 'value' => ProductPackage::count(), 'icon' => 'fa-boxes-stacked', 'route' => 'package-details.index'],
            ['label' => 'Blogs', 'value' => Blog::count(), 'icon' => 'fa-blog', 'route' => 'blog-details.index'],
            ['label' => 'Testimonials', 'value' => Testimonial::count(), 'icon' => 'fa-star', 'route' => 'testimonial-details.index'],
            ['label' => 'Portfolio items', 'value' => CompanyLogo::count() + PortfolioWebsite::count() + PortfolioVideo::count() + PortfolioPost::count(), 'icon' => 'fa-briefcase', 'route' => 'portfolio-website-details.index'],
        ];

        $recentLeads = QuoteLead::latest()->take(5)->get();

        return view('backend.dashboard.view', compact('stats', 'recentLeads'));
    }
}
