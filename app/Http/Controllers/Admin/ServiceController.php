<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $services = Service::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_servis', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('admin.layanan.index', compact(
            'services',
            'search'
        ));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateService($request);

        // Total harga = harga barang + biaya jasa
        $validated['harga'] =
            (int) $validated['harga_barang']
            + (int) $validated['biaya_jasa'];

        // Simpan foto ke storage/app/public/layanan (kalau ada yang diunggah)
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        Service::create($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);

        return view('admin.layanan.show', compact('service'));
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return view('admin.layanan.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $this->validateService($request);

        $validated['harga'] =
            (int) $validated['harga_barang']
            + (int) $validated['biaya_jasa'];

        // Foto baru diunggah, atau kotak "Hapus foto saat ini" dicentang:
        // foto lama dihapus dari storage, lalu diganti foto baru (atau dikosongkan)
        if ($request->hasFile('gambar') || $request->boolean('hapus_gambar')) {
            $this->hapusFoto($service->gambar);

            $validated['gambar'] = $request->hasFile('gambar')
                ? $request->file('gambar')->store('layanan', 'public')
                : null;
        }

        $service->update($validated);

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->bookings()->exists()) {
            return redirect()
                ->route('admin.layanan.index')
                ->with(
                    'error',
                    'Layanan tidak bisa dihapus karena sudah digunakan dalam pemesanan.'
                );
        }

        // File foto ikut dihapus supaya storage tidak menumpuk
        $this->hapusFoto($service->gambar);

        $service->delete();

        return redirect()
            ->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    // Hapus file foto dari storage (aman dipanggil walau fotonya kosong)
    private function hapusFoto(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    private function validateService(Request $request): array
    {
        return $request->validate([
            'nama_servis' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'harga_barang' => ['required', 'integer', 'min:0'],
            'biaya_jasa' => ['required', 'integer', 'min:0'],
            'estimasi_waktu' => ['required', 'integer', 'min:1'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nama_servis.required' => 'Nama servis wajib diisi.',
            'deskripsi.required' => 'Deskripsi servis wajib diisi.',
            'harga_barang.required' => 'Harga barang wajib diisi.',
            'harga_barang.integer' => 'Harga barang harus berupa angka bulat.',
            'harga_barang.min' => 'Harga barang tidak boleh kurang dari 0.',
            'biaya_jasa.required' => 'Biaya jasa wajib diisi.',
            'biaya_jasa.integer' => 'Biaya jasa harus berupa angka bulat.',
            'biaya_jasa.min' => 'Biaya jasa tidak boleh kurang dari 0.',
            'estimasi_waktu.required' => 'Estimasi waktu wajib diisi.',
            'estimasi_waktu.integer' => 'Estimasi waktu harus berupa angka bulat.',
            'estimasi_waktu.min' => 'Estimasi waktu minimal 1 menit.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }
}