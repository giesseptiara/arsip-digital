<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use Illuminate\Http\Request;
use App\Services\TfidfService;
use App\Models\SuratPengajuan;
use Illuminate\Support\Facades\Auth;


class SuratController extends Controller
{
    public function index(Request $request, TfidfService $tfidf)
    {
        $user = auth()->user();
        $query = $request->q;

        $surats = Surat::query()

            ->when($user->role === 'admin', function ($q) use ($user) {
                $q->where('penerima_id', $user->id);
            })

            ->when($user->role === 'user', function ($q) use ($user) {
                $q->where('pengirim_id', $user->id);
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($query) {
            $ranked = $tfidf->rank($surats->getCollection(), $query);
            $surats->setCollection(collect($ranked));
        }

        return view('dashboard.arsip-index', compact('surats', 'query'));
    }

    public function show($id)
    {
        $surat = Surat::with('balasan')->findOrFail($id);
        $user = auth()->user();

        if ($user->role === 'admin' && $surat->status === 'received') {
            $surat->update(['status' => 'read']);
        }

        if ($user->role === 'superadmin') {
            return view('dashboard.superadmin.show', compact('surat'));
        }

        if ($user->role === 'admin') {
            return view('dashboard.admin.show', compact('surat'));
        }

        return view('dashboard.user.show', compact('surat'));
    }

    public function store(Request $request)
{
    $request->validate([
        'judul'    => 'required|string',
        'kategori' => 'required|string',
        'isi'      => 'required|string',
        'tipe'     => 'required|in:masuk,keluar,arsip',
        'file'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
    ]);

    $filePath = null;

    if ($request->hasFile('file')) {
    $filePath = $request->file('file')->store('arsip', 'public');
    } else {
        $filePath = null;
    }

    Surat::create([
        'judul' => $request->judul,
        'kategori' => $request->kategori,
        'isi' => $request->isi,
        'tipe' => $request->tipe,
        'tanggal_surat' => $request->tanggal_surat,
        'status' => 'closed',
        'pengirim_id' => auth()->id(),
        'file' => $filePath,
    ]);

    return redirect()->route('arsip.index')
        ->with('success', 'Arsip berhasil ditambahkan');
}

    public function accept($id)
    {
        $surat = Surat::findOrFail($id);

        // hanya boleh accept kalau masih pending
        if ($surat->status !== 'terkirim') {
            return back()->with('success', 'Surat sudah diproses');
        }

        $surat->update([
            'status' => 'accepted',
            'accepted_at' => now(), // optional
        ]);

        return back()->with('success', 'Surat berhasil diterima');
    }

    public function requestEdit($id)
    {
        Surat::where('id', $id)->update(['status' => 'edit_requested']);
        return back();
    }

    public function requestDelete($id)
    {
        Surat::where('id', $id)->update(['status' => 'delete_requested']);
        return back();
    }

    public function ajukanHapus(Request $request, $id)
{
    $request->validate([
        'alasan' => 'required'
    ]);

    $surat = Surat::findOrFail($id);

    $surat->pengajuan()->create([
        'tipe'   => 'hapus',  // 🔥 WAJIB HAPUS
        'alasan' => $request->alasan,
        'status' => 'pending'
    ]);

    return back()->with('success', 'Pengajuan berhasil dikirim');
}

    public function create()
{
    return view('dashboard.arsip-create');
}

}
