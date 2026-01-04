<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Berita;
use App\Models\PembiayaanModal;
use App\Models\Notifikasi;
use App\Models\Event;
use App\Models\PendaftaranEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Midtrans\Config;
use Midtrans\Snap;

class UmkmController extends Controller
{
    /**
     * Menampilkan Form Pendaftaran UMKM
     */
    public function create()
    {
        return view('umkm.input_data');
    }

    /**
     * Menyimpan data UMKM baru
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_usaha'         => 'required|string|max:255',
            'no_whatsapp'        => 'nullable|numeric',
            'npwp'               => 'nullable|string|max:20',
            'alamat_usaha'       => 'nullable|string',
            'status_tempat'      => 'nullable|string',
            'luas_lahan'         => 'nullable|numeric',
            'kbli'               => 'nullable|string|size:5',
            'jumlah_karyawan'    => 'nullable|integer',
            'modal_usaha'        => 'required|numeric',
            'omzet_tahunan'      => 'nullable|numeric',
            'kapasitas_produksi' => 'nullable|string',
            'sistem_penjualan'   => 'nullable|in:luring,daring,keduanya',
            'deskripsi'          => 'required|string',
            'nama_bank'          => 'required|string',
            'nomor_rekening'     => 'required|numeric',
            'produk_nama.*'      => 'required|string',
            'produk_detail.*'    => 'required|string',
            'produk_foto.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Olah Portfolio
        $portfolio = [];
        if ($request->has('produk_nama')) {
            foreach ($request->produk_nama as $key => $namaProduk) {
                $path = null;
                if ($request->hasFile("produk_foto.$key")) {
                    $path = $request->file("produk_foto.$key")->store('produk', 'public');
                }
                $portfolio[] = [
                    'nama' => $namaProduk,
                    'detail' => $request->produk_detail[$key] ?? '',
                    'foto' => $path
                ];
            }
        }

        // Logika Penentuan Kategori & Limit
        $modal = $request->modal_usaha;
        if ($modal <= 50000000) {
            $kategori = 'mikro';
            $limit    = 2000000;
        } elseif ($modal <= 500000000) {
            $kategori = 'kecil';
            $limit    = 10000000;
        } else {
            $kategori = 'menengah';
            $limit    = 50000000;
        }

        Umkm::create([
            'pengguna_id'        => Auth::id(),
            'nama_usaha'         => $validatedData['nama_usaha'],
            'no_whatsapp'        => $validatedData['no_whatsapp'],
            'npwp'               => $validatedData['npwp'],
            'alamat_usaha'       => $validatedData['alamat_usaha'],
            'status_tempat'      => $validatedData['status_tempat'],
            'luas_lahan'         => $validatedData['luas_lahan'],
            'kbli'               => $validatedData['kbli'],
            'jumlah_karyawan'    => $validatedData['jumlah_karyawan'] ?? 0,
            'modal_usaha'        => $modal,
            'kategori'           => $kategori,
            'limit_pinjaman'     => $limit,
            'saldo_pinjaman'     => 0,
            'omzet_tahunan'      => $validatedData['omzet_tahunan'] ?? 0,
            'kapasitas_produksi' => $validatedData['kapasitas_produksi'],
            'sistem_penjualan'   => $validatedData['sistem_penjualan'] ?? 'luring',
            'deskripsi'          => $validatedData['deskripsi'],
            'nama_bank'          => $validatedData['nama_bank'],
            'nomor_rekening'     => $validatedData['nomor_rekening'],
            'portfolio_produk'   => $portfolio, 
            'status'             => 'pending',
        ]);

        return redirect()->route('umkm.dashboard')->with('success', "Pendaftaran berhasil!");
    }

    /**
     * Dashboard UMKM (Dengan Logika Notifikasi Tetap)
     */
    public function index()
    {
        $user = Auth::user();
        $umkm = Umkm::where('pengguna_id', $user->id)->first();

        if (!$umkm) {
            return view('umkm.dashboard-empty'); 
        }

        // Ambil riwayat pinjaman dari database
        $riwayatPinjaman = PembiayaanModal::where('umkm_id', $umkm->id)
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        // Ambil Notifikasi dari Database untuk Pelaku UMKM
        $notifikasi = Notifikasi::where('pengguna_id', $user->id)
                        ->latest()
                        ->get();

        // LOGIKA NOTIFIKASI LONCENG (untuk notifikasi dinamis)
        $listNotifikasi = [];

        // 1. Cek Status Verifikasi Akun
        if ($umkm->status == 'aktif') {
            $listNotifikasi[] = [
                'judul' => 'Akun Terverifikasi',
                'pesan' => 'Selamat! Usaha ' . $umkm->nama_usaha . ' telah aktif.',
                'icon'  => 'bi-patch-check-fill',
                'warna' => 'text-success'
            ];
        }

        // 2. Cek Status Pembayaran (Lunas)
        foreach ($riwayatPinjaman as $p) {
            if ($p->status_pelunasan == 'lunas') {
                $listNotifikasi[] = [
                    'judul' => 'Tagihan Lunas',
                    'pesan' => 'Pembayaran Rp' . number_format($p->jumlah_pinjaman) . ' berhasil.',
                    'icon'  => 'bi-cash-coin',
                    'warna' => 'text-primary'
                ];
            }
        }

        // Persiapan Data Chart
        $labels = $riwayatPinjaman->map(function($item) {
            return $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M') : '';
        })->filter()->toArray();
        $values = $riwayatPinjaman->pluck('jumlah_pinjaman')->toArray();

        $sisaLimit = $umkm->limit_pinjaman - $umkm->saldo_pinjaman;
        $maxPinjaman = max(0, $sisaLimit);

        return view('umkm.dashboard', compact(
            'umkm', 
            'riwayatPinjaman', 
            'labels', 
            'values', 
            'maxPinjaman', 
            'listNotifikasi',
            'notifikasi'
        ));
    }

