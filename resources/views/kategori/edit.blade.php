@include('layout.header')

<div class="max-w-xl p-6 bg-white shadow rounded-xl">

<h3 class="mb-6 text-xl font-semibold text-blue-900">
Edit Kelas
</h3>

<form action="{{ route('kategori.update', $kategori->id) }}" method="post" class="space-y-4">
@csrf
@method('PUT')

<div>
<label class="block mb-2 font-semibold text-gray-600">
Kelas
</label>

<input type="text"
name="nama_kategori"
value="{{ $kategori->nama_kategori }}"
class="w-full p-3 border rounded-lg outline-none focus:ring-2 focus:ring-blue-400">
</div>

<button type="submit"
class="px-6 py-2 font-semibold text-blue-900 bg-yellow-500 rounded-lg shadow hover:bg-yellow-400">
Edit
</button>

</form>

</div>

@include('layout.footer')
