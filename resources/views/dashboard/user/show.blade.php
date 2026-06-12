<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Surat</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center">
    <h1 class="text-lg font-semibold tracking-wide">
        Detail Surat
    </h1>

    <a href="{{ route('dashboard.user') }}"
       class="text-sm text-slate-600 hover:underline">
        ← Kembali
    </a>
</nav>

<div class="max-w-4xl mx-auto p-6">

    <div class="bg-white rounded-lg shadow p-6 space-y-4">

        <h2 class="text-xl font-semibold">
            {{ $surat->judul }}
        </h2>

        <div class="flex flex-wrap gap-4 text-sm text-slate-500">
            <span>Kategori: <b>{{ $surat->kategori }}</b></span>

            <span>
                Status:
                <span class="px-2 py-1 rounded text-xs
                    @if($surat->status === 'terkirim') bg-sky-100 text-sky-700
                    @elseif($surat->status === 'received') bg-emerald-100 text-emerald-700
                    @elseif($surat->status === 'replied') bg-amber-100 text-amber-700
                    @else bg-slate-200 text-slate-700
                    @endif">
                    {{ strtoupper($surat->status) }}
                </span>
            </span>
        </div>

        <hr>

        <div class="text-sm whitespace-pre-line leading-relaxed">
            {{ $surat->isi }}
        </div>

        @if ($surat->file)
            @php
                $ext = strtolower(pathinfo($surat->file, PATHINFO_EXTENSION));
                $fileUrl = asset('storage/' . $surat->file);
            @endphp

            <div class="mt-4">
                <h4 class="text-sm font-semibold mb-2">Lampiran</h4>

                @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                    <img src="{{ $fileUrl }}"
                         class="max-w-full border rounded shadow">

                @elseif ($ext === 'pdf')
                    <iframe src="{{ $fileUrl }}"
                            class="w-full h-[500px] border rounded">
                    </iframe>
                @endif

                <a href="{{ $fileUrl }}"
                   target="_blank"
                   class="inline-block mt-3 text-sm text-sky-600 hover:underline">
                    ⬇ Unduh File
                </a>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow p-6 mt-6">

    <h3 class="text-sm font-semibold mb-4 tracking-wide">
        Balasan
    </h3>

    @if($surat->balasan->count())
        <div class="space-y-4">
            @foreach($surat->balasan as $balasan)
                <div class="border rounded p-4 text-sm bg-slate-50">

                    {{-- ISI --}}
                    <p class="text-slate-700 whitespace-pre-line mb-3">
                        {{ $balasan->isi }}
                    </p>

                    {{-- PREVIEW FILE --}}
                    @if($balasan->file)
                        @php
                            $ext = pathinfo($balasan->file, PATHINFO_EXTENSION);
                        @endphp

                        {{-- PDF --}}
                        @if(in_array(strtolower($ext), ['pdf']))
                            <div class="border rounded overflow-hidden mb-2">
                                <iframe
                                    src="{{ asset('storage/' . $balasan->file) }}"
                                    class="w-full h-64"
                                    loading="lazy">
                                </iframe>
                            </div>

                        {{-- GAMBAR --}}
                        @elseif(in_array(strtolower($ext), ['jpg','jpeg','png']))
                            <img
                                src="{{ asset('storage/' . $balasan->file) }}"
                                alt="Lampiran Balasan"
                                class="max-h-64 rounded border mb-2">
                        @endif

                        {{-- LINK --}}
                        <a href="{{ asset('storage/' . $balasan->file) }}"
                           target="_blank"
                           class="inline-block text-emerald-600 hover:underline text-xs">
                            📎 Buka / Download Lampiran
                        </a>
                    @endif

                    {{-- WAKTU --}}
                    <p class="text-xs text-slate-400 mt-2">
                        Dibalas pada
                        {{ $balasan->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                    </p>

                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-slate-500 italic">
            Belum ada balasan dari admin.
        </p>
    @endif

</div>


</div>

</body>
</html>
