<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Redirect siswa to Data Peminjaman page
            if (Auth::user()->role === 'siswa') {
                return redirect()->route('loans.data-peminjaman');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Display a listing of users (admin only).
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa');

        if ($request->has('kelas') && $request->kelas != '') {
            $query->where('kelas', $request->kelas);
        }

        $users = $query->orderBy('name')->paginate(15);
        $kelas = ['X', 'XI', 'XII'];

        return view('users.index', compact('users', 'kelas'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $kelas = ['X', 'XI', 'XII'];
        return view('users.create', compact('kelas'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6'],
            'kelas' => ['required', 'in:X,XI,XII'],
            'jenis_kelamin' => ['required', 'in:L,P'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'siswa',
            'kelas' => $validated['kelas'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
        ]);

        return redirect()->route('users.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $kelas = ['X', 'XI', 'XII'];
        return view('users.edit', compact('user', 'kelas'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', 'min:6'],
            'kelas' => ['required', 'in:X,XI,XII'],
            'jenis_kelamin' => ['required', 'in:L,P'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->kelas = $validated['kelas'];
        $user->jenis_kelamin = $validated['jenis_kelamin'];

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
