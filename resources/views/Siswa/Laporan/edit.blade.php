<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Laporan') }}
        </h2>
    </x-slot>

    <form action="{{ route('siswa.laporan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data"
        class="flex justify-center pb-12">
        @csrf
        @method('PUT')
        <div class="flex flex-col w-full gap-4 p-8 px-8 mt-8 bg-white rounded-lg shadow-md max-w-7xl">
            @if ($errors->any())
                <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                    <ul class="mb-0 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label for="Kategori">Kategori Kerusakan</label>
            <select name="kategori_id" id="kategori_id">
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $laporan->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <label for="Lokasi">Lokasi Kerusakan</label>
            <input type="text" name="lokasi" placeholder="Lokasi Kerusakan.."
                value="{{ old('lokasi', $laporan->lokasi) }}">

            <label for="Deskripsi">Deskripsi Kerusakan</label>
            <textarea name="deskripsi" placeholder="Deskripsi Kerusakan..">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>

            <label for="Kategori">Gambar Kerusakan</label>
            <input type="file" name="foto" id="foto">
            <img id="preview" src="{{ asset('storage/' . $laporan->foto) }}" width="120" class="rounded">

            <div class="flex flex-row justify-end gap-4">
                <button type="button" onclick="window.history.back()" class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-gray-700 uppercase transition duration-150 ease-in-out bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25">Batal</button>
        
                <button type="submit" class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase transition duration-150 ease-in-out bg-gray-800 border border-transparent rounded-md hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Simpan Laporan</button>
        </div>
    </form>

</x-app-layout>

<script>
    const fotoInput = document.getElementById('foto');
    const previewImage = document.getElementById('preview');

    fotoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
