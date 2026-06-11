<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(session('success'))
                        <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-900 dark:text-green-400 border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                        <x-primary-button tag="a" href="{{ route('books.create')}}">
                            Tambah Data Buku
                        </x-primary-button>

                        <form action="{{ route('books.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
                            <input 
                                type="text" 
                                name="search" 
                                placeholder="Cari judul atau penulis..." 
                                value="{{ request('search') }}" 
                                class="border border-gray-300 bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 rounded-md px-4 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full sm:w-64"
                            >
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-1.5 text-sm rounded-md font-semibold transition-colors">
                                Cari
                            </button>
                        </form>
                    </div>

                    <x-table>
                        <x-slot name="header">
                            <tr>
                                <th>#</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Tahun</th>
                                <th>Penerbit</th>
                                <th>Kota</th>
                                <th>Cover</th>
                                <th>Kode Rak</th>
                                <th>Aksi</th> 
                            </tr>
                        </x-slot>
                        
                        @php $num=1; @endphp
                        @foreach($books as $book)
                            <tr>
                                <td>{{ $num++ }} </td>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->year }}</td>
                                <td>{{ $book->publisher }}</td>
                                <td>{{ $book->city }}</td>
                                <td>
                                    @if($book->cover)
                                        <img src="{{ asset('covers/' . $book->cover) }}" alt="{{ $book->title }}" width="100" class="rounded shadow">
                                    @else
                                        <span class="text-gray-400">No Photo</span>
                                    @endif
                                </td>
                                <td>{{ $book->bookshelf->code }}-{{ $book->bookshelf->name }}</td>
                                <td>
                                    <div class="flex gap-2">
                                        <x-secondary-button tag="a" href="{{ route('books.edit', $book->id) }}">
                                            Edit
                                        </x-secondary-button>

                                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-danger-button type="submit">
                                                Hapus
                                            </x-danger-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>