<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    
    <div class="gap-4 mx-auto mt-4 max-w-7xl">
        <a href="{{ route('admin.kategori.create') }}"
        class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-wider text-white uppercase bg-gray-800 border border-transparent rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
        Tambah Kategori
    </a>
    @if (session('success'))
            <div id="alert-success" class="p-4 mt-4 text-white bg-green-600 rounded-md alert-success">
                {{ session('success') }}
            </div>
        @endif
<div class="relative mt-4 overflow-x-auto border shadow-xs bg-neutral-primary-soft rounded-base border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm border-b text-body bg-neutral-secondary-soft rounded-base border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                   No
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Nama Kategori
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Deskripsi
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Aksi
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoris as $kategori)
            <tr class="border-b bg-neutral-primary border-default">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $loop->iteration }}
                </th>
                <td class="px-6 py-4">
                    {{ $kategori->nama_kategori }}
                </td>
                <td class="px-6 py-4">
                    {{ $kategori->deskripsi }}
                </td>
                <td class="px-6 py-4">
                    <a href="{{ route('admin.kategori.edit', $kategori) }}"
                            class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-wider text-white uppercase bg-blue-500 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Edit
                        </a>
                        <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                            style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-wider text-white uppercase bg-red-500 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Hapus
                            </button>
                        </form>
                </td>

            </tr>

            @endforeach
        </tbody>
    </table>
</div>

    
</div>
</x-app-layout>
