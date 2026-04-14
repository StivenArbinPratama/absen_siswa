@include('layout.header')

<div class="p-6 bg-white shadow rounded-xl">

<h3 class="mb-6 text-xl font-semibold text-blue-900">
KELAS
</h3>

<a href="{{ route('kategori.create') }}"
class="px-4 py-2 font-semibold text-blue-900 bg-yellow-500 rounded-lg shadow hover:bg-yellow-400">
Tambah
</a>

<table class="w-full mt-6 border">

<thead class="text-white bg-blue-900">
<tr>
<th class="p-3">NO</th>
<th class="p-3">KELAS</th>
<th class="p-3">AKSI</th>
</tr>
</thead>

<tbody>

@foreach ($allkategori as $key => $r )

<tr class="border-b hover:bg-gray-50">

<td class="p-3">{{ $key + 1 }}</td>
<td class="p-3">{{ $r->nama_kategori }}</td>

<td class="flex gap-2 p-3">

<form action="{{ route('kategori.destroy', $r->id) }}" method="post" class="flex gap-2">

<a href="{{ route('kategori.show', $r->id) }}"
class="px-3 py-1 text-white bg-blue-600 rounded">
Detail
</a>

<a href="{{ route('kategori.edit', $r->id) }}"
class="px-3 py-1 text-blue-900 bg-yellow-500 rounded">
Edit
</a>

@csrf
@method('DELETE')

<button type="submit"
class="px-3 py-1 text-white bg-red-500 rounded">
Hapus
</button>

</form>

</td>

</tr>

@endforeach

</tbody>
</table>

</div>

@include('layout.footer')
