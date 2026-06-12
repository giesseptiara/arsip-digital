<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arsip;
use App\Models\Surat;
use App\Models\SuratBalasan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $arsips = Arsip::all();

        if ($query) {
            $documents = $arsips->map(function ($a) {
                return strtolower($a->judul . ' ' . $a->deskripsi . ' ' . $a->kategori);
            })->toArray();

            $documents[] = strtolower($query);

            $vectors = $this->computeTfidfVectors($documents);

            $queryVector = array_pop($vectors);

            $scores = [];
            foreach ($vectors as $i => $vec) {
                $scores[$i] = $this->cosineSimilarity($vec, $queryVector);
            }

            arsort($scores);
            $filtered = [];
            foreach ($scores as $idx => $score) {
                if ($score > 0.05) {
                    $filtered[] = $arsips[$idx];
                }
            }

            $arsips = collect($filtered);
        }

        return view('dashboard.arsip-index', compact('arsips', 'query'));
    }

    protected function computeTfidfVectors(array $docs): array
    {
        $tokenized = array_map(function ($text) {
            $text = preg_replace('/[^a-z0-9\s]/', '', $text);
            $words = explode(' ', $text);
            return array_filter($words, fn($w) => strlen($w) > 2);
        }, $docs);

        $df = [];
        foreach ($tokenized as $words) {
            foreach (array_unique($words) as $w) {
                $df[$w] = ($df[$w] ?? 0) + 1;
            }
        }

        $N = count($docs);
        $vectors = [];
        foreach ($tokenized as $words) {
            $tf = [];
            foreach ($words as $w) {
                $tf[$w] = ($tf[$w] ?? 0) + 1;
            }
            $vec = [];
            foreach ($tf as $w => $count) {
                $idf = log(($N + 1) / (($df[$w] ?? 0) + 1)) + 1;
                $vec[$w] = $count * $idf;
            }
            $vectors[] = $vec;
        }

        return $vectors;
    }

    protected function cosineSimilarity(array $vecA, array $vecB): float
    {
        $dot = 0; $magA = 0; $magB = 0;
        foreach ($vecA as $w => $valA) {
            $valB = $vecB[$w] ?? 0;
            $dot += $valA * $valB;
            $magA += $valA ** 2;
        }
        foreach ($vecB as $valB) {
            $magB += $valB ** 2;
        }
        return ($magA && $magB) ? ($dot / sqrt($magA * $magB)) : 0;
    }

    public function balas(Request $request, $id)
    {
        $request->validate([
            'isi'  => 'required|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $surat = Surat::findOrFail($id);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('balasan', 'public');
        }

        SuratBalasan::create([
            'surat_id'    => $surat->id,
            'pengirim_id' => Auth::id(),
            'isi'         => $request->isi,
            'file'        => $filePath,
        ]);

        $surat->update([
            'status' => 'closed'
        ]);

        return back()->with('success', 'Balasan berhasil dikirim');
    }

}
