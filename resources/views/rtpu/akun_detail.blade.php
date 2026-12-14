@extends('layouts.rtpu', ['activeMenu' => 'kyc', 'breadcrumb' => 'Detail Verifikasi KYC'])

@section('title', 'Detail Akun Eksternal — PNJ PRIME')

@section('content')

<div class="max-w-5xl mx-auto">
    {{-- ─── Header & Navigasi ──────────────────────────────────────────────── --}}
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-[#04786B] hover:underline inline-flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Dashboard RTPU
            </a>
            <div class="flex flex-wrap items-center gap-2.5 mt-2">
                <h1 class="text-2xl font-bold text-gray-900">{{ $akun->nama_lengkap ?? $akun->name }}</h1>
                @if($akun->jenis_akun === 'perusahaan')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Perusahaan / Mitra</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-teal-100 text-teal-800">Personal / Individu</span>
                @endif
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Terdaftar pada {{ $akun->created_at?->format('d M Y, H:i') ?? '—' }} &bull; ID: <span class="font-mono">{{ $akun->id }}</span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            @php
                $statusBadge = match($akun->status_verifikasi) {
                    'disetujui' => 'bg-green-100 text-green-700',
                    'ditolak'   => 'bg-red-100 text-red-700',
                    default     => 'bg-yellow-100 text-yellow-800',
                };
            @endphp
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $statusBadge }}">
                Status: {{ $akun->status_verifikasi }}
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $akun->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $akun->is_active ? 'Akun Aktif' : 'Belum Aktif' }}
            </span>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-xs">
            @foreach ($errors->all() as $error)
                <p>&bull; {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- ─── Kolom Kiri: Data Identitas & Dokumen KYC ──────────────────── --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Informasi Akun & Kontak --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="font-bold text-gray-900 text-base mb-4">Informasi Akun &amp; Kontak</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-gray-400">Nama Akun / PIC</dt>
                        <dd class="font-semibold text-gray-900 mt-0.5">{{ $akun->nama_lengkap ?? $akun->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Email</dt>
                        <dd class="font-medium text-gray-800 mt-0.5">{{ $akun->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Nomor Telepon</dt>
                        <dd class="font-medium text-gray-800 mt-0.5">{{ $akun->nomor_telepon ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-400">Login Terakhir</dt>
                        <dd class="font-medium text-gray-800 mt-0.5">{{ $akun->last_login_at?->format('d M Y, H:i') ?? 'Belum pernah login' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-gray-400">Alamat Domisili / Kantor</dt>
                        <dd class="font-medium text-gray-800 mt-0.5">{{ $akun->alamat ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Identitas & Legalitas --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="font-bold text-gray-900 text-base mb-4">
                    {{ $akun->jenis_akun === 'perusahaan' ? 'Legalitas Perusahaan' : 'Identitas Personal' }}
                </h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    @if($akun->jenis_akun === 'perusahaan')
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-gray-400">Nama Resmi Perusahaan / Institusi</dt>
                            <dd class="font-bold text-gray-900 mt-0.5">{{ $akun->nama_perusahaan ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">Nomor Induk Berusaha (NIB)</dt>
                            <dd class="font-mono font-semibold text-gray-800 mt-0.5">{{ $akun->nib ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">NPWP Perusahaan</dt>
                            <dd class="font-mono font-semibold text-gray-800 mt-0.5">{{ $akun->npwp ?? '—' }}</dd>
                        </div>
                    @else
                        <div>
                            <dt class="text-xs text-gray-400">Nomor Induk Kependudukan (NIK)</dt>
                            <dd class="font-mono font-semibold text-gray-800 mt-0.5">{{ $akun->nik ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400">NPWP Pribadi</dt>
                            <dd class="font-mono font-semibold text-gray-800 mt-0.5">{{ $akun->npwp ?? '—' }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Dokumen KYC Terlampir --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="font-bold text-gray-900 text-base mb-4">Dokumen KYC Terlampir</h2>
                @php
                    $ktpPath  = $akun->foto_ktp ?? $akun->url_foto_ktp;
                    $npwpPath = $akun->dok_npwp ?? $akun->foto_npwp ?? $akun->url_foto_npwp;
                    $nibPath  = $akun->dok_nib_akta;
                    $dokList  = array_filter([
                        ['label' => 'Foto KTP / Paspor', 'path' => $ktpPath],
                        ['label' => $akun->jenis_akun === 'perusahaan' ? 'NPWP Perusahaan' : 'NPWP Pribadi', 'path' => $npwpPath],
                        ['label' => 'NIB / Akta Perusahaan', 'path' => $nibPath],
                    ], fn ($d) => ! empty($d['path']));
                @endphp

                @if(empty($dokList))
                    <p class="text-xs text-gray-400 italic py-4">Tidak ada dokumen KYC yang diunggah (data dummy/manual).</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($dokList as $dok)
                            @php
                                $ext = strtolower(pathinfo($dok['path'], PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
                                $url = asset('storage/' . $dok['path']);
                            @endphp
                            <div class="border border-gray-200 rounded-xl p-3 bg-gray-50 flex flex-col justify-between">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-semibold text-gray-800">{{ $dok['label'] }}</span>
                                    <a href="{{ $url }}" target="_blank" class="text-[11px] font-semibold text-[#04786B] hover:underline">
                                        Buka &rarr;
                                    </a>
                                </div>
                                @if($isImage)
                                    <a href="{{ $url }}" target="_blank">
                                        <img src="{{ $url }}" alt="{{ $dok['label'] }}" class="w-full h-36 object-cover rounded-lg border border-gray-200">
                                    </a>
                                @else
                                    <div class="h-24 rounded-lg border border-dashed border-gray-300 bg-white flex flex-col items-center justify-center text-xs text-gray-500">
                                        <span class="text-lg">📄</span>
                                        <span class="uppercase font-mono text-[10px] mt-1">{{ $ext ?: 'FILE' }}</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- ─── Kolom Kanan: Panel Verifikasi RTPU ─────────────────────────── --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm sticky top-20 space-y-5">
                <div>
                    <h2 class="font-bold text-gray-900 text-base">Keputusan Verifikasi RTPU</h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Periksa kesesuaian identitas dan dokumen sebelum mengaktifkan akun mitra.
                    </p>
                </div>

                @if($akun->diverifikasi_oleh)
                    <div class="p-3 bg-gray-50 rounded-xl border border-gray-200 text-xs space-y-1">
                        <div><span class="text-gray-400">Diverifikasi oleh:</span> <span class="font-semibold text-gray-800">{{ $akun->verifikator?->name ?? 'RTPU' }}</span></div>
                        <div><span class="text-gray-400">Waktu:</span> <span class="text-gray-700">{{ $akun->diverifikasi_pada?->format('d M Y, H:i') }}</span></div>
                        @if($akun->catatan_verifikasi)
                            <div class="pt-1 text-red-700"><strong>Catatan:</strong> {{ $akun->catatan_verifikasi }}</div>
                        @endif
                    </div>
                @endif

                {{-- Tombol Setujui --}}
                @if($akun->status_verifikasi !== 'disetujui')
                    <form action="{{ route('rtpu.verifikasi.setujui', $akun->id) }}" method="POST" onsubmit="return confirm('Setujui dan aktifkan akun ini?')">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-sm transition">
                            ✓ Setujui &amp; Aktifkan Akun
                        </button>
                    </form>
                @endif

                {{-- Form Tolak --}}
                @if($akun->status_verifikasi !== 'ditolak')
                    <form action="{{ route('rtpu.verifikasi.tolak', $akun->id) }}" method="POST" class="pt-4 border-t border-gray-100 space-y-3">
                        @csrf
                        <label for="catatan_verifikasi" class="block text-xs font-semibold text-gray-700">
                            Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="catatan_verifikasi"
                            name="catatan_verifikasi"
                            rows="3"
                            required
                            placeholder="Misal: NIK tidak sesuai KTP / NPWP tidak valid..."
                            class="w-full px-3 py-2 text-xs border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500"
                        ></textarea>
                        <button type="submit" class="w-full py-2.5 px-4 bg-red-600 hover:bg-red-700 text-white font-semibold text-xs rounded-xl shadow-sm transition">
                            ✕ Tolak Akun Ini
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
