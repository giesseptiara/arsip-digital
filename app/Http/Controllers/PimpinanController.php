<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;
use App\Models\User;
use App\Models\SuratPengajuan;
use App\Services\TfidfService;
use Illuminate\Support\Facades\Auth;
use Smalot\PdfParser\Parser;
use App\Models\AccountRequest;
use Illuminate\Support\Facades\Hash;


class PimpinanController extends Controller
{
    public function dashboard(Request $request, TfidfService $tfidf)
{
    $query   = $request->q;
    $tanggal = $request->tanggal;

    $baseQuery = Surat::with(['pengirim', 'balasan'])
        ->when($tanggal, function ($q) use ($tanggal) {
            $q->where(function ($qq) use ($tanggal) {
                $qq->whereDate('tanggal_surat', $tanggal)
                   ->orWhereDate('created_at', $tanggal);
            });
        });

    $totalSurat = (clone $baseQuery)->count();

    $suratMasuk = (clone $baseQuery)
        ->where('tipe', 'masuk')
        ->count();

    $suratDibalas = (clone $baseQuery)
        ->whereHas('balasan')
        ->count();

    $listQuery = (clone $baseQuery)->orderByDesc('created_at');

    $listSurat = $listQuery
        ->paginate(10)
        ->withQueryString();

    if ($query) {
        $ranked = $tfidf->rank($listQuery->get(), $query);
        $listSurat = collect($ranked)->paginate(10);
    }

    $suratPerAdmin = User::where('role', 'admin')
        ->withCount('surat')
        ->get()
        ->map(function ($admin) {
            return [
                'name' => $admin->name,
                'total_surat' => (int) $admin->surat_count
            ];
        });

    $pengajuanHapus = SuratPengajuan::with('surat.pengirim')
    ->where('tipe', 'hapus')
    ->where('status', 'pending')
    ->orderByDesc('created_at')
    ->paginate(10, ['*'], 'pengajuan_page');
    
    $approvalAkun = AccountRequest::with(['requester', 'targetUser'])
    ->where('status', 'pending')
    ->whereIn('target_role', ['admin', 'pimpinan'])
    ->orderByDesc('created_at')
    ->paginate(10, ['*'], 'akun_page');

    return view('dashboard.pimpinan', compact(
        'totalSurat',
        'suratMasuk',
        'suratDibalas',
        'listSurat',
        'suratPerAdmin',
        'pengajuanHapus',
        'approvalAkun'
    ));
}

    public function setujuiPengajuan($id)
    {
        $ajuan = SuratPengajuan::with('surat')->findOrFail($id);

        $ajuan->update([
            'status'       => 'approved',
            'pimpinan_id' => auth()->user()->id
        ]);

        $ajuan->surat->delete();

        return back()->with('success', 'Pengajuan penghapusan disetujui.');
    }

    public function detailAccountRequest($id)
    {
        $request = AccountRequest::with(['requester', 'targetUser'])
            ->findOrFail($id);

        return view('dashboard.pimpinan-akun-detail', compact('request'));
    }

    public function tolakPengajuan($id)
    {
        SuratPengajuan::findOrFail($id)->update([
            'status'      => 'rejected',
            'pimpinan_id' => auth()->user()->id
        ]);

        return back()->with('success', 'Pengajuan penghapusan ditolak.');
    }
    public function showSurat(Surat $surat)
    {
        return view('dashboard.pimpinan.show', compact('surat'));
    }

    public function approve($id)
    {
        $request = AccountRequest::findOrFail($id);

        if ($request->action === 'create') {

            User::create([
                ...$request->data,
                'role' => $request->target_role
            ]);

        } elseif ($request->action === 'update') {

            $user = User::find($request->target_user_id);
            $user->update($request->data);

        } elseif ($request->action === 'delete') {

            User::find($request->target_user_id)?->delete();
        }

        $request->update(['status' => 'approved']);

        return back()->with('success', 'Pengajuan disetujui.');
    }

    public function rejectAccount($id)
    {
        $request = AccountRequest::findOrFail($id);

        $request->update([
            'status' => 'rejected'
        ]);

        return back()->with('success', 'Pengajuan akun ditolak.');
    }

    public function approvalAkun()
    {
        $requests = AccountRequest::with(['requester', 'targetUser'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('dashboard.pimpinan-approval-akun', compact('requests'));
    }


    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error_password', 'Password lama salah.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return back()->with('success_password', 'Password berhasil diperbarui.');
    }


}
