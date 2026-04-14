@include('layout.header')

<div class="p-8">

<div class="max-w-xl p-8 bg-white shadow rounded-xl">

<h3 class="mb-6 text-xl font-bold text-blue-900">ABSEN</h3>

<table class="w-full">

<tbody class="text-gray-700">

<tr class="border-b">
<td class="w-40 py-3 font-semibold">KETERANGAN</td>
<td class="w-5 py-3">:</td>
<td class="py-3">{{ $peminjam->nama_peminjam }}</td>
</tr>

{{-- <tr>
<td class="py-3 font-semibold">TGL ABSEN</td>
<td class="py-3">:</td>
<td class="py-3">{{ $peminjam->tgl_pinjam }}</td>
</tr> --}}

</tbody>

</table>

</div>

</div>

@include('layout.footer')
