@include('layout.header')

<div class="min-h-screen p-4 bg-gray-50/50 md:p-8">
    <div class="max-w-3xl mx-auto space-y-6">

        <div class="overflow-hidden bg-white border border-gray-100 shadow-xl rounded-2xl">
            <div class="p-6 bg-blue-900">
                <h3 class="text-xl font-bold tracking-widest text-white uppercase">Data Detail Siswa</h3>
                <p class="mt-1 text-xs text-blue-200">Informasi utama profil siswa saat ini.</p>
            </div>

            <div class="p-8">
                <table class="w-full text-sm">
                    <tbody class="text-gray-700">
                        <tr class="border-b border-gray-50">
                            <td class="w-40 py-4 font-black text-gray-400 uppercase tracking-wider text-[10px]">Nama
                                Siswa</td>
                            <td class="w-5 py-4 text-gray-300">:</td>
                            <td class="py-4 font-bold text-blue-900">{{ $buku->judul }}</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="py-4 font-black text-gray-400 uppercase tracking-wider text-[10px]">Gender</td>
                            <td class="py-4 text-gray-300">:</td>
                            <td class="py-4 font-semibold">{{ $buku->pengarang }}</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="py-4 font-black text-gray-400 uppercase tracking-wider text-[10px]">NIS</td>
                            <td class="py-4 text-gray-300">:</td>
                            <td class="py-4 font-mono font-bold text-blue-600">{{ $buku->tahun_terbit }}</td>
                        </tr>
                        <tr class="border-b border-gray-50">
                            <td class="py-4 font-black text-gray-400 uppercase tracking-wider text-[10px]">Jurusan</td>
                            <td class="py-4 text-gray-300">:</td>
                            <td class="py-4 font-semibold">{{ $buku->penerbit->nama_penerbit ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="py-4 font-black text-gray-400 uppercase tracking-wider text-[10px]">Status /
                                Kelas</td>
                            <td class="py-4 text-gray-300">:</td>
                            <td class="py-4">
                                <span
                                    class="px-3 py-1 text-[10px] font-black text-blue-900 bg-yellow-400 rounded-full uppercase">
                                    {{ $buku->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden bg-white border border-gray-100 shadow-lg rounded-2xl">
            <div class="flex items-center justify-between px-8 py-5 border-b border-gray-50 bg-gray-50/50">
                <div class="flex flex-col">
                    <h4 class="text-sm font-black tracking-tighter text-blue-900 uppercase">Riwayat Perubahan (Terbaru)</h4>
                    {{-- Keterangan limit --}}
                    <span class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Menampilkan 3 Data
                        Terakhir</span>
                </div>

                <a href="{{ route('history.create', ['buku_id' => $buku->id]) }}"
                    class="flex items-center px-4 py-2 text-[10px] font-black tracking-widest text-blue-900 uppercase transition-all bg-yellow-400 rounded-xl hover:bg-yellow-300 shadow-sm active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                    </svg>
                    Update Status
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-blue-900 bg-blue-50/50">
                        <tr>
                            <th class="p-4 font-black uppercase text-[9px] tracking-widest text-center">Tgl Proses</th>
                            <th class="p-4 font-black uppercase text-[9px] tracking-widest">Dari Kelas</th>
                            <th class="p-4 font-black uppercase text-[9px] tracking-widest">Ke Kelas</th>
                            <th class="p-4 font-black uppercase text-[9px] tracking-widest">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        {{-- Logika: Ambil histories, urutkan dari yang terbaru (latest), lalu ambil hanya 3 (take 3) --}}
                        @forelse($buku->histories->sortByDesc('tgl_proses')->take(3) as $h)
                            <tr class="transition-colors hover:bg-gray-50/80">
                                <td class="p-4 text-[11px] font-bold text-gray-500 text-center">
                                    {{ \Carbon\Carbon::parse($h->tgl_proses)->format('d M Y') }}
                                </td>
                                <td class="p-4">
                                    <span
                                        class="text-[10px] font-bold text-red-400 uppercase italic">{{ $h->kelas_asal ?? '-' }}</span>
                                </td>
                                <td class="p-4">
                                    <span
                                        class="px-2 py-1 text-[10px] font-black text-blue-900 bg-yellow-400 rounded-lg uppercase italic">
                                        {{ $h->kelas_tujuan }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <p class="text-[11px] text-gray-400 leading-relaxed italic">
                                        {{ $h->keterangan ?: 'Tidak ada keterangan' }}
                                    </p>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="p-10 text-xs italic font-medium tracking-widest text-center text-gray-400 uppercase">
                                    Belum ada riwayat perubahan data
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

@include('layout.footer')
