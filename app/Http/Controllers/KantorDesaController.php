<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class KantorDesaController extends Controller
{
    public function index()
    {
        if (Auth::user()->status != 'aktif') {
            abort(403, 'Akses ditolak.');
        }

        $users = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['sekretaris', 'staff-Tu']);
        })->get();

        return view('admin.kantor-desa.index', compact('users'));
    }


    public function create()
    {
        $roles = Role::whereIn('name', ['staff-Tu', 'sekretaris'])->get();
        return view('admin.kantor-desa.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:users,nip',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|exists:roles,name'
        ]);

        $user = User::create([
            'nip' => $request->nip,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'aktif'
        ]);

        $user->assignRole($request->role);

        return redirect()->route('kantor-desa.index')->with('success', 'Anggota kantor desa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::whereIn('name', ['staff-Tu', 'sekretaris'])->get();
        return view('admin.kantor-desa.edit', compact('user', 'roles'));
    }
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nip' => 'required|unique:users,nip,' . $user->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'role' => 'required|exists:roles,name',
            'status' => 'required|in:aktif,pending,ditolak'
        ]);

        $user->update([
            'nip' => $request->nip,
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status
        ]);

        if ($request->password) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        // Sync role
        $user->syncRoles($request->role);

        return redirect()->route('kantor-desa.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('kantor-desa.index')->with('success', 'Data berhasil dihapus!');
    }
}
