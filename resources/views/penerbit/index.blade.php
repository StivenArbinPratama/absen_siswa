@include('layout.header')

<div class="p-8">

<div class="bg-white p-8 rounded-xl shadow">

<h3 class="text-xl font-bold text-blue-900 mb-6">JURUSAN</h3>

<a href="{{ route('penerbit.create') }}"
class="bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-semibold px-5 py-2 rounded-lg shadow transition">
tambah
</a>

<div class="overflow-x-auto mt-6">

<table class="w-full border border-gray-200">

<thead class="bg-blue-900 text-white">
<tr>
<th class="p-3">NO</th>
<th class="p-3">JURUSAN</th>
<th class="p-3">aksi</th>
</tr>
</thead>

<tbody>

@foreach ($allpenerbit as $key => $r )

<tr class="border-b hover:bg-gray-50">

<td class="p-3 text-center">{{ $key + 1 }}</td>

<td class="p-3">{{ $r->nama_penerbit }}</td>

<td class="p-3">

<form action="{{ route('penerbit.destroy', $r->id) }}" method="post" class="flex gap-2">

<a href="{{ route('penerbit.show', $r->id) }}"
class="bg-blue-500 hover:bg-blue-400 text-white px-3 py-1 rounded-lg text-sm">
detail
</a>

<a href="{{ route('penerbit.edit', $r->id) }}"
class="bg-yellow-400 hover:bg-yellow-300 text-blue-900 px-3 py-1 rounded-lg text-sm">
edit
</a>

@csrf
@method('DELETE')

<button type="submit"
class="bg-red-500 hover:bg-red-400 text-white px-3 py-1 rounded-lg text-sm">
hapus
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

@include('layout.footer')
