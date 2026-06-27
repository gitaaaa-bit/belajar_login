<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Tampilkan daftar semua role
     */
    public function index()
    {
        $roles = Role::with('permissions')->paginate(10);

        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Tampilkan form tambah role
     */
    public function create()
    {
        $permissions = Permission::all()->groupBy(
            fn ($permission) => $this->groupLabel($permission->name)
        );

        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Tentukan label grup untuk sebuah permission berdasarkan namanya.
     * Contoh: "view-users" -> "Users", "view-roles" -> "Roles",
     *         "view-dashboard" -> "Dashboard"
     */
    private function groupLabel(string $permissionName): string
    {
        // Ambil bagian setelah kata kerja pertama (view/create/edit/delete)
        $withoutVerb = preg_replace('/^(view|create|edit|delete)-/', '', $permissionName);

        return ucfirst($withoutVerb);
    }

    /**
     * Simpan role baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create([
            'name' => $request->name,
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit role
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy(
            fn ($permission) => $this->groupLabel($permission->name)
        );

        // Daftar nama permission yang sudah dimiliki role ini
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update role
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        // Sesuai instruksi: gunakan syncPermissions() untuk update
        $role->syncPermissions($request->permissions ?? []);

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Hapus role
     */
    public function destroy(Role $role)
    {
        // Jangan biarkan role admin terhapus, supaya sistem tidak terkunci
        if ($role->name === 'admin') {
            return redirect()
                ->route('admin.roles.index')
                ->with('error', 'Role admin tidak dapat dihapus.');
        }

        $role->delete();

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}