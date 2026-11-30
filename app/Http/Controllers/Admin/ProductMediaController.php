<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;

class ProductMediaController extends Controller
{
    const MAX_IMAGES = 8;

    const MAX_VIDEOS = 2;

    const MAX_TOTAL = 10;

    /**
     * Upload one or more media files for a product.
     */
    public function upload(Request $request, Product $product): JsonResponse
    {
        $mediaType = $request->input('media_type');
        if (! in_array($mediaType, ['image', 'video'])) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe media tidak valid. Harus image atau video.',
            ], 422);
        }

        $files = $request->file('files');
        if (empty($files) || ! is_array($files)) {
            // Check if single file was sent
            if ($request->hasFile('files')) {
                $files = [$request->file('files')];
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan pilih file untuk diupload.',
                ], 422);
            }
        }

        $existingImages = $product->media()->where('type', 'image')->count();
        $existingVideos = $product->media()->where('type', 'video')->count();
        $existingTotal = $existingImages + $existingVideos;
        $countNew = count($files);

        // Validation against limits
        if ($existingTotal + $countNew > self::MAX_TOTAL) {
            $sisa = max(0, self::MAX_TOTAL - $existingTotal);

            return response()->json([
                'success' => false,
                'message' => 'Total media tidak boleh melebihi '.self::MAX_TOTAL." media. Saat ini sudah ada {$existingTotal} media (sisa slot: {$sisa}).",
            ], 422);
        }

        if ($mediaType === 'image') {
            if ($existingImages + $countNew > self::MAX_IMAGES) {
                $sisa = max(0, self::MAX_IMAGES - $existingImages);

                return response()->json([
                    'success' => false,
                    'message' => 'Maksimal '.self::MAX_IMAGES." foto per produk/jasa. Saat ini sudah ada {$existingImages} foto (sisa slot foto: {$sisa}).",
                ], 422);
            }

            // Validate each image
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
            foreach ($files as $idx => $file) {
                $ext = strtolower($file->getClientOriginalExtension());
                if (! in_array($ext, $allowedExtensions)) {
                    return response()->json([
                        'success' => false,
                        'message' => "File '{$file->getClientOriginalName()}' bukan format yang didukung. Gunakan JPG, JPEG, PNG, atau WEBP.",
                    ], 422);
                }
                if ($file->getSize() > 5 * 1024 * 1024) {
                    return response()->json([
                        'success' => false,
                        'message' => "Ukuran file '{$file->getClientOriginalName()}' melebihi batas 5MB.",
                    ], 422);
                }
            }
        } else {
            if ($existingVideos + $countNew > self::MAX_VIDEOS) {
                $sisa = max(0, self::MAX_VIDEOS - $existingVideos);

                return response()->json([
                    'success' => false,
                    'message' => 'Maksimal '.self::MAX_VIDEOS." video per produk/jasa. Saat ini sudah ada {$existingVideos} video (sisa slot video: {$sisa}).",
                ], 422);
            }

            // Validate each video
            $allowedExtensions = ['mp4', 'webm'];
            foreach ($files as $idx => $file) {
                $ext = strtolower($file->getClientOriginalExtension());
                if (! in_array($ext, $allowedExtensions)) {
                    return response()->json([
                        'success' => false,
                        'message' => "File '{$file->getClientOriginalName()}' bukan format video yang didukung. Gunakan MP4 atau WEBM.",
                    ], 422);
                }
                if ($file->getSize() > 50 * 1024 * 1024) {
                    return response()->json([
                        'success' => false,
                        'message' => "Ukuran file '{$file->getClientOriginalName()}' melebihi batas 50MB.",
                    ], 422);
                }
            }
        }

        $nextOrder = $product->media()->max('sort_order') ?? -1;
        $uploaded = [];

        foreach ($files as $file) {
            $path = $file->store('products/media', 'public');
            $nextOrder++;

            $isPrimary = false;
            // If this is the first image ever, make it primary
            if ($mediaType === 'image' && $existingImages === 0 && count($uploaded) === 0) {
                $isPrimary = true;
            }

            $media = $product->media()->create([
                'type' => $mediaType,
                'path' => $path,
                'disk' => 'public',
                'sort_order' => $nextOrder,
                'is_primary' => $isPrimary,
            ]);

            if ($isPrimary) {
                $product->update(['image_path' => $path]);
            }

            $uploaded[] = [
                'id' => $media->id,
                'type' => $media->type,
                'url' => $media->url(),
                'sort_order' => $media->sort_order,
                'is_primary' => $media->is_primary,
            ];

            if ($mediaType === 'image') {
                $existingImages++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => count($uploaded).' media berhasil diunggah.',
            'media' => $uploaded,
            'counts' => [
                'images' => $product->media()->where('type', 'image')->count(),
                'videos' => $product->media()->where('type', 'video')->count(),
                'total' => $product->media()->count(),
            ],
        ]);
    }

    /**
     * Delete a single media item.
     */
    public function destroy(Product $product, ProductMedia $media): JsonResponse
    {
        if ($media->product_id !== $product->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $wasPrimary = $media->is_primary;
        $media->deleteFile();
        $media->delete();

        // If deleted item was primary, promote next image to primary
        if ($wasPrimary) {
            $nextImage = $product->media()->where('type', 'image')->orderBy('sort_order')->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
                $product->update(['image_path' => $nextImage->path]);
            } else {
                $product->update(['image_path' => null]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus.',
            'counts' => [
                'images' => $product->media()->where('type', 'image')->count(),
                'videos' => $product->media()->where('type', 'video')->count(),
                'total' => $product->media()->count(),
            ],
        ]);
    }

    /**
     * Set a media item as primary photo.
     */
    public function setPrimary(Product $product, ProductMedia $media): JsonResponse
    {
        if ($media->product_id !== $product->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if ($media->type !== 'image') {
            return response()->json(['success' => false, 'message' => 'Hanya foto yang dapat dijadikan foto utama.'], 422);
        }

        $product->media()->where('type', 'image')->update(['is_primary' => false]);
        $media->update(['is_primary' => true]);

        // Keep product table in sync for direct access / homepage
        $product->update(['image_path' => $media->path]);

        return response()->json([
            'success' => true,
            'message' => 'Foto utama berhasil diperbarui.',
            'primary_id' => $media->id,
            'primary_url' => $media->url(),
        ]);
    }

    /**
     * Reorder media items.
     */
    public function reorder(Request $request, Product $product): JsonResponse
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:product_media,id',
        ]);

        foreach ($request->input('order') as $index => $mediaId) {
            $product->media()->where('id', $mediaId)->update(['sort_order' => $index]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Urutan media berhasil disimpan.',
        ]);
    }
}
