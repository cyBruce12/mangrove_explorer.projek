<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Poi;
use App\Models\PoiMedia;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use MatanYadaev\EloquentSpatial\Objects\Point;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PoiAdminController extends Controller
{
    use ApiResponse;

    public function indexWeb(Request $request)
    {
        $query = Poi::with('media')->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $pois = $query->paginate(12)->withQueryString();
        $totalPois = Poi::count();
        $categoriesCount = [
            'edukasi' => Poi::where('category', 'edukasi')->count(),
            'ekologi' => Poi::where('category', 'ekologi')->count(),
            'riset' => Poi::where('category', 'riset')->count(),
            'safety' => Poi::where('category', 'safety')->count(),
        ];

        return view('admin.pois.index', compact('pois', 'totalPois', 'categoriesCount'));
    }

    private function storePoiImage($file): string
    {
        $fileName = 'poi_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $destination = public_path('uploads/pois');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }
        $file->move($destination, $fileName);
        return '/uploads/pois/' . $fileName;
    }

    private function storePoiBase64Image(string $dataUri): ?string
    {
        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp|gif);base64,(.+)$/is', trim($dataUri), $matches)) {
            return null;
        }
        $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) === 0) {
            return null;
        }
        $fileName = 'poi_' . time() . '_' . Str::random(8) . '.' . $ext;
        $destination = public_path('uploads/pois');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }
        file_put_contents($destination . DIRECTORY_SEPARATOR . $fileName, $binary);
        return '/uploads/pois/' . $fileName;
    }

    public function storeWeb(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:40|unique:pois,code',
            'category' => 'required|in:edukasi,ekologi,riset,safety',
            'description' => 'nullable|string',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'radius_m' => 'nullable|numeric|min:5|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
            'cover_url' => 'nullable|string|max:500',
            'video_url' => 'nullable|string|max:500',
            'audio_url' => 'nullable|string|max:500',
        ]);

        $coverUrl = $request->cover_url;
        if ($request->filled('cover_image_data')) {
            $savedCover = $this->storePoiBase64Image((string) $request->input('cover_image_data'));
            if ($savedCover) {
                $coverUrl = $savedCover;
            }
        } elseif ($request->hasFile('cover_image')) {
            $coverUrl = $this->storePoiImage($request->file('cover_image'));
        }

        $galleryPaths = [];
        $newUploads = [];
        if ($request->filled('gallery_images_data') && is_array($request->input('gallery_images_data'))) {
            foreach ($request->input('gallery_images_data') as $imgData) {
                $savedPath = $this->storePoiBase64Image((string) $imgData);
                if ($savedPath) {
                    $newUploads[] = $savedPath;
                }
            }
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $imgFile) {
                $newUploads[] = $this->storePoiImage($imgFile);
            }
        }
        foreach ($newUploads as $path) {
            if (empty($coverUrl)) {
                $coverUrl = $path;
            } else {
                $galleryPaths[] = $path;
            }
        }

        $poi = Poi::create([
            'name' => $validated['name'],
            'code' => strtoupper(trim($validated['code'])),
            'category' => $validated['category'],
            'description' => $validated['description'],
            'location' => new Point($validated['lat'], $validated['lng'], 4326),
            'radius_m' => $validated['radius_m'] ?? 20,
            'cover_url' => $coverUrl,
            'status' => 'published',
        ]);

        // Simpan foto galeri tambahan (tanpa menimpa foto utama)
        $order = 1;
        foreach ($galleryPaths as $imgPath) {
            PoiMedia::create([
                'poi_id' => $poi->id,
                'type' => 'image',
                'url' => $imgPath,
                'caption' => 'Galeri Foto POI',
                'sort_order' => $order++,
            ]);
        }

        // Simpan Video jika diinputkan (YouTube / Video URL)
        if (!empty($validated['video_url'])) {
            PoiMedia::create([
                'poi_id' => $poi->id,
                'type' => 'video',
                'url' => trim($validated['video_url']),
                'caption' => 'Video Edukasi Ekosistem',
                'sort_order' => 1,
            ]);
        }

        // Simpan Audio panduan jika diinputkan
        if (!empty($validated['audio_url'])) {
            PoiMedia::create([
                'poi_id' => $poi->id,
                'type' => 'audio',
                'url' => trim($validated['audio_url']),
                'caption' => 'Panduan Audio Ekosistem',
                'sort_order' => 2,
            ]);
        }

        return redirect()->route('admin.pois')->with('success', "Titik POI \"{$poi->name}\" dan QR Code tetap berhasil dibuat!");
    }

    public function updateWeb(Request $request, $id)
    {
        $poi = Poi::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:40|unique:pois,code,' . $poi->id,
            'category' => 'required|in:edukasi,ekologi,riset,safety',
            'description' => 'nullable|string',
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'radius_m' => 'nullable|numeric|min:5|max:100',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
            'remove_media_ids' => 'nullable|array',
            'set_main_media_id' => 'nullable|integer',
            'cover_url' => 'nullable|string|max:500',
            'video_url' => 'nullable|string|max:500',
            'audio_url' => 'nullable|string|max:500',
        ]);

        // Pertahankan cover lama jika tidak diganti
        $coverUrl = $poi->cover_url;
        $uploadedCover = false;

        // 1. Jika admin memilih salah satu foto galeri sebagai Foto Utama baru
        $setMainId = $request->input('set_main_media_id');
        if (!empty($setMainId)) {
            $selectedMedia = PoiMedia::where('poi_id', $poi->id)
                ->where('type', 'image')
                ->where('id', $setMainId)
                ->first();
            if ($selectedMedia) {
                $oldCover = $coverUrl;
                $coverUrl = $selectedMedia->url;
                if (!empty($oldCover) && $oldCover !== $coverUrl) {
                    $selectedMedia->update(['url' => $oldCover]);
                } else {
                    $selectedMedia->delete();
                }
            }
        }

        // 2. Jika admin mengunggah Foto Utama baru -> ganti Foto Utama
        if ($request->filled('cover_image_data')) {
            $savedCover = $this->storePoiBase64Image((string) $request->input('cover_image_data'));
            if ($savedCover) {
                $coverUrl = $savedCover;
                $uploadedCover = true;
            }
        } elseif ($request->hasFile('cover_image')) {
            $coverUrl = $this->storePoiImage($request->file('cover_image'));
            $uploadedCover = true;
        } elseif ($request->filled('cover_url') && $request->cover_url !== $poi->cover_url) {
            $coverUrl = trim((string) $request->cover_url);
            $uploadedCover = true;
        }

        // 3. Hapus foto galeri tertentu yang dicentang untuk dihapus
        $removeIds = $request->input('remove_media_ids', []);
        if (!empty($removeIds)) {
            PoiMedia::where('poi_id', $poi->id)
                ->where('type', 'image')
                ->whereIn('id', $removeIds)
                ->delete();
        }

        // 4. Tambahkan foto baru ke galeri POI (atau jadikan Foto Utama jika belum punya cover)
        $newUploads = [];
        if ($request->filled('gallery_images_data') && is_array($request->input('gallery_images_data'))) {
            foreach ($request->input('gallery_images_data') as $imgData) {
                $savedPath = $this->storePoiBase64Image((string) $imgData);
                if ($savedPath) {
                    $newUploads[] = $savedPath;
                }
            }
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $imgFile) {
                $newUploads[] = $this->storePoiImage($imgFile);
            }
        }

        if (!empty($newUploads)) {
            $existingGalleryCount = PoiMedia::where('poi_id', $poi->id)->where('type', 'image')->count();
            if (!$uploadedCover && empty($coverUrl) && count($newUploads) === 1 && $existingGalleryCount === 0) {
                $coverUrl = $newUploads[0];
            } else {
                $maxOrder = (int) PoiMedia::where('poi_id', $poi->id)->where('type', 'image')->max('sort_order');
                foreach ($newUploads as $imgUrl) {
                    if (empty($coverUrl)) {
                        $coverUrl = $imgUrl;
                        continue;
                    }
                    $maxOrder++;
                    PoiMedia::create([
                        'poi_id' => $poi->id,
                        'type' => 'image',
                        'url' => $imgUrl,
                        'caption' => 'Galeri Foto POI',
                        'sort_order' => $maxOrder,
                    ]);
                }
            }
        }

        $poi->update([
            'name' => $validated['name'],
            'code' => strtoupper(trim($validated['code'])),
            'category' => $validated['category'],
            'description' => $validated['description'],
            'location' => new Point($validated['lat'], $validated['lng'], 4326),
            'radius_m' => $validated['radius_m'] ?? 20,
            'cover_url' => $coverUrl,
        ]);

        // Perbarui Video
        if ($request->filled('video_url')) {
            PoiMedia::updateOrCreate(
                ['poi_id' => $poi->id, 'type' => 'video'],
                ['url' => trim($validated['video_url']), 'caption' => 'Video Edukasi Ekosistem']
            );
        }

        // Perbarui Audio
        if ($request->filled('audio_url')) {
            PoiMedia::updateOrCreate(
                ['poi_id' => $poi->id, 'type' => 'audio'],
                ['url' => trim($validated['audio_url']), 'caption' => 'Panduan Audio Ekosistem']
            );
        }

        return redirect()->route('admin.pois')->with('success', "Titik POI \"{$poi->name}\" beserta galeri foto berhasil diperbarui!");
    }

    public function destroyWeb($id)
    {
        $poi = Poi::findOrFail($id);
        $name = $poi->name;
        $poi->delete();

        return redirect()->route('admin.pois')->with('success', "Titik POI \"{$name}\" berhasil dihapus!");
    }
}
