<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; // Import model agar kode lebih bersih
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $events = Event::where('mitra_id', $user->id)
                    ->withCount('umkms') 
                    ->latest() // Menampilkan event terbaru di atas
                    ->get();

        return view('mitra.events.index', compact('events'));
    }

    public function create()
    {
        return view('mitra.events.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'nama_event' => 'required|string|max:255',
            'tanggal'    => 'required|date|after_or_equal:today', // Minimal tanggal hari ini
            'kuota'      => 'required|integer|min:1',
            'lokasi'     => 'required|string|max:255', 
        ]);

        // 2. Simpan ke Database
        $event = Event::create([
            'mitra_id'   => Auth::id(),
            'nama_event' => $validated['nama_event'],
            'tanggal'    => $validated['tanggal'],
            'kuota'      => $validated['kuota'],
            'lokasi_id'  => $validated['lokasi'], 
        ]);

        // 3. Kirim Notifikasi ke Semua UMKM yang sudah diverifikasi (status: aktif)
        $umkmsAktif = \App\Models\Umkm::where('status', 'aktif')->get();
        foreach ($umkmsAktif as $umkm) {
            \App\Models\Notifikasi::create([
                'pengguna_id' => $umkm->pengguna_id,
                'pengirim_id' => Auth::id(),
                'judul'       => 'Event Baru Tersedia',
                'pesan'       => "Event '{$event->nama_event}' telah dipublikasikan. Daftar sekarang sebelum kuota penuh!",
                'kategori'    => 'event',
                'data_id'     => $event->id,
                'status'      => 'pending',
                'dibaca'      => false
            ]);
        }

        // 4. Kirim Notifikasi ke Admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            \App\Models\Notifikasi::create([
                'pengguna_id' => $admin->id,
                'pengirim_id' => Auth::id(),
                'judul'       => 'Event Baru Dipublikasikan',
                'pesan'       => "Mitra " . Auth::user()->name . " telah mempublikasikan event '{$event->nama_event}'.",
                'kategori'    => 'event',
                'data_id'     => $event->id,
                'status'      => 'pending',
                'dibaca'      => false
            ]);
        }

        // 5. Redirect dengan pesan sukses
        return redirect()->route('mitra.events.index')
                        ->with('success', 'Event berhasil dipublikasikan! Notifikasi telah dikirim ke UMKM dan Admin.');
    }
}