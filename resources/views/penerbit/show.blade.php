@include('layout.header')

<div class="p-8">

<div class="max-w-xl bg-white p-8 rounded-xl shadow">

<h3 class="text-xl font-bold text-blue-900 mb-6">JURUSAN</h3>

<table class="w-full">

<tbody class="text-gray-700">

<tr class="border-b">

<td class="py-3 font-semibold w-40">JURUSAN</td>
<td class="py-3 w-5">:</td>
<td class="py-3">{{ $penerbit->nama_penerbit }}</td>

</tr>

</tbody>

</table>

</div>

</div>

@include('layout.footer')
