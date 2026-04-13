<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    
    <h1>Edit Kategori</h1>

<form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="Nama_kategori">Nama Kategori</label>
        <input type="text" name="nama_kategori" id="Nama_kategori" value="{{ $kategori->nama_kategori }}">
    </div>
    <div>
        <label for="Deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="Deskripsi">{{ $kategori->deskripsi }}</textarea>
    </div>
    <button type="submit">Simpan</button>
</form>
    
</x-app-layout>
