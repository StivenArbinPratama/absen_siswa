@include('layout.header')
<div class="p-8">
    <div class="max-w-2xl bg-white p-8 rounded-xl shadow">
        <h3 class="text-xl font-bold text-blue-900 mb-6">Kirim Kritik</h3>
        <form action="{{ route('kritik.store') }}" method="post" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-2">PENGIRIM :</label>
                <input type="text" name="pengirim" class="w-full p-3 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">ISI KRITIK :</label>
                <textarea name="isi_kritik" class="w-full p-3 border rounded-lg" rows="4"></textarea>
            </div>
            <button type="submit" class="bg-blue-900 text-white px-6 py-3 rounded-lg">Kirim</button>
        </form>
    </div>
</div>
@include('layout.footer')
