<?php

namespace App\Http\Controllers;

use App\Models\ProductPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductPackageController extends Controller
{
    public function index()
    {
        $details = adminSearch(ProductPackage::query(), ['title', 'slug', 'description'])->latest()->paginate(20)->withQueryString();
        return view('backend.package.list', compact('details'));
    }

    public function create()
    {
        $testimonials = ProductPackage::pluck('title', 'id');
        return view('backend.package.create', compact('testimonials'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'slug' => 'required|unique:productpackages,slug',
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            "meta_title" => "nullable|string",
            "meta_description" => "nullable|string",
        ]);

        if ($request->hasFile('image')) {
            $data['image'] =
                $request->file('image')->store('productpackages', 'public');
        }

        ProductPackage::create($data);

        return redirect()
            ->route('package-details.index')
            ->with('success', 'Detail created.');
    }

    public function edit(ProductPackage $detail)
    {

        return view('backend.package.edit', compact('detail'));
    }

    public function update(Request $request, ProductPackage $detail)
    {
        $data = $request->validate([
            'slug' => 'required|unique:productpackages,slug,' . $detail->id,
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            "meta_title" => "nullable|string",
            "meta_description" => "nullable|string",
        ]);

        if ($request->hasFile('image')) {
            if ($detail->image) {
                deleteUnusedUpload($detail->image, ProductPackage::class, 'image', $detail->id);
            }
            $data['image'] =
                $request->file('image')->store('productpackages', 'public');
        }

        $detail->update($data);

        return redirect()
            ->route('package-details.index')
            ->with('success', 'Package updated.');
    }

    public function destroy(ProductPackage $detail)
    {
        $detail->delete();
        deleteUnusedUpload($detail->image, ProductPackage::class, 'image', $detail->id);
        return back()->with('success', 'Detail deleted.');
    }

}