<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:pengguna,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:umkm,mitra'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nik' => null,
        ]);

        // Pastikan user sudah tersimpan dan memiliki ID
        $user->refresh();

        event(new Registered($user));

        // Kirim notifikasi ke admin jika yang daftar adalah mitra
        if ($request->role === 'mitra') {
            $admins = User::where('role', 'admin')->get();
            if ($admins->count() > 0) {
                foreach ($admins as $admin) {
                    // Pastikan admin ID valid sebelum membuat notifikasi
                    if ($admin->id) {
                        \App\Models\Notifikasi::create([
                            'pengguna_id' => $admin->id,
                            'pengirim_id' => $user->id,
                            'judul' => 'Pendaftaran Mitra Baru',
                            'pesan' => "Mitra baru '{$user->name}' telah mendaftar ke sistem.",
                            'kategori' => 'pendaftaran',
                            'status' => 'pending',
                            'dibaca' => false
                        ]);
                    }
                }
            }
        }

        Auth::login($user);

        $role = $user->role;
        if ($role === 'admin') {
            return redirect(route('admin.dashboard'));
        } elseif ($role === 'mitra') {
            return redirect(route('mitra.dashboard'));
        }

        return redirect(route('umkm.dashboard'));
    }
}
