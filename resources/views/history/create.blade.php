@include('layout.header')

<div class="min-h-screen p-4 bg-gray-50/50 md:p-8">
    <div class="max-w-2xl mx-auto">

        <a href="{{ route('buku.show', $buku->id) }}"
            class="inline-flex items-center mb-6 text-sm font-bold text-gray-500 transition-colors hover:text-blue-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            KEMBALI KE DETAIL
        </a>

        <div class="overflow-hidden bg-white border border-gray-100 shadow-xl rounded-2xl">
            <div class="p-6 bg-blue-900">
                <h3 class="text-xl font-bold tracking-widest text-white uppercase">Update Riwayat Siswa</h3>
                <p class="mt-1 text-xs text-blue-200">Mencatat kenaikan kelas atau perubahan status untuk
                    <b>{{ $buku->judul }}</b></p>
            </div>

            <div class="p-8">
                <form action="{{ route('history.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nama Siswa
                            (Penghubung)</label>
                        <input type="text" name="judul" value="{{ $buku->judul }}" readonly
                            class="w-full px-4 py-3 text-sm font-bold text-blue-900 bg-gray-100 border border-gray-100 outline-none cursor-not-allowed rounded-xl">
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Tanggal
                                Proses</label>
                            <input type="date" name="tgl_proses" value="{{ date('Y-m-d') }}" required
                                class="w-full px-4 py-3 text-sm font-semibold text-gray-700 transition-all border border-gray-200 outline-none bg-gray-50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white">
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Dari
                                Kelas</label>
                            <input type="text" name="kelas_asal" value="{{ $buku->kategori->nama_kategori ?? '' }}"
                                readonly
                                class="w-full px-4 py-3 text-sm font-semibold text-gray-500 bg-gray-100 border border-gray-100 outline-none rounded-xl">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">
                            Ke Kelas (Tujuan)
                        </label>
                        <select name="kelas_tujuan" required
                            class="w-full px-4 py-3 text-sm font-semibold text-gray-700 transition-all border border-gray-200 outline-none bg-gray-50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white">
                            <option value="">-- Pilih Kelas Tujuan --</option>

                            {{-- Looping data kelas dari database --}}
                            @foreach($all_kelas as $kelas)
                                <option value="{{ $kelas->nama_kategori }}">{{ $kelas->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Keterangan
                            Tambahan</label>
                        <textarea name="keterangan" rows="3" placeholder="Contoh: Naik kelas dengan nilai memuaskan"
                            class="w-full px-4 py-3 text-sm font-semibold text-gray-700 transition-all border border-gray-200 outline-none bg-gray-50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white"></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full py-4 bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-black text-sm uppercase tracking-[0.2em] rounded-xl shadow-lg shadow-yellow-200 transition-all active:scale-[0.98]">
                            SIMPAN PERUBAHAN STATUS
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@include('layout.footer')
