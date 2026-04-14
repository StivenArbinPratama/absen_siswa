@include('layout.header')

<div class="p-8">
    <div class="p-8 bg-white shadow rounded-xl">
        <h3 class="mb-6 text-xl font-bold tracking-wider text-blue-900 uppercase">Daftar Kehadiran Siswa</h3>

        <div class="flex flex-col justify-between gap-4 mb-6 md:flex-row md:items-center">
            <a href="{{ route('absensi.create') }}"
                class="inline-block px-5 py-2 text-sm font-bold text-blue-900 uppercase transition bg-yellow-400 rounded-lg shadow hover:bg-yellow-300">
                + Tambah Absensi
            </a>

            <form action="" method="GET" class="flex gap-2">
                <input type="date" name="tanggal_filter" value="{{ request('tanggal_filter') }}"
                    class="px-3 py-2 text-sm border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-blue-400">
                <button type="submit"
                    class="px-4 py-2 text-sm font-bold text-white bg-blue-900 rounded-lg">Filter</button>
            </form>
        </div>

        <div class="mt-6 overflow-x-auto border rounded-xl">
            <table class="w-full text-left">
                <thead class="text-white bg-blue-900">
                    <tr class="text-xs tracking-widest uppercase">
                        <th class="p-4 text-center">NO</th>
                        <th class="p-4">TGL ABSEN</th>
                        <th class="p-4">NAMA SISWA</th>
                        <th class="p-4">KELAS & JURUSAN</th>
                        <th class="p-4 text-center">STATUS</th>
                        <th class="p-4 text-center">AKSI</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @forelse ($data_absensi as $key => $r)
                        <tr class="transition-colors border-b hover:bg-blue-50/50">
                            <td class="p-4 font-bold text-center text-gray-400">{{ $key + 1 }}</td>

                            <td class="p-4 text-sm font-semibold">
                                {{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}
                            </td>

                            <td class="p-4 font-bold text-blue-900">
                                {{ $r->nama_siswa }}
                            </td>

                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold">{{ $r->nama_kelas }}</span>
                                    <span class="text-[10px] text-gray-400 uppercase">{{ $r->nama_jurusan }}</span>
                                </div>
                            </td>

                            <td class="p-4 text-center">
                                @php
                                    $color = match ($r->kehadiran) {
                                        'Hadir' => 'bg-green-100 text-green-700 border-green-200',
                                        'Izin' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        'Sakit' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'Alfa' => 'bg-red-100 text-red-700 border-red-200',
                                        default => 'bg-gray-100 text-gray-600'
                                    };
                                @endphp
                                <span class="px-3 py-1 text-[10px] font-black uppercase rounded-md border {{ $color }}">
                                    {{ $r->kehadiran }}
                                </span>
                            </td>

                            <td class="p-4">
                                <form action="{{ route('absensi.destroy', $r->id) }}" method="post"
                                    class="flex justify-center gap-2">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('absensi.edit', $r->id) }}"
                                        class="px-3 py-1 text-[11px] font-bold text-blue-900 bg-yellow-400 rounded-md hover:bg-yellow-300 transition shadow-sm">
                                        EDIT
                                    </a>

                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="px-3 py-1 text-[11px] font-bold text-white bg-red-500 rounded-md hover:bg-red-400 transition shadow-sm">
                                        HAPUS
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-10 italic text-center text-gray-400">
                                Belum ada data kehadiran yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('layout.footer')
