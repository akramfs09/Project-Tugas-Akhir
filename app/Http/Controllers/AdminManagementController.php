<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdminRequest;
use App\Models\AdminProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    /**
     * Daftar semua admin
     */
    public function index()
    {
        $admins = User::with('adminProfile')
            ->whereHas('role', function ($query) {
                $query->whereIn('nama_role', ['admin', 'super_admin']);
            })
            ->orderBy('id')
            ->paginate(10);

        return view('admin.admins.index', compact('admins'));
    }

    /**
     * Form tambah admin
     */
    public function create()
    {
        return view('admin.admins.create');
    }

    /**
     * Simpan admin baru
     */
    public function store(StoreAdminRequest $request)
    {
        try {
            DB::beginTransaction();

            // Ambil role 'admin'
            $adminRole = Role::where('nama_role', 'admin')->firstOrFail();

            // Buat user
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(), // Langsung terverifikasi
            ]);

            // Buat admin profile
            AdminProfile::create([
                'user_id' => $user->id,
                'nama_lengkap' => $request->nama_lengkap,
                'divisi' => $request->divisi,
                'jabatan' => $request->jabatan,
                'no_hp' => $request->no_hp,
            ]);

            DB::commit();

            return redirect()->route('admin.admins.index')
                ->with('success', 'Admin baru berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Hapus admin (soft delete)
     */
    public function destroy(User $user)
    {
        // Cegah menghapus diri sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // Cegah menghapus super_admin lain (opsional)
        if ($user->isSuperAdmin() && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'Anda tidak memiliki izin.');
        }

        $user->delete();

        return back()->with('success', 'Admin berhasil dihapus.');
    }
}