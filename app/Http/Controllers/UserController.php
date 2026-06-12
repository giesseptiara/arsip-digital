<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Surat;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // USER melihat surat yang DIA KIRIM
        $surats = Surat::where('pengirim_id', $user->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $admins = User::where('role', 'admin')->get();

        $jumlahSurat = Surat::where('pengirim_id', $user->id)->count();

        $jumlahDikirim = Surat::where('pengirim_id', $user->id)
            ->where('status', 'terkirim')
            ->count();

        $jumlahDiterima = Surat::where('pengirim_id', $user->id)
            ->where('status', 'accepted')
            ->count();

        $jumlahDibalas = Surat::where('pengirim_id', $user->id)
            ->where('status', 'closed')
            ->count();

        return view('dashboard.user', compact(
            'user',
            'surats',
            'admins',
            'jumlahSurat',
            'jumlahDikirim',
            'jumlahDibalas',
            'jumlahDiterima'
        ));
    }

    public function createSurat()
    {
        $admins = User::where('role', 'admin')->get();
        return view('user.surat_create', compact('admins'));
    }

    public function storeSurat(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'jenis' => 'required|string',
            'tanggal_surat' => 'required|date',
            'isi' => 'required|string',
            'admin_id' => 'required|exists:users,id',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $filePath = $request->file('file')->store('surat_user', 'public');

        Surat::create([
            'judul' => $request->judul,
            'jenis' => $request->jenis,
            'tanggal_surat' => $request->tanggal_surat,
            'kategori' => $request->jenis,
            'pengirim_id' => Auth::id(),       
            'penerima_id' => $request->admin_id, 
            'isi' => $request->isi,
            'status' => 'terkirim',
            'file' => $filePath,
        ]);

        return redirect()
            ->route('dashboard.user')
            ->with('success', 'Surat berhasil dikirim.');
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
