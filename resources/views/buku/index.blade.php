@include('layout.header')

<div class="p-4 space-y-6 md:p-8">




    <div class="p-4 bg-white shadow md:p-6 rounded-xl">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-blue-900 md:text-xl">DATA ABSENSI SISWA</h3>
                <p class="text-xs font-bold text-blue-600 bg-blue-100 px-2 py-0.5 rounded-full inline-block mt-1">
                    Total: {{ $allbuku->count() }} Siswa
                </p>
            </div>
            <a href="{{ route('buku.create') }}"
                class="px-4 py-2 text-sm font-semibold text-blue-900 transition bg-yellow-400 rounded-lg shadow hover:bg-yellow-300">
                + Tambah
            </a>
        </div>

        <div class="overflow-x-auto border rounded-lg">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="text-white bg-blue-900">
                    <tr>
                        <th class="p-2 text-center md:p-3">NO</th>
                        <th class="p-2 md:p-3 whitespace-nowrap">NAMA SISWA</th>
                        <th class="p-2 md:p-3">GENDER</th>
                        <th class="p-2 md:p-3">NIS</th>
                        <th class="p-2 md:p-3">JURUSAN</th>
                        <th class="p-2 md:p-3">KELAS</th>
                        <th class="p-2 text-center md:p-3">AKSI</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @forelse ($allbuku as $key => $r)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-2 text-center md:p-3">{{ $key + 1 }}</td>
                            <td class="p-2 font-medium md:p-3">{{ $r->judul }}</td>
                            <td class="p-2 md:p-3">{{ $r->pengarang }}</td>
                            <td class="p-2 md:p-3">{{ $r->tahun_terbit }}</td>
                            <td class="p-2 md:p-3">{{ $r->penerbit->nama_penerbit ?? '-' }}</td>
                            <td class="p-2 md:p-3">
                                @if($r->kategori)
                                    <span class="px-3 py-1 text-[10px] font-black text-blue-900 bg-yellow-400 rounded-full uppercase italic shadow-sm">
                                        {{ $r->kategori->nama_kategori }}
                                    </span>
                                @else
                                    <span class="text-xs italic text-gray-400">Belum diatur</span>
                                @endif
                            </td>


                            <td class="p-2 md:p-3">
                                <div class="flex justify-center gap-1">
                                    <a href="{{ route('buku.show', $r->id) }}"
                                        class="px-2 py-1 text-xs text-white bg-blue-500 rounded hover:bg-blue-400">
                                        History
                                    </a>
                                    <a href="{{ route('buku.edit', $r->id) }}"
                                        class="px-2 py-1 text-xs text-blue-900 bg-yellow-400 rounded hover:bg-yellow-300">
                                        Edit
                                    </a>
                                    <form action="{{ route('buku.destroy', $r->id) }}" method="post"
                                        onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-2 py-1 text-xs text-white bg-red-500 rounded hover:bg-red-400">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 italic text-center text-gray-400">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

</div>

@include('layout.footer')
