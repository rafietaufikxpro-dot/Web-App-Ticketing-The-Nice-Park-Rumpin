<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StaffController extends Controller
{
    /**
     * Tampilkan daftar seluruh akun karyawan / staf & administrator.
     */
    public function index(): View
    {
        $staffMembers = User::whereIn('role', ['admin', 'petugas_loket', 'staf_marketing'])
            ->withCount(['checkedInTickets', 'reviewedSubmissions'])
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'staf_marketing' THEN 2 WHEN 'petugas_loket' THEN 3 ELSE 4 END")
            ->latest()
            ->paginate(15);

        return view('admin.staff.index', compact('staffMembers'));
    }

    /**
     * Form tambah akun karyawan baru.
     */
    public function create(): View
    {
        return view('admin.staff.create');
    }

    /**
     * Simpan akun karyawan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', Rule::in(['admin', 'petugas_loket', 'staf_marketing'])],
            'password' => ['required', 'confirmed', Password::defaults()],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap karyawan wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email ini sudah digunakan.',
            'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'role.required' => 'Jabatan/peran karyawan wajib dipilih.',
            'role.in' => 'Peran karyawan tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $staff = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        ActivityLog::record(
            'staff.created',
            "Menambahkan akun karyawan baru: {$staff->name} ({$staff->roleLabel()})",
            $staff
        );

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun karyawan {$staff->name} ({$staff->roleLabel()}) berhasil ditambahkan.");
    }

    /**
     * Form ubah data & peran karyawan.
     */
    public function edit(User $staff): View
    {
        if ($staff->isCustomer()) {
            abort(404);
        }

        return view('admin.staff.edit', compact('staff'));
    }

    /**
     * Perbarui data, peran, status aktif, atau kata sandi karyawan.
     */
    public function update(Request $request, User $staff): RedirectResponse
    {
        if ($staff->isCustomer()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', Rule::in(['admin', 'petugas_loket', 'staf_marketing'])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], [
            'name.required' => 'Nama lengkap karyawan wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email ini sudah digunakan.',
            'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'role.required' => 'Jabatan/peran karyawan wajib dipilih.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $isActive = $request->boolean('is_active');

        if ($staff->id === $request->user()->id && (! $isActive || $validated['role'] !== 'admin')) {
            return redirect()
                ->route('admin.staff.edit', $staff)
                ->with('error', 'Anda tidak dapat menonaktifkan atau menurunkan peran akun Administrator Anda sendiri.');
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $staff->update($updateData);

        ActivityLog::record(
            'staff.updated',
            "Memperbarui akun karyawan: {$staff->name} (Peran: {$staff->roleLabel()}, Status: ".($staff->is_active ? 'Aktif' : 'Nonaktif').')',
            $staff
        );

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Data karyawan {$staff->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun karyawan (tidak boleh menghapus diri sendiri).
     */
    public function destroy(Request $request, User $staff): RedirectResponse
    {
        if ($staff->isCustomer()) {
            abort(404);
        }

        if ($staff->id === $request->user()->id) {
            return redirect()
                ->route('admin.staff.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $staff->name;
        $roleLabel = $staff->roleLabel();
        $staff->delete();

        ActivityLog::record(
            'staff.deleted',
            "Menghapus akun karyawan: {$name} ({$roleLabel})"
        );

        return redirect()
            ->route('admin.staff.index')
            ->with('success', "Akun karyawan {$name} berhasil dihapus.");
    }
}
