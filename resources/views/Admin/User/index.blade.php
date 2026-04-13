<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Data User') }}
        </h2>
    </x-slot>



    <div class="mx-auto mt-4 max-w-7xl sm:px-6 lg:px-8">
        <a href="{{ route('admin.users.create') }}"
            class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-wider text-white uppercase bg-gray-800 border border-transparent rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Tambah Laporan
        </a>
        
        @if (session('success'))
            <div id="alert-success" class="p-4 text-white bg-green-600 rounded-md alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-wrap justify-start gap-6 py-6 max-w-7xl">
            @foreach ($users as $user)
                <div class="flex flex-col overflow-hidden bg-white rounded-md">
                    <div class="flex flex-col flex-grow p-5">
                        <div class="mb-2">
                            <span class="text-xs font-medium tracking-widest text-black uppercase">
                                UserName
                            </span>
                            <h2 class="text-xl font-bold leading-tight text-gray-900 ">
                                {{ $user->name }}
                            </h2>
                        </div>

                        <div class="mb-2">
                            <h3 class="text-xs font-medium text-black uppercase">
                                Email : <span class="font-bold">{{ $user->email }}</span>
                            </h3>

                        </div>



                        <div class="mb-2">
                            <h3 class="text-xs font-medium tracking-widest text-black uppercase ">
                                Role :
                                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <select name="role" onchange="this.form.submit()">
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin
                                        </option>
                                        <option value="siswa" {{ $user->role == 'siswa' ? 'selected' : '' }}>Siswa
                                        </option>
                                    </select>
                                </form>
                            </h3>
                        </div>
                        <div class="mb-2">
                            <h3 class="text-xs font-medium tracking-widest text-black uppercase ">
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </h3>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
