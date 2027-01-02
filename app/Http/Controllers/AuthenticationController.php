<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Validation\ValidationException;

class AuthenticationController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function login()
    {
        return view('auth.react-login');
    }

    /**
     * Menampilkan halaman registrasi pengguna.
     */
    public function register()
    {
        return view('auth.react-register');
    }

    /**
     * Menampilkan halaman registrasi tamu.
     */
    public function registerGuest()
    {
        return view('auth.react-register-guest');
    }

    /**
     * Menyimpan data pengguna baru ke dalam database.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name'       => 'required|string|max:255',
                'username'   => 'required|string|max:255|unique:users',
                'email'      => 'required|email|max:255|unique:users',
                'password'   => 'required|min:6',
                'repassword' => 'required|same:password',
                'role'       => 'required|in:Admin,Analis,PIC,superadmin',
            ]);

            unset($validatedData['repassword']);

            // ✅ Otomatis isi organization_guid sesuai dengan pembuat akun
            if ($creator = auth()->user()) {
                if (!in_array($creator->role, ['Admin', 'superadmin'], true)) {
                    abort(403);
                }

                $validatedData['organization_guid'] = $creator->organization_guid;
            } else {
                // Self-registration /register-guest must never grant a privileged role
                $validatedData['role'] = 'Analis';
            }

            // is_active akan otomatis true karena default di migration & model boot()
            User::create($validatedData);

            Alert::success('Success', 'User has been created successfully!');
            return redirect()->back()->with('success', 'User created successfully.');
        } catch (ValidationException $e) {
            $errorMessage = $e->validator->errors()->first();
            Alert::error('Error', $errorMessage)->showConfirmButton('OK', '#3085d6');
            return redirect()->back()->withInput()->with('error', $errorMessage);
        }
    }

    /**
     * Mengotentikasi pengguna berdasarkan kredensial yang diberikan.
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->string('username')->trim()->toString();
        $credentials = [
            filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username' => $login,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials)) {
            // 🔒 Cek status aktif/non-aktif
            if (!Auth::user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with('loginError', 'Akun Anda tidak aktif. Hubungi administrator.');
            }

            // ✅ REGENERATE SESSION SETELAH LOGIN (WAJIB!)
            $request->session()->regenerate();
            // ✅ REGENERATE CSRF TOKEN BARU
            $request->session()->regenerateToken();

            $role = strtolower(Auth::user()->role);

            switch ($role) {
                case 'admin':
                    return redirect()->intended(route('dashboard.index'));
                case 'analis':
                    return redirect()->intended(route('logbook.index'));
                case 'pic':
                    return redirect()->intended(route('dashboard.index'));
                case 'superadmin':
                    return redirect()->intended(route('superadmin.index'));
                default:
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->with('loginError', 'Role tidak dikenali. Hubungi administrator.');
            }
        }

        // ✅ TAMBAHKAN INI: Flash message yang lebih informatif
        return back()
            ->withInput($request->only('username'))
            ->withErrors([
                'username' => 'Username atau password salah.',
            ])
            ->with('loginError', 'Username atau password salah.');
    }

    /**
     * Melakukan logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    /**
     * Menampilkan daftar semua pengguna dengan search & filter.
     * ✅ DIPERBAIKI: Filter berdasarkan organization_guid user yang login
     */
    public function userList(Request $request)
    {
        $currentUser = auth()->user();
        
        $query = User::query();

        // ✅ FILTER BERDASARKAN ORGANIZATION_GUID
        // Superadmin bisa melihat semua user, user lain hanya melihat user dalam organisasinya
        if ($currentUser->role !== 'superadmin' && !empty($currentUser->organization_guid)) {
            $query->where('organization_guid', $currentUser->organization_guid);
        }

        // 🔍 Search by username, name, or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'LIKE', "%{$search}%")
                    ->orWhere('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // 🔽 Filter by Role
        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // 🔽 Filter by Status (is_active)
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status === 'active');
        }

        // 📊 Paginate & preserve query params
        $users = $query->orderBy('is_active', 'desc')
            ->orderBy('name', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('auth.react-users', compact('users'));
    }

    /**
     * Menampilkan halaman edit untuk pengguna tertentu.
     */
    public function editUser($id)
    {
        // ✅ Load relasi organization agar bisa diakses di Blade
        $user = User::with('organization')->find($id);

        if (!$user) {
            return redirect()->route('user.index')->with('error', 'User not found.');
        }

        // ✅ SECURITY: Cek apakah user yang di-edit berada dalam organisasi yang sama
        $currentUser = auth()->user();
        if ($currentUser->role !== 'superadmin' && 
            $currentUser->organization_guid !== $user->organization_guid) {
            return redirect()->route('user.index')->with('error', 'Access denied.');
        }

        return view('auth.react-edit-user', compact('user'));
    }

    /**
     * Menyimpan perubahan data pengguna.
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('user.index')->with('error', 'User not found.');
        }

        // ✅ SECURITY: Cek apakah user yang di-edit berada dalam organisasi yang sama
        $currentUser = auth()->user();
        if ($currentUser->role !== 'superadmin' && 
            $currentUser->organization_guid !== $user->organization_guid) {
            return redirect()->route('user.index')->with('error', 'Access denied.');
        }

        $validatedData = $request->validate([
            'name'      => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users,username,' . $id . ',guid',
            'email'     => 'required|string|email|max:255|unique:users,email,' . $id . ',guid',
            'password'  => 'nullable|string|min:6|confirmed',
            'role'      => 'sometimes|required|in:Admin,Analis,PIC,superadmin',
            'is_active' => 'nullable|boolean',
        ]);

        $user->name     = $request->input('name');
        $user->username = $request->input('username');
        $user->email    = $request->input('email');

        if ($request->has('role')) {
            $user->role = $request->input('role');
        }

        // Update status aktif/non-aktif jika dikirim
        if ($request->has('is_active')) {
            $user->is_active = $request->boolean('is_active');
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }

        $user->save();

        alert()->success('Success', 'User has been updated successfully!');
        return redirect()->route('user.edit', ['id' => $id])->with('success', 'User updated successfully');
    }

    /**
     * Menghapus pengguna dari database.
     */
    public function deleteUser($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found or deletion failed.');
        }

        // ✅ SECURITY: Cek apakah user yang dihapus berada dalam organisasi yang sama
        $currentUser = auth()->user();
        if ($currentUser->role !== 'superadmin' && 
            $currentUser->organization_guid !== $user->organization_guid) {
            return redirect()->back()->with('error', 'Access denied.');
        }

        $user->delete();

        Alert::success('Deleted', 'User has been deleted successfully!');
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle status aktif/non-aktif pengguna.
     */
    public function toggleStatus($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // ✅ SECURITY: Cek apakah user yang di-toggle berada dalam organisasi yang sama
        $currentUser = auth()->user();
        if ($currentUser->role !== 'superadmin' && 
            $currentUser->organization_guid !== $user->organization_guid) {
            return redirect()->back()->with('error', 'Access denied.');
        }

        // Toggle status aktif/non-aktif
        $user->is_active = !$user->is_active;

        // ✅ LOGIKA: Jika user DI-AKTIFKAN dan belum punya organization_guid,
        // otomatis isi dengan organization_guid milik user yang sedang login (admin/pengelola).
        if ($user->is_active && empty($user->organization_guid)) {
            if (auth()->check() && !empty(auth()->user()->organization_guid)) {
                $user->organization_guid = auth()->user()->organization_guid;
            }
        }

        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';
        Alert::success('Success', "User has been {$status} successfully!");
        return redirect()->back()->with('success', "User {$status} successfully.");
    }
}