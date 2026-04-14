@include('layout.header')

<div class="min-h-screen p-4 md:p-8 bg-gray-50/50">
    <div class="max-w-2xl mx-auto">

        <a href="{{ route('absensi.index') }}"
            class="inline-flex items-center mb-6 text-sm font-bold text-gray-500 transition-colors hover:text-blue-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            KEMBALI KE DAFTAR
        </a>

        <div class="overflow-hidden bg-white border border-gray-100 shadow-xl rounded-2xl">
            <div class="p-6 bg-blue-900">
                <h3 class="text-xl font-bold tracking-widest text-white uppercase">Input Kehadiran Siswa</h3>
                <p class="mt-1 text-xs text-blue-200">Silakan pilih siswa dan tentukan status kehadirannya.</p>
            </div>

            <div class="p-8">
                <form action="{{ route('absensi.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Pilih
                            Siswa</label>
                        <select name="judul_id" required
                            class="w-full px-4 py-3 text-sm font-semibold text-gray-700 transition-all border border-gray-200 outline-none bg-gray-50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white">
                            <option value="">-- Pilih Nama Siswa --</option>
                            @foreach($list_siswa as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->nama }} | {{ $s->kelas }} ({{ $s->jurusan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Tanggal
                            Absen</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                            class="w-full px-4 py-3 text-sm font-semibold text-gray-700 transition-all border border-gray-200 outline-none bg-gray-50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white">
                    </div>

                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Status
                            Kehadiran</label>
                        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                            @foreach(['Hadir', 'Izin', 'Sakit', 'Alfa'] as $status)
                                <label
                                    class="relative flex items-center justify-center p-3 transition-all border border-gray-100 cursor-pointer rounded-xl hover:bg-gray-50 group">
                                    <input type="radio" name="kehadiran" value="{{ $status }}" class="hidden peer" required>
                                    <div
                                        class="absolute inset-0 transition-all border-2 border-transparent peer-checked:border-blue-600 rounded-xl">
                                    </div>
                                    <span
                                        class="text-[10px] font-black text-gray-500 uppercase peer-checked:text-blue-600 transition-all group-hover:scale-110">
                                        {{ $status }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full py-4 bg-yellow-400 hover:bg-yellow-300 text-blue-900 font-black text-sm uppercase tracking-[0.2em] rounded-xl shadow-lg shadow-yellow-200 transition-all active:scale-[0.98]">
                            SIMPAN DATA ABSENSI
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <p class="mt-8 text-center text-gray-400 text-[10px] font-bold uppercase tracking-widest">
            Pastikan data sudah benar sebelum menekan tombol simpan.
        </p>
    </div>
</div>

@include('layout.footer')
