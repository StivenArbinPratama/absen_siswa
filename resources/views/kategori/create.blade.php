@include('layout.header')

<div class="max-w-xl p-6 bg-white shadow rounded-xl">
<h3 class="mb-6 text-xl font-semibold text-blue-900">TAMBAH KELAS</h3>

<form action="{{ route('kategori.store') }}" method="post" class="space-y-4">
@csrf

<div>
<label class="block mb-2 font-semibold text-gray-600">
KELAS
</label>

<input type="text"
name="nama_kategori"
placeholder="Masukkan Kelas"
class="w-full p-3 border rounded-lg outline-none focus:ring-2 focus:ring-blue-400">
</div>

<button type="submit"
class="px-6 py-2 font-semibold text-blue-900 bg-yellow-500 rounded-lg shadow hover:bg-yellow-400">
Submit
</button>

</form>
</div>

@include('layout.footer')
