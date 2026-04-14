@include('layout.header')
<div class="p-8">
    <div class="bg-white p-8 rounded-xl shadow">
        <h3 class="text-xl font-bold text-blue-900 mb-6">Daftar Kritik & Saran</h3>
        <a href="{{ route('kritik.create') }}" class="bg-yellow-400 px-5 py-2 rounded-lg font-semibold">Tambah Kritik & Saran</a>

        <table class="w-full mt-6 border border-gray-200">
            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="p-3">NO</th>
                    <th class="p-3">PENGIRIM</th>
                    <th class="p-3">KRITIK & SARAN</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allKritik as $key => $k)
                <tr class="border-b">
                    <td class="p-3 text-center">{{ $key + 1 }}</td>
                    <td class="p-3">
                        {{ Str::mask($k->pengirim, '*', 4) }}
                    </td>
                    <td class="p-3">{{ $k->isi_kritik }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('layout.footer')
