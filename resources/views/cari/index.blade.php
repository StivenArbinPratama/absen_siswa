@include('layout.header')

<div class="min-h-screen p-4 space-y-6 md:p-8 bg-gray-50/50">
    <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-2 h-8 bg-yellow-400 rounded-full"></div>
                <div>
                    <h4 class="text-lg font-bold tracking-tight text-blue-900 uppercase">Pusat Data Siswa</h4>
                    <p class="text-xs font-medium text-gray-400">Cari dan kelola informasi data induk siswa</p>
                </div>
            </div>
        </div>

        <form action="{{ route('cari.index') }}" method="GET">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="space-y-2">
                    <label class="ml-1 text-[10px] font-black text-blue-900/40 uppercase tracking-widest">Nama
                        Lengkap</label>
                    <div class="relative">
                        <input type="text" name="nama" value="{{ request('nama') }}"
                            placeholder="Contoh: Andi Wijaya..."
                            class="w-full pl-4 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all placeholder:text-gray-300">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="ml-1 text-[10px] font-black text-blue-900/40 uppercase tracking-widest">Filter
                        Kelas</label>
                    <select name="kelas" onchange="this.form.submit()"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all appearance-none cursor-pointer bg-no-repeat bg-[right_1rem_center]">
                        <option value="">Semua Tingkatan</option>
                        @foreach($list_kelas as $k)
                            <option value="{{ $k->id }}" {{ request('kelas') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end space-x-2">
                    <button type="submit"
                        class="flex-1 px-6 py-2.5 text-sm font-bold text-white transition-all bg-blue-900 rounded-xl shadow-lg shadow-blue-900/20 hover:bg-blue-800 hover:-translate-y-0.5 active:translate-y-0">
                        Mulai Cari
                    </button>
                    <a href="{{ route('cari.index') }}"
                        class="px-6 py-2.5 text-sm font-bold text-gray-500 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="overflow-hidden bg-white border border-gray-100 shadow-xl rounded-2xl">
        <div class="flex items-center justify-between p-6 border-b border-gray-50">
            <div>
                <h3 class="text-base font-bold tracking-tight text-blue-900 uppercase">Hasil Penelusuran</h3>
                <div class="flex items-center mt-1 space-x-2">
                    <span class="flex w-2 h-2 bg-green-500 rounded-full"></span>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        Terdapat <span class="text-blue-600">{{ $allbuku->count() }}</span> data siswa ditemukan
                    </p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th
                            class="p-4 text-[10px] font-black text-blue-900/50 uppercase tracking-widest text-center w-16">
                            No</th>
                        <th class="p-4 text-[10px] font-black text-blue-900/50 uppercase tracking-widest">Informasi
                            Siswa</th>
                        <th class="p-4 text-[10px] font-black text-blue-900/50 uppercase tracking-widest text-center">
                            Gender</th>
                        <th class="p-4 text-[10px] font-black text-blue-900/50 uppercase tracking-widest text-center">
                            NIS</th>
                        <th class="p-4 text-[10px] font-black text-blue-900/50 uppercase tracking-widest text-center">
                            Jurusan</th>
                        <th class="p-4 text-[10px] font-black text-blue-900/50 uppercase tracking-widest text-center">
                            Status Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($allbuku as $key => $r)
                        <tr class="transition-all group hover:bg-blue-50/30">
                            <td class="p-4 text-center">
                                <span
                                    class="text-xs font-bold text-gray-300 transition-colors group-hover:text-blue-400">{{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span
                                        class="font-bold text-blue-900 transition-colors group-hover:text-blue-700">{{ $r->judul }}</span>
                                    <span class="text-[10px] text-gray-400 uppercase tracking-tighter">Siswa Aktif</span>
                                </div>
                            </td>
                            <td class="p-4 text-center">
                                <span
                                    class="px-3 py-1 text-[10px] font-bold bg-gray-100 text-gray-600 rounded-full uppercase">{{ $r->pengarang }}</span>
                            </td>
                            <td class="p-4 font-mono text-xs text-center text-gray-500">{{ $r->tahun_terbit }}</td>
                            <td class="p-4 text-center">
                                <span class="text-xs font-semibold text-gray-600">{{ $r->nama_jurusan ?? '-' }}</span>
                            </td>
                            <td class="p-4 text-center">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-black bg-blue-50 text-blue-700 border border-blue-100 uppercase shadow-sm">
                                    {{ $r->nama_kelas ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-20">
                                <div class="flex flex-col items-center justify-center text-center">
                                    <div class="flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-gray-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-200" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <h4 class="text-xs font-bold tracking-widest text-gray-400 uppercase">Data Tidak
                                        Ditemukan</h4>
                                    <p class="text-gray-300 text-[11px] mt-1">Coba gunakan kata kunci pencarian yang berbeda
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t bg-gray-50/50 border-gray-50">
            <p class="text-[10px] text-center text-gray-400 uppercase font-bold tracking-tighter">Sistem Informasi Data
                Induk Siswa © 2026</p>
        </div>
    </div>
</div>

@include('layout.footer')
