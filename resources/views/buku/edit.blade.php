@include('layout.header')

<div class="p-8">
    <div class="max-w-2xl p-8 bg-white shadow rounded-xl">
        <h3 class="mb-6 text-xl font-bold text-blue-900">EDIT DATA SISWA</h3>

        <form action="{{ route('buku.update', $buku->id) }}" method="post" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">NAMA SISWA :</label>
                <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}"
                    class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
    <label class="block mb-2 text-sm font-semibold text-gray-700">GENDER:</label>
    <select name="pengarang"
        class="w-full p-3 bg-white border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">

        <option value="Laki-laki" {{ old('pengarang', $buku->pengarang) == 'Laki-laki' ? 'selected' : '' }}>
            Laki-laki
        </option>

        <option value="Perempuan" {{ old('pengarang', $buku->pengarang) == 'Perempuan' ? 'selected' : '' }}>
            Perempuan
        </option>

    </select>
</div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">NIS :</label>
                <input type="text" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                    class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">JURUSAN :</label>
                <select name="penerbit_id" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    @foreach ($penerbit as $p)
                        <option value="{{ $p->id }}" {{ $buku->penerbit_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_penerbit }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">STATUS :</label>
                <select name="kategori_id" class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" {{ $buku->kategori_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="flex pt-4 space-x-3">
                <button type="submit"
                    class="px-8 py-3 text-sm font-semibold tracking-widest text-blue-900 uppercase transition bg-yellow-400 rounded-lg shadow hover:bg-yellow-300">
                    Simpan Perubahan
                </button>
                <a href="{{ route('buku.index') }}" class="px-8 py-3 text-sm font-semibold tracking-widest text-center text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@include('layout.footer')
