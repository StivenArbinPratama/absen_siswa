@include('layout.header')

<div class="p-8">

<div class="max-w-2xl p-8 bg-white shadow rounded-xl">

<h3 class="mb-6 text-xl font-bold text-blue-900">DATA SISWA</h3>

<form action="{{ route('buku.store') }}" method="post" class="space-y-5">
@csrf

<div>
<label class="block mb-2 text-sm font-semibold text-gray-700">
NAMA SISWA :
</label>

<input type="text" name="judul" placeholder="masukkan Nama Siswa"
class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
</div>


<div>
    <label class="block mb-2 text-sm font-semibold text-gray-700">
        JENIS KELAMIN :
    </label>

    <select name="pengarang"
        class="w-full p-3 bg-white border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
        <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>
</div>


<div>
<label class="block mb-2 text-sm font-semibold text-gray-700">
NIS :
</label>

<input type="text" name="tahun_terbit" placeholder="masukkan NIS"
class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
</div>

{{-- <div>
<label class="block mb-2 text-sm font-semibold text-gray-700">
TGL ABSEN :
</label>

<select name="tgl_id"
class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">

@foreach ($peminjam as $t)
<option value="{{ $t->id }}">{{ $t->tgl_pinjam }}</option>
@endforeach

</select>
</div> --}}


<div>
<label class="block mb-2 text-sm font-semibold text-gray-700">
JURUSAN :
</label>

<select name="penerbit_id"
class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
<option value="" disabled selected>-- Pilih Jurusan --</option>
@foreach ($penerbit as $p)
<option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
@endforeach

</select>
</div>


<div>
<label class="block mb-2 text-sm font-semibold text-gray-700">
KELAS :
</label>

<select name="kategori_id"
class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
<option value="" disabled selected>-- Pilih Status --</option>
@foreach ($kategori as $k)
<option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
@endforeach

</select>
</div>


<button type="submit"
class="px-6 py-3 font-semibold text-blue-900 transition bg-yellow-400 rounded-lg shadow hover:bg-yellow-300">
submit
</button>

</form>

</div>

</div>
@if ($errors->any())
    <div class="relative px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded">
        <strong>Waduh!</strong> Ada masalah dengan inputan kamu:<br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>- {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@include('layout.footer')