    /**
     * Proses Pengajuan Pinjaman
     */
    public function ajukanPinjaman(Request $request)
    {
        $umkm = Umkm::where('pengguna_id', Auth::id())->firstOrFail();
        $maxPinjaman = $umkm->limit_pinjaman - $umkm->saldo_pinjaman;

        $request->validate([
            'jumlah_modal' => "required|numeric|min:10000|max:$maxPinjaman",
        ]);

        DB::transaction(function () use ($request, $umkm) {
            PembiayaanModal::create([
                'umkm_id'          => $umkm->id,
                'jumlah_pinjaman'  => $request->jumlah_modal,
                'tanggal_pinjam'   => now(),
                'tenggat_waktu'    => now()->addMonths(1),
                'status_pelunasan' => 'belum_lunas',
            ]);

            $umkm->increment('saldo_pinjaman', $request->jumlah_modal);
        });

        return redirect()->back()->with('success', 'Pencairan diproses! Dana akan dikirim ke rekening ' . $umkm->nama_bank);
    }

    /**
     * Integrasi Pembayaran Midtrans
     */
    public function bayar($id_pinjaman)
    {
        $umkm = Umkm::where('pengguna_id', Auth::id())->firstOrFail();
        $pinjaman = PembiayaanModal::where('id', $id_pinjaman)
                        ->where('umkm_id', $umkm->id)
                        ->firstOrFail();

        if ($pinjaman->status_pelunasan === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }
        
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id'     => 'PAY-' . $pinjaman->id . '-' . time(), 
                'gross_amount' => (int) $pinjaman->jumlah_pinjaman,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email'      => Auth::user()->email,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return view('umkm.pembayaran', compact('snapToken', 'pinjaman'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Handle Konfirmasi Pembayaran Sukses (Manual/Redirect)
     */
    public function pembayaranSukses($id)
    {
        $pinjaman = PembiayaanModal::findOrFail($id);
        
        if ($pinjaman->status_pelunasan !== 'lunas') {
            DB::transaction(function () use ($pinjaman) {
                $pinjaman->update([
                    'status_pelunasan' => 'lunas',
                    'tanggal_lunas' => now()
                ]);
                $pinjaman->umkm->decrement('saldo_pinjaman', $pinjaman->jumlah_pinjaman);
            });
        }

        return redirect()->route('umkm.dashboard')->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    /**
     * Cetak PDF Bukti Pembayaran
     */
    public function cetakBukti($id)
    {
        $pinjam = PembiayaanModal::with('umkm')->findOrFail($id);
        $umkm = Umkm::where('pengguna_id', Auth::id())->first();

        if ($pinjam->umkm_id !== $umkm->id) {
            abort(403);
        }

        $pdf = Pdf::loadView('umkm.cetak_bukti', compact('pinjam'));
        return $pdf->download('Struk-Pembayaran-'.$pinjam->id.'.pdf');
    }

    /**
     * Menampilkan form edit data UMKM
     */
    public function edit()
    {
        $user = Auth::user();
        $umkm = Umkm::where('pengguna_id', $user->id)->firstOrFail();
        
        return view('umkm.edit_data', compact('umkm'));
    }

    /**
     * Update data UMKM
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $umkm = Umkm::where('pengguna_id', $user->id)->firstOrFail();

        $validatedData = $request->validate([
            'nama_usaha'         => 'required|string|max:255',
            'no_whatsapp'        => 'nullable|numeric',
            'npwp'               => 'nullable|string|max:20',
            'alamat_usaha'       => 'nullable|string',
            'status_tempat'      => 'nullable|string',
            'luas_lahan'         => 'nullable|numeric',
            'kbli'               => 'nullable|string|size:5',
            'jumlah_karyawan'    => 'nullable|integer',
            'modal_usaha'        => 'required|numeric',
            'omzet_tahunan'      => 'nullable|numeric',
            'kapasitas_produksi' => 'nullable|string',
            'sistem_penjualan'   => 'nullable|in:luring,daring,keduanya',
            'deskripsi'          => 'required|string',
            'nama_bank'          => 'required|string',
            'nomor_rekening'     => 'required|numeric',
            'produk_nama.*'      => 'nullable|string',
            'produk_detail.*'    => 'nullable|string',
            'produk_foto.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Olah Portfolio jika ada perubahan
        if ($request->has('produk_nama')) {
            $portfolio = [];
            foreach ($request->produk_nama as $key => $namaProduk) {
                $path = null;
                if ($request->hasFile("produk_foto.$key")) {
                    $path = $request->file("produk_foto.$key")->store('produk', 'public');
                } else {
                    // Jika tidak upload foto baru, gunakan foto lama jika ada
                    $oldPortfolio = $umkm->portfolio_produk ?? [];
                    $path = $oldPortfolio[$key]['foto'] ?? null;
                }
                $portfolio[] = [
                    'nama' => $namaProduk,
                    'detail' => $request->produk_detail[$key] ?? '',
                    'foto' => $path
                ];
            }
            $validatedData['portfolio_produk'] = $portfolio;
        }

        // Update kategori dan limit jika modal berubah
        $modal = $request->modal_usaha;
        if ($modal != $umkm->modal_usaha) {
            if ($modal <= 50000000) {
                $validatedData['kategori'] = 'mikro';
                $validatedData['limit_pinjaman'] = 2000000;
            } elseif ($modal <= 500000000) {
                $validatedData['kategori'] = 'kecil';
                $validatedData['limit_pinjaman'] = 10000000;
            } else {
                $validatedData['kategori'] = 'menengah';
                $validatedData['limit_pinjaman'] = 50000000;
            }
        }

        $umkm->update($validatedData);

        return redirect()->route('umkm.dashboard')->with('success', 'Data berhasil diperbarui!');
    }

    public function accKerjasama($id) {
        $notif = Notifikasi::findOrFail($id);
        $umkm = Umkm::where('pengguna_id', Auth::id())->firstOrFail();
        $mitra = \App\Models\User::findOrFail($notif->pengirim_id);

        DB::transaction(function () use ($notif, $umkm, $mitra) {
            // Update status notifikasi
            $notif->update(['status' => 'disetujui', 'dibaca' => true]);

            // Simpan ke tabel pendaftaran_event dengan status_kolaborasi = 'disetujui'
            // Cek apakah sudah ada record di pendaftaran_event
            $pendaftaran = \App\Models\PendaftaranEvent::where('umkm_id', $umkm->id)
                            ->where('mitra_id', $mitra->id)
                            ->first();

            if (!$pendaftaran) {
                // Jika belum ada, buat baru
                \App\Models\PendaftaranEvent::create([
                    'umkm_id' => $umkm->id,
                    'mitra_id' => $mitra->id,
                    'event_id' => null, // Kolaborasi langsung, bukan dari event
                    'status_kolaborasi' => 'disetujui',
                ]);
            } else {
                // Jika sudah ada, update status
                $pendaftaran->update(['status_kolaborasi' => 'disetujui']);
            }

            // Kirim notifikasi ke mitra bahwa kolaborasi diterima
            Notifikasi::create([
                'pengguna_id' => $mitra->id,
                'pengirim_id' => Auth::id(),
                'judul' => 'Kolaborasi Diterima',
                'pesan' => "UMKM {$umkm->nama_usaha} telah menyetujui kolaborasi dengan Anda.",
                'kategori' => 'kolaborasi',
                'status' => 'disetujui',
                'dibaca' => false
            ]);
        });

        return back()->with('success', 'Kerjasama diterima! Partner sekarang muncul di daftar Partner Saya mitra.');
    }

    public function tolakKerjasama($id) {
        $notif = Notifikasi::findOrFail($id);
        $umkm = Umkm::where('pengguna_id', Auth::id())->firstOrFail();
        $mitra = \App\Models\User::findOrFail($notif->pengirim_id);

        DB::transaction(function () use ($notif, $umkm, $mitra) {
            // Update status notifikasi
            $notif->update(['status' => 'ditolak', 'dibaca' => true]);

            // Update status di pendaftaran_event jika ada
            $pendaftaran = \App\Models\PendaftaranEvent::where('umkm_id', $umkm->id)
                            ->where('mitra_id', $mitra->id)
                            ->first();

            if ($pendaftaran) {
                $pendaftaran->update(['status_kolaborasi' => 'ditolak']);
            }

            // Kirim notifikasi ke mitra bahwa kolaborasi ditolak
            Notifikasi::create([
                'pengguna_id' => $mitra->id,
                'pengirim_id' => Auth::id(),
                'judul' => 'Kolaborasi Ditolak',
                'pesan' => "UMKM {$umkm->nama_usaha} telah menolak kolaborasi dengan Anda.",
                'kategori' => 'kolaborasi',
                'status' => 'ditolak',
                'dibaca' => false
            ]);
        });

        return back()->with('info', 'Kerjasama ditolak.');
    }

    /**
     * Menampilkan daftar event yang tersedia untuk UMKM
     */
    public function listEvents()
    {
        $user = Auth::user();
        $umkm = Umkm::where('pengguna_id', $user->id)->first();

        if (!$umkm) {
            return redirect()->route('umkm.dashboard')->with('error', 'Anda harus melengkapi data UMKM terlebih dahulu.');
        }

        // Ambil event yang masih tersedia (kuota belum penuh)
        $events = Event::with('mitra')
            ->where('tanggal', '>=', now())
            ->get()
            ->map(function($event) use ($umkm) {
                // Hitung jumlah pendaftar
                $jumlahPendaftar = PendaftaranEvent::where('event_id', $event->id)->count();
                $sisaKuota = $event->kuota - $jumlahPendaftar;
                
                // Cek apakah UMKM sudah mendaftar
                $sudahDaftar = PendaftaranEvent::where('event_id', $event->id)
                    ->where('umkm_id', $umkm->id)
                    ->exists();

                $event->sisa_kuota = $sisaKuota;
                $event->jumlah_pendaftar = $jumlahPendaftar;
                $event->sudah_daftar = $sudahDaftar;
                $event->tersedia = $sisaKuota > 0 && !$sudahDaftar;
                
                return $event;
            })
            ->filter(function($event) {
                return $event->sisa_kuota > 0; // Hanya tampilkan yang masih ada kuota
            });

        return view('umkm.events', compact('events', 'umkm'));
    }

    /**
     * Proses pendaftaran UMKM ke event
     */
    public function daftarEvent($event_id)
    {
        $user = Auth::user();
        $umkm = Umkm::where('pengguna_id', $user->id)->firstOrFail();
        $event = Event::findOrFail($event_id);

        // Cek kuota
        $jumlahPendaftar = PendaftaranEvent::where('event_id', $event_id)->count();
        if ($jumlahPendaftar >= $event->kuota) {
            return back()->with('error', 'Maaf, kuota event ini sudah penuh.');
        }

        // Cek apakah sudah mendaftar
        $sudahDaftar = PendaftaranEvent::where('event_id', $event_id)
            ->where('umkm_id', $umkm->id)
            ->exists();

        if ($sudahDaftar) {
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        // Simpan pendaftaran
        DB::transaction(function () use ($event, $umkm) {
            PendaftaranEvent::create([
                'event_id' => $event->id,
                'umkm_id' => $umkm->id,
                'mitra_id' => $event->mitra_id,
                'status_kolaborasi' => 'pending', // Status awal pendaftaran event
            ]);

            // Kirim notifikasi ke mitra
            Notifikasi::create([
                'pengguna_id' => $event->mitra_id,
                'pengirim_id' => $umkm->pengguna_id,
                'judul' => 'Pendaftaran Event Baru',
                'pesan' => "UMKM {$umkm->nama_usaha} telah mendaftar ke event '{$event->nama_event}' Anda.",
                'kategori' => 'event',
                'data_id' => $event->id,
                'status' => 'pending',
                'dibaca' => false
            ]);
        });

        return back()->with('success', 'Pendaftaran event berhasil!');
    }
}