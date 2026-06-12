<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arsip;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Surat;
use App\Models\AccountRequest;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();

        $totalHariIni = Surat::whereDate('created_at', $today)->count();
        $totalMingguIni = Surat::whereBetween('created_at', [$weekStart, now()])->count();
        $totalBulanIni = Surat::whereBetween('created_at', [$monthStart, now()])->count();

        $userPalingAktif = User::withCount('arsip')
            ->orderBy('arsip_count', 'desc')
            ->first();
        $userPalingAktifName = $userPalingAktif ? $userPalingAktif->name : '-';

        $totalArsip = Surat::count();
        $arsipAktif = Surat::where('status','aktif')->count();
        $arsipNonaktif = Surat::where('status','nonaktif')->count();

        $chartData = Surat::selectRaw('DATE(created_at) as date, count(*) as total')
            ->where('created_at', '>=', $weekStart)
            ->groupBy('date')
            ->pluck('total','date')
            ->toArray();

        return view('dashboard.superadmin', compact(
            'totalHariIni', 'totalMingguIni', 'totalBulanIni',
            'userPalingAktifName', 'totalArsip', 'arsipAktif', 'arsipNonaktif', 'chartData'
        ));
    }

    public function createAdmin()
    {
        $admins = User::where('role', 'admin')->get();

        $pendingRequests = AccountRequest::where('target_role', 'admin')
            ->where('status', 'pending')
            ->whereNotNull('target_user_id')
            ->get()
            ->groupBy('target_user_id');

        return view('dashboard.create-admin', compact('admins','pendingRequests'));
    }

    public function editAdmin(Request $request, $id)
    {
        $admin = \App\Models\User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'jabatan' => 'required|string|max:100',
            'pangkat' => 'required|string|max:100',
            'golongan' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email,' . $admin->id,
        ]);

    if ($request->filled('password')) {
        $validated['password'] = bcrypt($request->password);
    }

    $admin->update($validated);

    return redirect()->route('dashboard.create-admin')->with('success', 'Data admin berhasil diperbarui!');
    }

    public function ajukanEditAdmin(Request $request, $id)
{
    AccountRequest::create([
        'requested_by' => auth()->id(),
        'target_role' => 'admin',
        'action' => 'update',
        'target_user_id' => $id,
        'data' => $request->except('_token'),
        'status' => 'pending'
    ]);

    return back()->with('success','Pengajuan edit admin dikirim ke pimpinan.');
}

public function ajukanHapusAdmin(Request $request, $id)
{
    $request->validate([
        'alasan' => 'required'
    ]);

    AccountRequest::create([
        'requested_by' => auth()->id(),
        'target_role' => 'admin',
        'action' => 'delete',
        'target_user_id' => $id,
        'data' => [
            'alasan' => $request->alasan
        ],
        'status' => 'pending'
    ]);

    return back()->with('success','Pengajuan hapus admin dikirim ke pimpinan.');
}


    public function updateAdmin(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'nip' => 'required',
            'jabatan' => 'required',
            'pangkat' => 'required',
            'golongan' => 'required',
            'email' => 'required|email',
        ]);

        AccountRequest::create([
            'requested_by' => auth()->id(),
            'target_role' => 'admin',
            'action' => 'update',
            'target_user_id' => $id,
            'data' => $validated,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan edit admin menunggu persetujuan pimpinan.');
    }


    public function deleteAdmin($id)
    {
        AccountRequest::create([
            'requested_by' => auth()->id(),
            'target_role' => 'admin',
            'action' => 'delete',
            'target_user_id' => $id,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan penghapusan admin menunggu persetujuan pimpinan.');
    }

    public function storeAdmin(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'nip' => 'required',
            'jabatan' => 'required',
            'pangkat' => 'required',
            'golongan' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed',
        ]);

        AccountRequest::create([
            'requested_by' => auth()->id(),
            'target_role' => 'admin',
            'action' => 'create',
            'data' => [
                ...$validated,
                'password' => bcrypt($validated['password']),
            ],
            'alasan'         => $request->alasan,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan pembuatan admin menunggu persetujuan pimpinan.');
    }

    public function createUser()
    {
        $users = \App\Models\User::where('role', 'user')->orderBy('created_at', 'desc')->get();
        return view('dashboard.create-user', compact('users'));
    }

    public function storeUser(Request $request)
    {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'nip' => 'required|string|max:50|unique:users,nip',
        'jabatan' => 'required|string|max:100',
        'pangkat' => 'required|string|max:50',
        'golongan' => 'required|string|max:50',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    \App\Models\User::create([
        'name' => $validated['name'],
        'nip' => $validated['nip'],
        'jabatan' => $validated['jabatan'],
        'pangkat' => $validated['pangkat'],
        'golongan' => $validated['golongan'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => 'user',
    ]);

    return redirect()->route('dashboard.create-user')->with('success', 'User berhasil ditambahkan!');
    }

    public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'nip' => 'required|string|max:50|unique:users,nip,' . $user->id,
        'jabatan' => 'required|string|max:100',
        'pangkat' => 'required|string|max:50',
        'golongan' => 'required|string|max:50',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    if ($request->filled('password')) {
        $validated['password'] = bcrypt($request->password);
    } else {
        unset($validated['password']);
    }

    $user->update($validated);

    return redirect()
        ->route('dashboard.create-user')
        ->with('success', 'User berhasil diperbarui!');
}


    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('dashboard.create-user')->with('success', 'User berhasil dihapus!');
    }

    public function createPimpinan()
    {
        $pimpinans = User::where('role', 'pimpinan')->get();

        $pendingRequests = AccountRequest::where('target_role', 'pimpinan')
            ->where('status', 'pending')
            ->whereNotNull('target_user_id')
            ->get()
            ->groupBy('target_user_id');

        return view('dashboard.create-pimpinan', compact(
            'pimpinans',
            'pendingRequests'
        ));
    }

    public function storePimpinan(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'nip' => 'required',
        'jabatan' => 'required',
        'pangkat' => 'required',
        'golongan' => 'required',
        'email' => 'required|email',
        'password' => 'required|confirmed',
    ]);

    AccountRequest::create([
        'requested_by' => auth()->id(),
        'target_role' => 'pimpinan',
        'action' => 'create',
        'data' => [
            ...$validated,
            'password' => bcrypt($validated['password']),
        ],
        'status' => 'pending'
    ]);

    return back()->with('success','Pengajuan pimpinan menunggu persetujuan.');
}


public function updatePimpinan(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required',
        'nip' => 'required',
        'email' => 'required|email',
    ]);

    AccountRequest::create([
        'requested_by' => auth()->id(),
        'target_role' => 'pimpinan',
        'action' => 'update',
        'target_user_id' => $id,
        'data' => $validated,
        'status' => 'pending'
    ]);

    return back()->with('success','Pengajuan edit pimpinan menunggu persetujuan.');
}


public function deletePimpinan($id)
{
    AccountRequest::create([
        'requested_by' => auth()->id(),
        'target_role' => 'pimpinan',
        'action' => 'delete',
        'target_user_id' => $id,
        'status' => 'pending'
    ]);

    return back()->with('success','Pengajuan hapus pimpinan menunggu persetujuan.');
}


    public function arsipIndex()
    {
        $arsips = \App\Models\Arsip::orderBy('created_at', 'desc')->get();
        return view('dashboard.arsip-index', compact('arsips'));
    }

    public function semuaSurat()
    {
        $surats = Surat::orderBy('created_at', 'desc')->get();
        $surats = Surat::latest()->get();

        return view('dashboard.superadmin-surat', compact('surats'));
    }


}
