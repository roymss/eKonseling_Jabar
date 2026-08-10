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
use Illuminate\Validation\ValidationException;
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
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
            'no_telp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'string', 'in:Laki-laki,Perempuan'],
            'status_kawin' => ['nullable', 'string', 'in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati'],
            'agama' => ['nullable', 'string', 'max:50'],
            'perangkat_daerah' => ['nullable', 'string', 'max:255'],
            'alamat_lengkap' => ['nullable', 'string'],
        ]);

        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'password' => Hash::make($request->password),
            'tempat_lahir' => $request->tempat_lahir ?? '',
            'tanggal_lahir' => $request->tanggal_lahir ?? '',
            'jenis_kelamin' => $request->jenis_kelamin ?? '',
            'status_kawin' => $request->status_kawin ?? '',
            'agama' => $request->agama ?? '',
            'perangkat_daerah' => $request->perangkat_daerah ?? '',
            'alamat_lengkap' => $request->alamat_lengkap ?? '',
            'foto' => '',
            'level' => 'user',
            'blokir' => 'N',
            'id_session' => session()->getId(),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
