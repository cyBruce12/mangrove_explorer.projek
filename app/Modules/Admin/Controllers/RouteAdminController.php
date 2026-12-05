<?php

namespace App\Modules\Admin\Controllers;

use App\Models\Route;
use App\Modules\RoutePoi\Resources\RouteResource;
use App\Jobs\BuildOfflinePackageJob;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 🛠️ Tambahkan Facade Auth
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class RouteAdminController extends Controller
{
    use ApiResponse;

    private function ensureGalleryColumn(): void
    {
        if (Schema::hasTable('routes') && !Schema::hasColumn('routes', 'gallery_images')) {
            Schema::table('routes', function (Blueprint $table) {
                $table->json('gallery_images')->nullable()->after('cover_url');
            });
        }
    }

    private function storeRouteImage($file): string
    {
        $filename = 'route_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $file->getClientOriginalExtension();
        $destination = public_path('uploads/routes');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }
        $file->move($destination, $filename);
        return '/uploads/routes/' . $filename;
    }

    private function storeRouteBase64Image(string $dataUri): ?string
    {
        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp|gif);base64,(.+)$/is', trim($dataUri), $matches)) {
            return null;
        }
        $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) === 0) {
            return null;
        }
        $filename = 'route_' . time() . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
        $destination = public_path('uploads/routes');
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }
        file_put_contents($destination . DIRECTORY_SEPARATOR . $filename, $binary);
        return '/uploads/routes/' . $filename;
    }

    public function index()
    {
        $routes = Route::withCount('segments')->orderBy('created_at', 'desc')->paginate(20);
        return $this->success(RouteResource::collection($routes));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:routes,code',
            'name' => 'required|string|max:150',
            'category' => 'required|in:edukasi,riset,ekologi',
            'difficulty' => 'required|in:easy,medium,hard',
            'description' => 'nullable|string',
        ]);

        $route = Route::create(array_merge($validated, [
            'status' => 'draft',
            'created_by' => Auth::id(), // 🛠️ Ganti auth()->id() menjadi Auth::id()
        ]));

        return $this->success(new RouteResource($route), [], 201);
    }

    public function update(Request $request, int $id)
    {
        $route = Route::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:150',
            'description' => 'nullable|string',
            'distance_m' => 'sometimes|integer',
            'est_minutes' => 'sometimes|integer',
        ]);

        $route->update($validated);
        return $this->success(new RouteResource($route));
    }

    public function publish(int $id)
    {
        $route = Route::findOrFail($id);
        
        $route->update([
            'status' => 'published',
            'version' => $route->version + 1,
        ]);

        // Antrekan pembuatan paket offline baru
        BuildOfflinePackageJob::dispatch($route->id);

        return $this->success(new RouteResource($route), ['message' => 'Rute dipublikasikan. Paket offline sedang dibuat.']);
    }

     // 🛠️ Fungsi untuk menampilkan halaman Blade (HTML)
    public function indexWeb()
    {
        $this->ensureGalleryColumn();
        // Ambil semua data rute dari database
        $routes = Route::orderBy('id', 'asc')->get(); 
        
        // Kirim variabel $routes ke view admin.routes.index
        return view('admin.routes.index', compact('routes'));
    }

        public function destroy($id)
    {
        $route = \App\Models\Route::findOrFail($id);
        $route->delete();

        return redirect()->back()->with('success', 'Rute berhasil dihapus.');
    }

     public function editWeb($id)
    {
        $this->ensureGalleryColumn();
        $route = \App\Models\Route::findOrFail($id);
        return view('admin.routes.edit', compact('route'));
    }

    // 🛠️ Fungsi untuk menyimpan perubahan
    public function updateWeb(\Illuminate\Http\Request $request, $id)
    {
        $this->ensureGalleryColumn();
        $route = \App\Models\Route::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'distance_m' => 'required|integer',
            'est_minutes' => 'required|integer',
            'status' => 'required|in:published,draft',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
            'remove_gallery' => 'nullable|array',
            'set_main_image' => 'nullable|string',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'distance_m' => $validated['distance_m'],
            'est_minutes' => $validated['est_minutes'],
            'status' => $validated['status'],
        ];

        $currentCover = $route->cover_url;
        $gallery = is_array($route->gallery_images) ? $route->gallery_images : [];

        // 1. Jika admin memilih salah satu foto galeri untuk dijadikan Foto Utama
        $setMain = $request->input('set_main_image');
        if (!empty($setMain) && in_array($setMain, $gallery, true)) {
            $oldCover = $currentCover;
            $currentCover = $setMain;
            $gallery = array_values(array_filter($gallery, fn ($img) => $img !== $setMain));
            if ($oldCover && $oldCover !== '/app/img/latar_jalur2.jpeg' && !in_array($oldCover, $gallery, true)) {
                array_unshift($gallery, $oldCover);
            }
        }

        // 2. Jika admin mengunggah Foto Utama baru secara langsung -> ganti Foto Utama
        $uploadedCover = false;
        if ($request->filled('cover_image_data')) {
            $savedCover = $this->storeRouteBase64Image((string) $request->input('cover_image_data'));
            if ($savedCover) {
                $currentCover = $savedCover;
                $uploadedCover = true;
            }
        } elseif ($request->hasFile('cover_image')) {
            $currentCover = $this->storeRouteImage($request->file('cover_image'));
            $uploadedCover = true;
        }

        // 3. Hapus foto galeri yang dicentang untuk dihapus
        $removeList = $request->input('remove_gallery', []);
        if (!empty($removeList)) {
            $gallery = array_values(array_filter($gallery, fn ($img) => !in_array($img, $removeList, true)));
        }

        // 4. Kelola upload foto tambahan: jika belum ada cover asli (masih kosong/default) & cuma upload 1 foto -> jadikan Foto Utama
        $newUploads = [];
        if ($request->filled('gallery_images_data') && is_array($request->input('gallery_images_data'))) {
            foreach ($request->input('gallery_images_data') as $imgData) {
                $savedPath = $this->storeRouteBase64Image((string) $imgData);
                if ($savedPath) {
                    $newUploads[] = $savedPath;
                }
            }
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $imgFile) {
                $newUploads[] = $this->storeRouteImage($imgFile);
            }
        }

        if (!empty($newUploads)) {
            $defaultPlaceholders = [
                '/app/img/latar_jalur2.jpeg',
                '/app/img/latar_jalur3.jpeg',
                '/app/img/latar2.jpg',
                '/app/img/latar1.jpg',
                '/app/img/latar.jpg',
            ];
            $isDefaultOrEmptyCover = empty($currentCover) || in_array($currentCover, $defaultPlaceholders, true);
            if (!$uploadedCover && $isDefaultOrEmptyCover && count($newUploads) === 1 && empty($gallery)) {
                $currentCover = $newUploads[0];
            } else {
                foreach ($newUploads as $newPath) {
                    if ($isDefaultOrEmptyCover && !$uploadedCover) {
                        $currentCover = $newPath;
                        $uploadedCover = true;
                        $isDefaultOrEmptyCover = false;
                    } else {
                        $gallery[] = $newPath;
                    }
                }
            }
        }

        $updateData['cover_url'] = $currentCover;
        $updateData['gallery_images'] = array_values(array_unique(array_filter($gallery, fn ($g) => $g !== $currentCover)));

        $route->update($updateData);

        return redirect()->route('admin.routes')->with('success', 'Rute beserta galeri foto berhasil diperbarui.');
    }

     // 🛠️ Fungsi untuk menyimpan rute baru dari form Admin
    public function storeWeb(\Illuminate\Http\Request $request)
    {
        $this->ensureGalleryColumn();
        $validated = $request->validate([
            'code' => 'required|unique:routes,code',
            'name' => 'required|string|max:150',
            'category' => 'required|in:edukasi,riset,ekologi',
            'difficulty' => 'required|in:easy,medium,hard',
            'distance_m' => 'required|integer',
            'est_minutes' => 'required|integer',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,bmp|max:15360',
        ]);

        $coverUrl = '/app/img/latar_jalur2.jpeg'; // default jika tidak upload foto
        $hasCustomCover = false;
        if ($request->filled('cover_image_data')) {
            $savedCover = $this->storeRouteBase64Image((string) $request->input('cover_image_data'));
            if ($savedCover) {
                $coverUrl = $savedCover;
                $hasCustomCover = true;
            }
        } elseif ($request->hasFile('cover_image')) {
            $coverUrl = $this->storeRouteImage($request->file('cover_image'));
            $hasCustomCover = true;
        }

        $gallery = [];
        $newUploads = [];
        if ($request->filled('gallery_images_data') && is_array($request->input('gallery_images_data'))) {
            foreach ($request->input('gallery_images_data') as $imgData) {
                $savedPath = $this->storeRouteBase64Image((string) $imgData);
                if ($savedPath) {
                    $newUploads[] = $savedPath;
                }
            }
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $imgFile) {
                $newUploads[] = $this->storeRouteImage($imgFile);
            }
        }
        foreach ($newUploads as $savedPath) {
            if (!$hasCustomCover) {
                $coverUrl = $savedPath;
                $hasCustomCover = true;
            } else {
                $gallery[] = $savedPath;
            }
        }

        \App\Models\Route::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'category' => $validated['category'],
            'difficulty' => $validated['difficulty'],
            'distance_m' => $validated['distance_m'],
            'est_minutes' => $validated['est_minutes'],
            'description' => $validated['description'] ?? null,
            'cover_url' => $coverUrl,
            'gallery_images' => $gallery,
            'status' => 'published',
            'version' => 1,
            'created_by' => \Illuminate\Support\Facades\Auth::id(),
        ]);

        return redirect()->route('admin.routes')->with('success', 'Rute baru berhasil ditambahkan.');
    }

    // 🛠️ Fungsi untuk menampilkan form tambah
    public function createWeb()
    {
        return view('admin.routes.create');
    }

}