<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;
use App\Services\TfidfService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Smalot\PdfParser\Parser;


class AdminController extends Controller
{
    public function dashboard(Request $request, TfidfService $tfidf)
{
    $admin   = auth()->user();
    $query   = $request->q;
    $tanggal = $request->tanggal;

    // 🔥 1. Base Query (BELUM paginate)
    $baseQuery = Surat::with(['pengirim', 'balasan', 'pengajuan'])
        ->where(function ($q) use ($admin) {
            $q->where('penerima_id', $admin->id)
              ->orWhere('pengirim_id', $admin->id);
        })
        ->when($tanggal, function ($q) use ($tanggal) {
            $q->where(function ($qq) use ($tanggal) {
                $qq->whereDate('tanggal_surat', $tanggal)
                   ->orWhereDate('created_at', $tanggal);
            });
        });

    // 🔥 2. Statistik (AMBIL SEMUA DATA)
    $allSurats = (clone $baseQuery)->get();

    $totalSurat = $allSurats->count();

    $suratMasuk = $allSurats->where('tipe', 'masuk')->count();

    $suratDibalas = $allSurats->filter(
        fn ($s) => $s->balasan && $s->balasan->count() > 0
    )->count();

    $chartStatus = $allSurats
        ->groupBy('status')
        ->map(fn ($items) => (int) $items->count());

    // 🔥 3. Data Tabel (HANYA 10)
    // 🔥 3. Data Tabel + TF-IDF
if ($query) {

    // Ambil semua dulu
    $allData = (clone $baseQuery)->get();

    // Ranking
    $ranked = $tfidf->rank($allData, $query);

    // Ambil hanya yang score > 0
    $ranked = $ranked->filter(fn ($s) => $s->score > 0)->values();

    // Manual paginate 10
    $currentPage = request()->get('page', 1);
    $perPage = 10;

    $surats = new \Illuminate\Pagination\LengthAwarePaginator(
        $ranked->forPage($currentPage, $perPage),
        $ranked->count(),
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );

} else {

    $surats = $baseQuery
        ->orderByDesc('created_at')
        ->paginate(10)
        ->withQueryString();
}


    return view('dashboard.admin', compact(
        'surats',
        'totalSurat',
        'suratMasuk',
        'suratDibalas',
        'chartStatus'
    ));
}

    public function create()
    {
        return view('dashboard.arsip_create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'kategori' => 'required|string',
            'tipe'     => 'required|in:arsip,masuk,keluar',
            'isi'      => 'required|string',
            'file'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $filePath = null;
        $fileText = null;

        if ($request->hasFile('file')) {

            $file = $request->file('file');
            $filePath = $file->store('arsip', 'public');

            if ($file->getClientOriginalExtension() === 'pdf') {

                try {
                    $parser = new Parser();
                    $pdf = $parser->parseFile($file->getPathname());

                    $fileText = $pdf->getText();

                } catch (\Exception $e) {
                    dd($e->getMessage());
                }
            }
        }

        Surat::create([
            'judul'       => $request->judul,
            'kategori'    => $request->kategori,
            'tipe'        => $request->tipe,
            'isi'         => $request->isi,
            'file'        => $filePath,
            'file_text'   => $fileText, 
            'status'      => 'accepted',
            'pengirim_id' => auth()->id(),
        ]);

        return redirect()
            ->route('dashboard.admin')
            ->with('success', 'Arsip berhasil ditambahkan.');
    }

    public function show(Surat $surat)
    {
        $adminId = auth()->id(); 
        if (
            $surat->penerima_id !== $adminId &&
            $surat->tipe !== 'arsip'
        ) {
            abort(403, 'Anda tidak berhak melihat surat ini');
        }

        $surat->load([
            'pengirim',
            'balasan.pengirim',
            'pengajuan',
        ]);

        return view('dashboard.admin.show', compact('surat'));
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
