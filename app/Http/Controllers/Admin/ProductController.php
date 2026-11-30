<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');

        $query = Product::with(['category', 'media']);
        if (in_array($type, ['barang', 'jasa'])) {
            $query->where('type', $type);
        }

        if (in_array($type, ['barang', 'jasa'])) {
            $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
        } else {
            $query->latest();
        }

        $products = $query->get();

        return view('admin.index', compact('products', 'type'));
    }

    public function reorderBarang(Request $request)
    {
        return $this->reorderProducts($request, 'barang');
    }

    public function reorderJasa(Request $request)
    {
        return $this->reorderProducts($request, 'jasa');
    }

    public function reorderProducts(Request $request, string $targetType)
    {
        $label = $targetType === 'jasa' ? 'jasa' : 'barang';

        if ($request->isMethod('GET') && ! $request->has('orders') && ! $request->has('ordered_ids')) {
            return redirect()->route('admin.index', ['type' => $targetType]);
        }

        $orders = $request->input('orders', []);

        // Jika dikirim sebagai string JSON
        if (is_string($orders)) {
            $decoded = json_decode($orders, true);
            if (is_array($decoded)) {
                $orders = $decoded;
            }
        }

        $orderedIds = $request->input('ordered_ids', []);
        if (is_string($orderedIds)) {
            $decoded = json_decode($orderedIds, true);
            if (is_array($decoded)) {
                $orderedIds = $decoded;
            }
        }

        // Ambil seluruh produk sesuai tipe dari database
        $allProducts = Product::where('type', $targetType)->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        if ($allProducts->isEmpty()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => true, 'message' => "Tidak ada {$label} untuk diurutkan."]);
            }

            return redirect()->route('admin.index', ['type' => $targetType])->with('status', "Tidak ada {$label} untuk diurutkan.");
        }

        $existingIds = $allProducts->pluck('id')->all();

        // Tentukan urutan final berdasarkan request
        $finalOrder = [];
        if (! empty($orderedIds) && is_array($orderedIds)) {
            $finalOrder = array_map('intval', $orderedIds);
        } elseif (! empty($orders) && is_array($orders)) {
            asort($orders, SORT_NUMERIC);
            $finalOrder = array_map('intval', array_keys($orders));
        }

        // Filter hanya ID yang valid dan tambahkan ID yang belum terdaftar di akhir
        $finalOrder = array_values(array_intersect($finalOrder, $existingIds));
        $missingIds = array_diff($existingIds, $finalOrder);
        foreach ($missingIds as $mId) {
            $finalOrder[] = (int) $mId;
        }

        try {
            DB::transaction(function () use ($finalOrder, $targetType) {
                // 1. Berikan nilai negatif sementara untuk menghindari tabrakan unique constraint
                foreach ($finalOrder as $index => $id) {
                    Product::where('id', $id)
                        ->where('type', $targetType)
                        ->update(['sort_order' => -1 * ($index + 1)]);
                }

                // 2. Terapkan urutan akhir positif yang selalu berurutan 1 sampai N
                foreach ($finalOrder as $index => $id) {
                    Product::where('id', $id)
                        ->where('type', $targetType)
                        ->update(['sort_order' => $index + 1]);
                }
            });

            if ($request->expectsJson() || $request->ajax()) {
                $updatedList = Product::where('type', $targetType)
                    ->orderBy('sort_order', 'asc')
                    ->orderBy('id', 'asc')
                    ->get(['id', 'name', 'sort_order']);

                return response()->json([
                    'success' => true,
                    'message' => "Urutan {$label} berhasil disimpan.",
                    'data' => $updatedList,
                ]);
            }

            return redirect()->route('admin.index', ['type' => $targetType])
                ->with('status', "Urutan {$label} berhasil disimpan.");
        } catch (\Throwable $e) {
            Log::error("Gagal menyimpan urutan {$label}: ".$e->getMessage(), ['trace' => $e->getTraceAsString()]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan urutan: '.$e->getMessage(),
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal menyimpan urutan: '.$e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $categories = Category::all();
        $product = null;
        $presetType = $request->query('type');

        return view('admin.form', compact('categories', 'product', 'presetType'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = $this->handleUploads($request, $data);

        // Auto-generate slug
        $data['slug'] = $this->uniqueSlug($data['name']);

        if (empty($data['sort_order'])) {
            $maxOrder = Product::where('type', $data['type'])->max('sort_order') ?? 0;
            $data['sort_order'] = $maxOrder + 1;
        }

        $product = Product::create($data);

        // Handle multi-media uploads
        $this->handleMultiMediaUpload($request, $product);

        $typeQuery = in_array($product->type, ['barang', 'jasa']) ? ['type' => $product->type] : [];

        return redirect()->route('admin.edit', $product)->with('status', 'Produk berhasil ditambahkan. Anda dapat mengelola foto & video di bawah ini.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $presetType = $product->type;
        $product->load(['media' => fn ($q) => $q->orderBy('sort_order'), 'reviews']);

        return view('admin.form', compact('categories', 'product', 'presetType'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request, $product);
        $data = $this->handleUploads($request, $data, $product);

        // Update slug if empty
        if (empty($product->slug)) {
            $data['slug'] = $this->uniqueSlug($data['name']);
        }

        $product->update($data);

        // Handle multi-media uploads
        $this->handleMultiMediaUpload($request, $product);

        return redirect()->route('admin.edit', $product)->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $type = $product->type;

        // Delete all associated media files
        foreach ($product->media as $media) {
            $media->deleteFile();
        }
        $product->media()->delete();

        if ($product->image_path && ! str_starts_with($product->image_path, 'http')) {
            Storage::disk('public')->delete($product->image_path);
        }
        if ($product->video_path && ! str_starts_with($product->video_path, 'http')) {
            Storage::disk('public')->delete($product->video_path);
        }
        $product->delete();

        return redirect()->route('admin.index', ['type' => $type])->with('status', 'Produk berhasil dihapus.');
    }

    private function validateData(Request $request, ?Product $existing = null): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:barang,jasa',
            'sort_order' => 'nullable|integer|min:0',
            'name' => 'required|string|max:255',
            'price_label' => 'required|string|max:100',
            'price' => 'required|integer|min:0',
            'duration_label' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'badge' => 'nullable|string|max:50',
            'is_trending' => 'nullable|boolean',
            'stock' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'video' => 'nullable|mimes:mp4,webm|max:51200',
            'photos.*' => 'nullable|file|mimes:jpeg,jpg,png,webp|max:5120',
            'videos.*' => 'nullable|file|mimes:mp4,webm|max:51200',
        ], [
            'photos.*.mimes' => 'Format foto harus: JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran foto maksimal 5 MB per file.',
            'videos.*.mimes' => 'Format video harus: MP4 atau WEBM.',
            'videos.*.max' => 'Ukuran video maksimal 50 MB per file.',
        ]);

        $category = Category::find($request->category_id);
        if ($category && $category->type !== $request->type) {
            throw ValidationException::withMessages([
                'category_id' => 'Kategori yang dipilih harus bertipe '.$request->type.'.',
            ]);
        }

        return $data;
    }

    private function handleUploads(Request $request, array $data, ?Product $existing = null): array
    {
        $data['is_trending'] = $request->boolean('is_trending');
        if (($data['type'] ?? '') === 'jasa') {
            $data['stock'] = 0;
            $inputOrder = $request->input('sort_order');
            if ($inputOrder === null || $inputOrder === '') {
                $data['sort_order'] = $existing ? ($existing->sort_order ?? 0) : ((Product::where('type', 'jasa')->max('sort_order') ?? 0) + 1);
            } else {
                $data['sort_order'] = (int) $inputOrder;
            }
        } else {
            $data['stock'] = (int) ($data['stock'] ?? 0);
            $data['duration_label'] = null;
            if ($request->has('sort_order')) {
                $data['sort_order'] = (int) $request->input('sort_order', 0);
            }
        }

        if ($request->hasFile('image')) {
            if ($existing?->image_path && ! str_starts_with($existing->image_path, 'http')) {
                Storage::disk('public')->delete($existing->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('video')) {
            if ($existing?->video_path && ! str_starts_with($existing->video_path, 'http')) {
                Storage::disk('public')->delete($existing->video_path);
            }
            $data['video_path'] = $request->file('video')->store('products', 'public');
        }

        return $data;
    }

    private function handleMultiMediaUpload(Request $request, Product $product): void
    {
        $existingImages = $product->media()->where('type', 'image')->count();
        $existingVideos = $product->media()->where('type', 'video')->count();
        $nextOrder = $product->media()->max('sort_order') ?? -1;

        // Legacy single upload compatibility into product_media
        if ($request->hasFile('image')) {
            $path = $product->image_path;
            if ($path) {
                $hasMatch = $product->media()->where('path', $path)->exists();
                if (! $hasMatch && $existingImages < 8) {
                    $nextOrder++;
                    $product->media()->where('type', 'image')->update(['is_primary' => false]);
                    $product->media()->create([
                        'type' => 'image',
                        'path' => $path,
                        'disk' => 'public',
                        'sort_order' => $nextOrder,
                        'is_primary' => true,
                    ]);
                    $existingImages++;
                }
            }
        }

        if ($request->hasFile('video')) {
            $path = $product->video_path;
            if ($path) {
                $hasMatch = $product->media()->where('path', $path)->exists();
                if (! $hasMatch && $existingVideos < 2) {
                    $nextOrder++;
                    $product->media()->create([
                        'type' => 'video',
                        'path' => $path,
                        'disk' => 'public',
                        'sort_order' => $nextOrder,
                        'is_primary' => false,
                    ]);
                    $existingVideos++;
                }
            }
        }

        // Multiple photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                if ($existingImages >= 8 || ($existingImages + $existingVideos) >= 10) {
                    break;
                }
                $path = $photo->store('products/media', 'public');
                $nextOrder++;
                $isPrimary = ($existingImages === 0);

                $media = $product->media()->create([
                    'type' => 'image',
                    'path' => $path,
                    'disk' => 'public',
                    'sort_order' => $nextOrder,
                    'is_primary' => $isPrimary,
                ]);

                if ($isPrimary) {
                    $product->update(['image_path' => $path]);
                }
                $existingImages++;
            }
        }

        // Multiple videos
        if ($request->hasFile('videos')) {
            foreach ($request->file('videos') as $vid) {
                if ($existingVideos >= 2 || ($existingImages + $existingVideos) >= 10) {
                    break;
                }
                $path = $vid->store('products/media', 'public');
                $nextOrder++;

                $product->media()->create([
                    'type' => 'video',
                    'path' => $path,
                    'disk' => 'public',
                    'sort_order' => $nextOrder,
                    'is_primary' => false,
                ]);
                $existingVideos++;
            }
        }
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $count = Product::where('slug', 'like', $slug.'%')->count();

        return $count > 0 ? $slug.'-'.($count + 1) : $slug;
    }
}
