@extends('layouts.rtpu', ['activeMenu' => 'kyc', 'breadcrumb' => 'Verifikasi KYC Eksternal'])

@section('title', 'Antrean Verifikasi KYC Eksternal - Admin RTPU PNJ Prime')

@section('content')
<div>
  <span class="px-2.5 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold uppercase">● Antrean Verifikasi KYC</span>
  <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Daftar Verifikasi Akun Eksternal &amp; Mitra</h1>
  <p class="text-xs text-slate-600 mt-1">Periksa keabsahan identitas KTP, NIB, dan NPWP pendaftar baru sebelum memberikan akses penuh ke transaksi PNJ Prime.</p>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-amber-700">Menunggu Verifikasi</div>
    <div class="text-2xl font-extrabold text-amber-700 mt-1">{{ $stats['menunggu'] }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-emerald-700">Disetujui &amp; Aktif</div>
    <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['disetujui'] }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-rose-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-rose-700">Ditolak</div>
    <div class="text-2xl font-extrabold text-rose-700 mt-1">{{ $stats['ditolak'] }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Akun Eksternal</div>
    <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['semua'] }}</div>
  </div>
</div>

<!-- Filter & Search -->
<div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs flex flex-wrap items-center justify-between gap-3">
  <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
    @foreach ([
      'menunggu'  => 'Menunggu (' . $stats['menunggu'] . ')',
      'disetujui' => 'Disetujui (' . $stats['disetujui'] . ')',
      'ditolak'   => 'Ditolak (' . $stats['ditolak'] . ')',
      'semua'     => 'Semua (' . $stats['semua'] . ')',
    ] as $key => $label)
      <a href="{{ route('rtpu.kyc', array_filter(['status' => $key, 'q' => $search])) }}"
         class="px-3.5 py-2 rounded-xl transition {{ $status === $key ? 'bg-[#04786B] text-white' : 'bg-[#FAF4EE] text-slate-600 hover:text-[#04786B]' }}">
        {{ $label }}
      </a>
    @endforeach
  </div>

  <form action="{{ route('rtpu.kyc') }}" method="GET" class="flex items-center gap-2">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, instansi, NIK/NIB..."
           class="px-3.5 py-2 text-xs rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] focus:outline-none focus:border-[#04786B] w-60">
    <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#04786B] text-white text-xs font-bold hover:bg-[#036257] transition">Cari</button>
  </form>
</div>

<!-- Tabel Daftar Akun KYC -->
<section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
  @if ($akunList->isEmpty())
    <div class="p-10 text-center text-xs text-slate-500">Tidak ada akun eksternal pada filter ini.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-[#FCF9F6]">
            <th class="py-3.5 px-5">Nama / Instansi</th>
            <th class="py-3.5 px-4">Tipe</th>
            <th class="py-3.5 px-4">Email</th>
            <th class="py-3.5 px-4">Identitas (NIK / NIB / NPWP)</th>
            <th class="py-3.5 px-4">Tanggal Daftar</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach ($akunList as $akun)
            @php
              $isPerusahaan = $akun->jenis_akun === 'perusahaan';
              $badge = match ($akun->status_verifikasi) {
                'disetujui' => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500', 'Disetujui'],
                'ditolak'   => ['bg-rose-50 text-rose-700', 'bg-rose-500', 'Ditolak'],
                default     => ['bg-amber-50 text-amber-700', 'bg-amber-500', 'Menunggu'],
              };
            @endphp
            <tr class="hover:bg-[#FCF9F6] transition">
              <td class="py-4 px-5">
                <a href="{{ route('rtpu.verifikasi.detail', $akun->id) }}" class="font-bold text-slate-900 hover:text-[#04786B]">
                  {{ $akun->nama_lengkap ?: $akun->name }}
                </a>
                @if ($akun->nama_perusahaan)
                  <div class="text-[11px] text-slate-500 mt-0.5">{{ $akun->nama_perusahaan }}</div>
                @endif
              </td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $isPerusahaan ? 'bg-purple-50 text-purple-700' : 'bg-[#E6F4F1] text-[#04786B]' }}">
                  {{ $isPerusahaan ? 'Perusahaan' : 'Personal' }}
                </span>
              </td>
              <td class="py-4 px-4 text-slate-600">{{ $akun->email }}</td>
              <td class="py-4 px-4 font-mono text-[11px] text-slate-600">
                @if ($isPerusahaan)
                  <div>NIB: {{ $akun->nib ?: '—' }}</div>
                @else
                  <div>NIK: {{ $akun->nik ?: '—' }}</div>
                @endif
                <div>NPWP: {{ $akun->npwp ?: '—' }}</div>
              </td>
              <td class="py-4 px-4 text-slate-600 whitespace-nowrap">{{ $akun->created_at?->translatedFormat('d M Y') ?? '—' }}</td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $badge[0] }} text-[11px] font-semibold">
                  <span class="w-1.5 h-1.5 rounded-full {{ $badge[1] }}"></span>
                  {{ $badge[2] }}
                </span>
              </td>
              <td class="py-4 px-5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('rtpu.verifikasi.detail', $akun->id) }}"
                     class="px-2.5 py-1.5 rounded-lg bg-[#FAF4EE] hover:bg-[#F2E4D7] border border-[#E7D4C5] text-slate-700 font-semibold">
                    Detail
                  </a>
                  @if ($akun->status_verifikasi === 'menunggu')
                    <form action="{{ route('rtpu.verifikasi.setujui', $akun->id) }}" method="POST"
                          onsubmit="return confirm('Setujui dan aktifkan akun {{ $akun->name }}?')">
                      @csrf
                      <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold">
                        &#10003; Setujui
                      </button>
                    </form>
                    <button type="button"
                            onclick="openTolakModal('{{ route('rtpu.verifikasi.tolak', $akun->id) }}', '{{ addslashes($akun->name) }}')"
                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">
                      &times; Tolak
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @if ($akunList->hasPages())
      <div class="p-4 border-t border-slate-100">{{ $akunList->links() }}</div>
    @endif
  @endif
</section>

<!-- Modal Tolak Akun -->
<div id="tolakKycModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 border border-[#F0E2D6] shadow-2xl space-y-4">
    <div class="flex items-start justify-between">
      <div>
        <h3 class="text-base font-extrabold text-slate-900">Tolak Verifikasi Akun</h3>
        <p id="tolakAkunName" class="text-xs text-slate-500 mt-0.5"></p>
      </div>
      <button type="button" onclick="document.getElementById('tolakKycModal').classList.add('hidden')" class="p-1 text-slate-400 hover:text-slate-700">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>
    <form id="tolakKycForm" method="POST" class="space-y-4">
      @csrf
      <div>
        <label for="catatan_verifikasi" class="block text-xs font-bold text-slate-700 mb-1">Alasan Penolakan <span class="text-rose-500">*</span></label>
        <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="3" required minlength="5"
                  placeholder="Contoh: Foto KTP/NPWP buram atau tidak sesuai dengan nama pendaftar..."
                  class="w-full px-3.5 py-2.5 text-xs border border-[#E7D4C5] rounded-xl focus:outline-none focus:border-[#04786B]"></textarea>
      </div>
      <div class="flex gap-2">
        <button type="button" onclick="document.getElementById('tolakKycModal').classList.add('hidden')" class="flex-1 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</button>
        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">Tolak Akun</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openTolakModal(actionUrl, name) {
    document.getElementById('tolakKycForm').action = actionUrl;
    document.getElementById('tolakAkunName').textContent = 'Akun: ' + name;
    document.getElementById('tolakKycModal').classList.remove('hidden');
  }
</script>
@endpush
