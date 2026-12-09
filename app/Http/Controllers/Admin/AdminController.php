<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Mechanic;
use Illuminate\Http\Request;

class AdminController extends Controller
{
// DAFTAR PESANAN.
// Semua pesanan dikirim ke view. Pencarian, filter, urutan, dan pembagian
// halaman dikerjakan DataTables di browser.
public function pelangganPesanan()
{
    $bookings = Booking::with(['user', 'mechanic', 'service'])
        ->latest()
        ->get();

    $jumlahSampah = Booking::onlyTrashed()->count();

    return view('admin.pelanggan-pesanan.index', compact('bookings', 'jumlahSampah'));
}

    // DATA MEKANIK: DAFTAR (dengan pencarian nama atau spesialisasi).
    public function indexMekanik()
    {
        $mekaniks = Mechanic::withCount('bookings')
            ->when(request('cari'), function ($query) {
                $query->where(function ($q) {
                    $q->where('nama_mekanik', 'like', '%' . request('cari') . '%')
                      ->orWhere('spesialisasi', 'like', '%' . request('cari') . '%');
                });
            })
            ->latest()
            ->get();

        return view('admin.mekanik.index', compact('mekaniks'));
    }

    // DATA MEKANIK: FORM TAMBAH.
    public function createMekanik()
    {
        return view('admin.mekanik.create');
    }

    // DATA MEKANIK: SIMPAN BARU.
    public function storeMekanik(Request $request)
    {
        $data = $request->validate([
            'nama_mekanik' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'status'       => 'required|in:aktif,nonaktif',
        ]);

        Mechanic::create($data);

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Data mekanik berhasil ditambahkan.');
    }

    // DATA MEKANIK: FORM EDIT.
    public function editMekanik($id)
    {
        $mekanik = Mechanic::findOrFail($id);

        return view('admin.mekanik.edit', compact('mekanik'));
    }

    // DATA MEKANIK: SIMPAN PERUBAHAN.
    public function updateMekanik(Request $request, $id)
    {
        $mekanik = Mechanic::findOrFail($id);

        $data = $request->validate([
            'nama_mekanik' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'status'       => 'required|in:aktif,nonaktif',
        ]);

        $mekanik->update($data);

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Data mekanik berhasil diperbarui.');
    }

    // DATA MEKANIK: HAPUS.
    // Mekanik yang sudah punya pesanan tidak boleh dihapus, cukup dinonaktifkan.
    public function destroyMekanik($id)
    {
        $mekanik = Mechanic::findOrFail($id);

        if ($mekanik->bookings()->exists()) {
            return redirect()->route('admin.mekanik.index')
                ->with(
                    'error',
                    'Mekanik masih terhubung dengan pesanan. Ubah status menjadi nonaktif saja.'
                );
        }

        $mekanik->delete();

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Data mekanik berhasil dihapus.');
    }
}