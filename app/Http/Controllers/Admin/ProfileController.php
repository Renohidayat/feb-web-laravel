<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        // Menampilkan data terbaru
        $profiles = Profile::latest()->get();
        return view('admin.profiles.index', compact('profiles'));
    }

    public function create()
    {
        // 1. Ambil tipe yang SUDAH ada di database
        $usedTypes = Profile::pluck('type')->toArray();

        // 2. Bandingkan dengan SEMUA tipe di Model (Profile::TYPES)
        // Hasilnya adalah tipe yang BELUM dibuat
        $availableTypes = array_diff_key(Profile::TYPES, array_flip($usedTypes));

        // 3. Jika semua sudah dibuat, redirect kembali
        if (empty($availableTypes)) {
            return redirect()->route('admin.profiles.index')
                ->with('error', 'Semua tipe profil sudah dibuat. Silakan edit data yang sudah ada.');
        }

        return view('admin.profiles.create', compact('availableTypes'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in(array_keys(Profile::TYPES)), // Harus ada di daftar konstanta Model
                Rule::unique('profiles', 'type')      // Tidak boleh duplikat di DB
            ],
            'name' => 'nullable|string|max:255',
            'content' => 'nullable|string', // Hapus max:65000 jika menggunakan tipe data LONGTEXT di MySQL
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // Max 5MB
        ], [
            'type.unique' => 'Profil dengan tipe ini sudah ada.',
            'type.in' => 'Tipe profil tidak valid.',
            'photo.max' => 'Ukuran foto maksimal 5MB.',
            'photo.image' => 'File harus berupa gambar.',
        ]);

        try {
            DB::beginTransaction();

            // Proses Upload Foto
            if ($request->hasFile('photo')) {
                $validated['photo'] = $this->storeImage($request->file('photo'), 'profiles');
            }

            // Simpan ke Database
            $profile = Profile::create($validated);

            // Bersihkan Cache manual (meskipun sudah ada di boot model, untuk double safety)
            cache()->forget("profile.{$validated['type']}");

            DB::commit();

            return redirect()->route('admin.profiles.index')
                ->with('success', 'Profil berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Hapus file yang terlanjur ter-upload jika database gagal
            if (isset($validated['photo'])) {
                Storage::disk('public')->delete($validated['photo']);
            }

            return back()->withInput()
                ->with('error', 'Gagal menyimpan profil: ' . $e->getMessage());
        }
    }

    public function edit(Profile $profile)
    {
        return view('admin.profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in(array_keys(Profile::TYPES)),
                Rule::unique('profiles', 'type')->ignore($profile->id),
            ],
            'name' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        try {
            DB::beginTransaction();

            $oldPhoto = $profile->photo;

            // Cek jika ada upload foto baru
            if ($request->hasFile('photo')) {
                // Upload yang baru
                $validated['photo'] = $this->storeImage($request->file('photo'), 'profiles');

                // Hapus yang lama dari storage
                if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                    Storage::disk('public')->delete($oldPhoto);
                }
            }

            // Update Database
            $profile->update($validated);

            // Clear Cache
            cache()->forget("profile.{$profile->type}");

            DB::commit();

            return redirect()->route('admin.profiles.index')
                ->with('success', 'Profil berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Jika gagal update DB, hapus foto BARU yang baru saja diupload
            if (isset($validated['photo']) && $validated['photo'] !== $oldPhoto) {
                Storage::disk('public')->delete($validated['photo']);
            }

            return back()->withInput()
                ->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }

    public function destroy(Profile $profile)
    {
        try {
            DB::beginTransaction();

            $type = $profile->type;
            $photoPath = $profile->photo;

            // Hapus Permanen (Force Delete) sesuai permintaan di kode awal
            $profile->forceDelete();

            // Hapus File Fisik
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }

            // Hapus Cache
            cache()->forget("profile.{$type}");

            DB::commit();

            return redirect()->route('admin.profiles.index')
                ->with('success', 'Profil berhasil dihapus permanen.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus profil: ' . $e->getMessage());
        }
    }

    /**
     * Helper untuk upload gambar dengan nama unik
     */
    private function storeImage($file, string $path): string
    {
        // Menggunakan hash random agar nama file tidak bisa ditebak/duplikat
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($path, $filename, 'public');
    }
}