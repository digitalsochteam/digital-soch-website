<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductPackageSubscription;
use App\Models\ProductPackage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductDetails;

class ProductPackageSubscriptionController extends Controller
{
    public function index()
    {
        $details = adminSearch(ProductPackageSubscription::with('productPackage'), ['title', 'description', 'productPackage.title'])->orderBy('product_package_id')->paginate(20)->withQueryString();
        return view('backend.package-subscription.list', compact('details'));
    }

    public function create()
    {
        $packages = ProductPackage::pluck('slug', 'id');
        return view('backend.package-subscription.create', compact('packages', ));
    }

    public function show($slug)
    {
        $package = ProductPackage::where('slug', $slug)->first();

        if (!$package) {
            return view('frontend.errors.error', []);
        }

        $subscriptions = ProductPackageSubscription::where('product_package_id', $package->id)->get();
        return view('frontend.package.show', compact('package', 'subscriptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_package_id' => 'required|exists:productpackages,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ispopular' => 'required|boolean',
            'head' => 'nullable|array',
            'head.*.key' => 'nullable|string',
            'head.*.value' => 'nullable|string',
            'color' => 'required|string|max:20',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] =
                $request->file('image')->store('subscription_images', 'public');
        }


        $data['head'] = $this->cleanFeatures($data['head'] ?? []);

        ProductPackageSubscription::create($data);

        return redirect()->route('package-subscription-details.index')
            ->with('success', 'Subscription created successfully.');
    }


    public function edit(ProductPackageSubscription $detail)
    {

        $packages = ProductPackage::pluck('slug', 'id');
        return view('backend.package-subscription.edit', compact('detail', 'packages'));
    }
    public function update(Request $request, ProductPackageSubscription $detail)
    {
        $data = $request->validate([
            'product_package_id' => 'required|exists:productpackages,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ispopular' => 'required|boolean',
            'head' => 'nullable|array',
            'head.*.key' => 'nullable|string',
            'head.*.value' => 'nullable|string',
            'color' => 'nullable|string|max:20',
        ]);

        // ✅ Handle image replacement
        if ($request->hasFile('image')) {
            if ($detail->image) {
                deleteUnusedUpload($detail->image, ProductPackageSubscription::class, 'image', $detail->id);
            }
            $data['image'] = $request->file('image')->store('subscription_images', 'public');
        }

        // Missing "head" means every feature row was removed, so clear them
        $data['head'] = $this->cleanFeatures($data['head'] ?? []);

        // ✅ Update
        $detail->update($data);

        return redirect()->route('package-subscription-details.index')
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy(ProductPackageSubscription $detail)
    {
        $detail->delete();
        deleteUnusedUpload($detail->image, ProductPackageSubscription::class, 'image', $detail->id);
        return back()->with('success', 'Detail deleted.');
    }

    /**
     * Drop empty feature rows. The model's "array" cast stores the result as JSON.
     */
    private function cleanFeatures(array $features): ?array
    {
        $features = array_values(array_filter(
            $features,
            fn($feature) => filled($feature['key'] ?? null) || filled($feature['value'] ?? null)
        ));

        return $features ?: null;
    }
}
