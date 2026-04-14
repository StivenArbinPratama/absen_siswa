@include('layout.header')

<div class="p-8">

<div class="max-w-xl bg-white p-8 rounded-xl shadow">

<h3 class="text-xl font-bold text-blue-900 mb-6">JURUSAN</h3>

<form action="{{ route('penerbit.store') }}" method="post" class="space-y-5">

@csrf

<div>
<label class="block text-sm font-semibold text-gray-700 mb-2">
JURUSAN :
</label>

<input type="text" name="nama_penerbit" placeholder="masukkan Jurusan"
class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none">
</div>

<button type="submit"
class="bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-semibold px-6 py-3 rounded-lg shadow transition">
submit
</button>

</form>

</div>

</div>

@include('layout.footer')
