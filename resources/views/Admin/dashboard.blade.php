<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

        <div class="mx-auto mt-4 max-w-7xl sm:px-6 lg:px-8">
            
            <div class="flex flex-row gap-4">
            <div class="w-1/2 py-4">
                <div class="p-6 bg-white rounded-lg shadow-md">
                    <h3 class="mb-4 text-lg font-semibold">Total Laporan</h3>
                    <p class="text-2xl font-bold">{{ $laporans->count() }}</p>
                </div>
            </div>
            <div class="w-1/2 py-4">
                <div class="p-6 bg-white rounded-lg shadow-md">
                    <h3 class="mb-4 text-lg font-semibold">Laporan Selesai</h3>
                    <p class="text-2xl font-bold">{{ $laporans->where('status', 'selesai')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="flex flex-row gap-4">
            <div class="w-full md:w-1/2 ">
                <div class="p-6 bg-white rounded-lg shadow-md">
                    <h3 class="mb-4 text-lg font-semibold">Laporan Proses</h3>
                    <p class="text-2xl font-bold">{{ $laporans->where('status', 'diproses')->count() }}</p>
                </div>
            </div>
            <div class="w-full md:w-1/2">
                <div class="p-6 bg-white rounded-lg shadow-md">
                    <h3 class="mb-4 text-lg font-semibold">Laporan Pending</h3>
                    <p class="text-2xl font-bold">{{ $laporans->where('status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>

            @if (session('success'))
                <div id="alert-success" class="p-4 text-white bg-green-600 rounded-md alert-success">
                    {{ session('success') }}
                </div>
            @endif

            

            <h2 class="mt-4 text-xl ">Data Laporan</h2>

            <div class="flex flex-wrap justify-start gap-6 py-6 max-w-7xl">
                @foreach ($laporans as $laporan)
                    <div class="flex flex-col overflow-hidden bg-white rounded-md">
                        <div class="relative w-[389px] h-48 bg-gray-100">
                            <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Kerusakan"
                                class="object-cover w-full h-full">

                            <div class="absolute top-3 right-3">
                                @if ($laporan->status == 'pending')
                                    <span
                                        class="px-3 py-1 text-[10px] uppercase font-bold text-yellow-800 bg-yellow-100/90 backdrop-blur-sm border border-yellow-200 rounded-full">
                                        Pending
                                    </span>
                                @elseif ($laporan->status == 'diproses')
                                    <span
                                        class="px-3 py-1 text-[10px] uppercase tracking-wider font-bold text-blue-800 bg-blue-100/90 backdrop-blur-sm border border-blue-200 rounded-full">
                                        diproses
                                    </span>
                                @elseif ($laporan->status == 'selesai')
                                    <span
                                        class="px-3 py-1 text-[10px] uppercase tracking-wider font-bold text-green-800 bg-green-100/90 backdrop-blur-sm border border-green-200 rounded-full">
                                        Selesai
                                    </span>
                                @elseif ($laporan->status == 'ditolak')
                                    <span
                                        class="px-3 py-1 text-[10px] uppercase tracking-wider font-bold text-red-800 bg-red-100/90 backdrop-blur-sm border border-red-200 rounded-full">
                                        Ditolak
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col flex-grow p-5">
                            <div class="mb-2">
                                <span class="text-xs font-medium tracking-widest text-black uppercase">
                                    Pelapor
                                </span>
                                <h2 class="text-xl font-bold leading-tight text-gray-900 ">
                                    {{ $laporan->user->name }}
                                </h2>
                            </div>

                            <div class="mb-2">
                                <h3 class="text-xs font-medium text-black uppercase">
                                    Kategori : <span class="font-bold">{{ $laporan->kategori->nama_kategori }}</span>
                                </h3>

                            </div>

                            <div class="mb-2">
                                <h3 class="text-xs font-medium tracking-widest text-black uppercase ">
                                    Deskripsi : <span class="my-1 font-bold leading-tight text-gray-900 text-">
                                        {{ $laporan->deskripsi }}
                                    </span>
                                </h3>
                            </div>

                            <div class="mb-2">
                                <h3 class="text-xs font-medium tracking-widest text-black uppercase ">
                                    Laporan dibuat : <span class="my-1 font-bold leading-tight text-gray-900 text-">
                                        {{ $laporan->created_at }}
                                    </span>
                                </h3>
                            </div>

                            <div class="border-t border-gray-100">

                            </div>
                            <div class="mt-2 mb-4 ">
                                <h2 class="mb-4 text-xs font-medium tracking-widest text-black uppercase">Tanggapan
                                    admin</h2>
                                <p>{{ $laporan->tanggapan }}</p>
                            </div>

                            <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                                <a href="{{ route('admin.laporan.tanggapi', $laporan) }}"
                                    class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out bg-gray-800 border border-transparent rounded-md hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                    Tanggapi
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @foreach ($laporans as $laporan)
                <div style="border:1px solid #000; margin:10px; padding:10px;">

                    <p><b>Pelapor:</b> {{ $laporan->user->name }}</p>
                    <p><b>Kategori:</b> {{ $laporan->kategori->nama_kategori }}</p>
                    <p><b>Deskripsi:</b> {{ $laporan->deskripsi }}</p>

                    <p><b>Status:</b> {{ $laporan->status }}</p>

                    <a href="{{ route('admin.laporan.tanggapi', $laporan->id) }}">
                        Tanggapi
                    </a>

                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>
<script>
    setTimeout(() => {
        document.getElementById('alert-success')?.remove();
    }, 3000);
</script>
