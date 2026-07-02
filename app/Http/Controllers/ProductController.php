<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        
        // Add image URLs to each product
        $products->transform(function ($product) {
            $product->image_urls = $product->image_urls;
            $product->primary_image = $product->primary_image;
            return $product;
        });

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'brand' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'ram' => 'nullable|string',
            'storage' => 'nullable|string',
            'condition' => 'required|string',
            'description' => 'nullable|string',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048', // 2MB max per image
        ]);

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $imagePaths[] = $path;
            }
        }

        $validated['images'] = $imagePaths;
        unset($validated['images.*']);

        $product = Product::create($validated);

        // Add URLs to response
        $product->image_urls = $product->image_urls;
        $product->primary_image = $product->primary_image;

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'brand' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'ram' => 'nullable|string',
            'storage' => 'nullable|string',
            'condition' => 'required|string',
            'description' => 'nullable|string',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'existing_images' => 'nullable|array', // Images to keep
            'remove_images' => 'nullable|array', // Images to remove
        ]);

        // Get existing images to keep
        $existingImages = $request->input('existing_images', []);
        
        // Remove specified images
        $imagesToRemove = $request->input('remove_images', []);
        foreach ($imagesToRemove as $imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        // Handle new image uploads
        $newImagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $newImagePaths[] = $path;
            }
        }

        // Combine existing and new images (max 5)
        $allImages = array_merge($existingImages, $newImagePaths);
        $allImages = array_slice($allImages, 0, 5);

        $validated['images'] = $allImages;
        unset($validated['images.*'], $validated['existing_images'], $validated['remove_images']);

        $product->update($validated);

        // Add URLs to response
        $product->image_urls = $product->image_urls;
        $product->primary_image = $product->primary_image;

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ]);
    }

    public function destroy(Product $product)
    {
        // Delete associated images
        if ($product->images) {
            foreach ($product->images as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        $product->update(['stock' => $validated['stock']]);

        return response()->json([
            'success' => true,
            'message' => 'Stock updated successfully',
            'data' => $product
        ]);
    }

    // Delete a single image
    public function deleteImage(Request $request, Product $product)
    {
        $validated = $request->validate([
            'image_path' => 'required|string'
        ]);

        $imagePath = $validated['image_path'];
        
        if ($product->images && in_array($imagePath, $product->images)) {
            Storage::disk('public')->delete($imagePath);
            
            $updatedImages = array_values(array_filter($product->images, function($img) use ($imagePath) {
                return $img !== $imagePath;
            }));
            
            $product->update(['images' => $updatedImages]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully',
            'data' => $product
        ]);
    }

    public function show(Product $product)
    {
        $product->image_urls = $product->image_urls;
        $product->primary_image = $product->primary_image;

        return response()->json($product);
    }

    public function related(Product $product)
    {
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        $related->transform(function ($p) {
            $p->image_urls = $p->image_urls;
            $p->primary_image = $p->primary_image;
            return $p;
        });

        return response()->json($related);
    }
}