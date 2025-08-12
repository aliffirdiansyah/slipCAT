<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;

use OwenIt\Auditing\Models\Audit;

class userController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Gabungan pencarian nama & ID karyawan
        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->keyword . '%')->orWhere('idKaryawan', 'like', '%' . $request->keyword . '%');
            });
        }

        // Filter jabatan
        if ($request->filled('jabatan')) {
            $query->where('jabatan', 'like', '%' . $request->jabatan . '%');
        }

        // Filter daerah
        if ($request->filled('daerah')) {
            $query->where('daerah', 'like', '%' . $request->daerah . '%');
        }

        // Pagination khusus untuk user
        $data = $query
            ->latest()
            ->paginate(5, ['*'], 'user_page')
            ->appends($request->except('user_page'));

        // Pagination khusus untuk audit
        $logs = Audit::where('auditable_type', User::class)
            ->with([
                'user' => fn($q) => $q->withTrashed(),
                'auditable' => fn($q) => $q->withTrashed(),
            ])
            ->when($request->filled('user'), function ($q) use ($request) {
                $userIds = User::withTrashed()
                    ->where(function ($query) use ($request) {
                        $search = $request->user;
                        $query->where('name', 'like', "%{$search}%")->orWhere('idKaryawan', 'like', "%{$search}%");
                    })
                    ->pluck('id');

                $q->whereIn('auditable_id', $userIds);
            })
            ->latest()
            ->paginate(5, ['*'], 'audit_page')
            ->appends($request->except('audit_page'));

        $daerahList = User::select('daerah')->distinct()->orderBy('daerah')->pluck('daerah');

        $jabatanList = User::select('jabatan')->distinct()->orderBy('jabatan')->pluck('jabatan');

        return view('users.index', compact('jabatanList', 'daerahList', 'data', 'logs'))->with('i', ($request->input('user_page', 1) - 1) * 5);
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();

        // Ambil ID terakhir dari database
        $lastUser = User::where('idKaryawan', 'like', 'KRY-%')->orderBy('idKaryawan', 'desc')->first();

        if ($lastUser) {
            $lastNumber = (int) str_replace('KRY-', '', $lastUser->idKaryawan);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        // Format jadi KRY-001, KRY-002, dst
        $nextId = 'KRY-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('users.create', compact('roles', 'nextId'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'idKaryawan' => 'required|unique:users,idKaryawan',
            'name' => 'required',
            'password' => 'required',
            'roles' => 'required',
            'jabatan' => 'required',
            'daerah' => 'required',
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $user->assignRole($request->input('roles'));

        return redirect()->route('users.index')->with('Success', 'User Created Successfully');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return view('users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    public function update(Request $request, User $user)
    {
        // Validasi input
        $validated = $request->validate([
            'idKaryawan' => 'required|unique:users,idKaryawan,' . $user->id,
            'name' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'daerah' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
            'roles' => 'sometimes|array',
        ]);

        // Update data dasar
        $user->fill([
            'idKaryawan' => $validated['idKaryawan'],
            'name' => $validated['name'],
            'jabatan' => $validated['jabatan'],
            'daerah' => $validated['daerah'],
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Update role jika user punya izin
        if (Auth::user()->can('all-akses') && $request->has('roles')) {
            $user->syncRoles($request->input('roles'));
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        Excel::import(new UsersImport(), $request->file('file'));

        return redirect()->route('users.index')->with('success', 'User berhasil diimport!');
    }

    public function trash()
    {
        $users = User::onlyTrashed()->get(); // hanya data yang sudah dihapus
        return view('users.trash', compact('users'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->back()->with('success', 'User berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'User berhasil dihapus permanen.');
    }
}
