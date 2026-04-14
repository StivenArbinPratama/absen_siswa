@include('layout.header')

<div class="max-w-xl p-6 bg-white shadow rounded-xl">

<h3 class="mb-6 text-xl font-semibold text-blue-900">
Detail Kelas
</h3>

<table class="w-full">

<tr class="border-b">
<td class="w-40 p-3 font-semibold">Nama Kelas</td>
<td class="p-3">:</td>
<td class="p-3">{{ $kategori->nama_kategori }}</td>
</tr>

</table>

</div>

@include('layout.footer')
